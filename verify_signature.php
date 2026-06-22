<?php
set_time_limit(300); 
session_start();
include 'db.php';

if (!isset($_SESSION['admin_id'])) {
    echo "<h3 style='color:white; text-align:center; margin-top:50px;'>Access Denied. Please <a href='admin_login.php' style='color:#00ffb3;'>log in</a> as admin.</h3>";
    exit();
}

/* =========================
   CONFIG & HELPERS
   ========================= */
$PYTHON = 'C:\Users\Administrator\AppData\Local\Programs\Python\Python39\python.exe';
$MODEL_DIR   = 'C:\\xampp\\htdocs\\signature_forgery_system11\\model';
$SCRIPT_PATH = 'C:\\xampp\\htdocs\\signature_forgery_system11\\verify_signature_api.py';
$DOCROOT_BASE = rtrim($_SERVER['DOCUMENT_ROOT'], "\\/");
$PROJECT_SUBFOLDER = '\\signature_forgery_system11';

function path_to_filesystem($webPath, $DOCROOT_BASE, $PROJECT_SUBFOLDER) {
    if (preg_match('/^[A-Za-z]:\\\\/', $webPath)) return $webPath;
    if (preg_match('#^https?://#i', $webPath)) {
        $p = parse_url($webPath, PHP_URL_PATH);
        $webPath = $p ?: $webPath;
    }
    $webPath = str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $webPath);
    $webPath = ltrim($webPath, DIRECTORY_SEPARATOR);
    $base = $DOCROOT_BASE . $PROJECT_SUBFOLDER;
    return rtrim($base, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $webPath;
}

function run_python_ai($python, $script, $image_fs_path, $model_dir, $user_id = null, $refs_csv = '', $username = '') {
    if (!function_exists('shell_exec')) return ['error' => 'shell_exec is disabled in PHP.'];
    if (!file_exists($python))  return ['error' => "Python not found at: $python"];
    if (!file_exists($script))  return ['error' => "API script not found at: $script"];
    if (!file_exists($image_fs_path)) return ['error' => "Image not found on disk: $image_fs_path"];

    $cmd = '"' . $python . '" ' .
            escapeshellarg($script) . ' ' .
            escapeshellarg($image_fs_path) . ' ' .
            escapeshellarg($model_dir) . ' ' .
            escapeshellarg((string)$refs_csv) . ' ' .
            escapeshellarg((string)$username);

    $output = shell_exec($cmd);
    $data = json_decode($output, true);
    return $data ?: ['error' => 'Python returned non-JSON output', 'raw' => $output];
}

/* =========================
   HANDLE FORM SUBMISSIONS
   ========================= */

// NEW: HANDLE RECORD DELETION
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete_record'])) {
    $id_to_delete = (int)$_POST['record_id'];
    $stmt = $conn->prepare("DELETE FROM signature_records WHERE id = ?");
    $stmt->bind_param("i", $id_to_delete);
    if ($stmt->execute()) {
        header("Location: verify_signature.php?filter=" . ($_GET['filter'] ?? ''));
        exit();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['verify_ai'])) {
    $image_fs_path = path_to_filesystem($_POST['image_path'], $DOCROOT_BASE, $PROJECT_SUBFOLDER);
    $user_id = (int)$_POST['user_id'];
    $record_id = (int)$_POST['record_id'];

    $refPaths = [];
    $refStmt = $conn->prepare("SELECT signature_image FROM signature_records WHERE user_id = ? AND doc_type='reference' ORDER BY id DESC LIMIT 10");
    $refStmt->bind_param("i", $user_id);
    if ($refStmt->execute()) {
        $res = $refStmt->get_result();
        while ($r = $res->fetch_assoc()) {
            $p = path_to_filesystem($r['signature_image'], $DOCROOT_BASE, $PROJECT_SUBFOLDER);
            if (file_exists($p)) $refPaths[] = $p;
        }
    }
    $refs_csv = implode(',', $refPaths);

    $resp = run_python_ai($PYTHON, $SCRIPT_PATH, $image_fs_path, $MODEL_DIR, $user_id, $refs_csv, $_POST['username'] ?? '');

    if (isset($resp['result']) && ($resp['result'] == 'Genuine' || $resp['result'] == 'Forged')) {
        $stmt = $conn->prepare("UPDATE signature_records SET verification_result = ?, verified_by = ?, verified_at = ? WHERE id = ?");
        $now = date('Y-m-d H:i:s');
        $stmt->bind_param("sisi", $resp['result'], $_SESSION['admin_id'], $now, $record_id);
        $stmt->execute();
        echo "<script>alert('🤖 Result: {$resp['result']} ({$resp['confidence']}%)\\nSaved.'); window.location.href = 'verify_signature.php';</script>";
        exit();
    }
}

/* =========================
   FETCH DATA
   ========================= */
$filter = isset($_GET['filter']) ? $_GET['filter'] : '';
$query = "SELECT sr.*, u.username, u.full_name, u.cnic, u.phone, u.email, u.profile_picture 
          FROM signature_records sr
          JOIN users u ON sr.user_id = u.id
          WHERE sr.doc_type = 'test'";

if ($filter == 'Pending') $query .= " AND sr.verification_result = 'Pending'";
elseif ($filter == 'Genuine') $query .= " AND (sr.verification_result = 'Genuine' OR sr.verification_result = 'Verified')";
elseif ($filter == 'Forged') $query .= " AND (sr.verification_result = 'Forged' OR sr.verification_result = 'Fake')";

$query .= " ORDER BY sr.id DESC";
$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forensic Dashboard - ARA BANK</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-tilt/1.7.0/vanilla-tilt.min.js"></script>
    <style>
        :root {
            --bg-deep: #0b0f19;
            --card-dark: #151a2e;
            --neon-green: #00ffb3;
            --neon-red: #ff4e4e;
            --neon-purple: #9d4edd;
        }

        body { background-color: var(--bg-deep); color: white; font-family: 'Segoe UI', sans-serif; margin: 0; padding-top: 80px; }

        .top-nav {
            position: fixed; top: 0; width: 100%; height: 70px; background: var(--card-dark);
            border-bottom: 2px solid var(--neon-purple); display: flex; justify-content: space-between;
            align-items: center; padding: 0 5%; z-index: 1000; box-sizing: border-box;
        }

        .main-wrapper { padding: 20px; max-width: 1400px; margin: 0 auto; }
        .dashboard-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(400px, 1fr)); gap: 30px; }

        .card { background: var(--card-dark); border-radius: 15px; padding: 25px; border: 1px solid #2c2f45; position: relative; }
        
        /* TRASH BUTTON STYLE */
        .btn-trash {
            position: absolute; top: 15px; right: 15px;
            background: none; border: none; color: #555;
            cursor: pointer; font-size: 18px; transition: 0.3s;
        }
        .btn-trash:hover { color: var(--neon-red); transform: scale(1.2); }

        .user-link { color: var(--neon-green); text-decoration: none; font-size: 20px; font-weight: bold; cursor: pointer; }
        .user-link:hover { text-shadow: 0 0 10px var(--neon-green); }

        .comp-container { display: flex; gap: 20px; margin: 20px 0; align-items: center; }
        .comp-box { flex: 1; text-align: center; }
        .comp-box h4 { margin: 0 0 10px 0; font-size: 12px; color: #aaa; text-transform: uppercase; }
        .comp-box img { width: 100%; height: 120px; object-fit: contain; background: rgba(0,0,0,0.3); border-radius: 8px; border: 1px solid #333; }
        .border-green { border-color: var(--neon-green) !important; }
        .border-red { border-color: var(--neon-red) !important; }
        .vs-badge { background:#000; color:#fff; padding:5px; border-radius:50%; font-weight:bold; font-size:12px; border: 1px solid #333; }

        .result-box {
            text-align:center; padding:15px; border-radius:8px; font-weight:bold; margin-top:10px; border: 1px solid rgba(255,255,255,0.1);
        }
        .bg-genuine { background: rgba(0,255,179,0.1); color: var(--neon-green); border-color: var(--neon-green); }
        .bg-forged { background: rgba(255,78,78,0.1); color: var(--neon-red); border-color: var(--neon-red); }

        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.9); backdrop-filter: blur(8px);
            z-index: 9999; justify-content: center; align-items: center;
        }
        .modal-content {
            background: var(--card-dark); border: 1px solid var(--neon-green);
            padding: 40px; border-radius: 20px; width: 90%; max-width: 400px; text-align: center;
        }
        .modal-avatar { width: 100px; height: 100px; border-radius: 50%; border: 3px solid var(--neon-green); margin-bottom: 15px; object-fit: cover; }

        .scanner-overlay {
            display:none; position:fixed; top:0; left:0; width:100%; height:100%;
            background:rgba(11, 15, 25, 0.95); z-index:9999; flex-direction:column; align-items:center; justify-content:center;
        }
        .scan-box { width: 300px; height: 150px; border: 2px solid var(--neon-green); position: relative; overflow: hidden; }
        .scan-line { width: 100%; height: 4px; background: var(--neon-green); position: absolute; animation: scan 2s linear infinite; }
        @keyframes scan { 0% { top: 0%; } 100% { top: 100%; } }
    </style>
</head>
<body>

<nav class="top-nav">
    <div class="nav-brand"><h1>ARA BANK <span style="font-size:12px; color:#aaa;">Forensic Admin</span></h1></div>
    <div class="nav-links">
        <a href="admin_dashboard.php" style="color:white; text-decoration:none; margin-right:20px;">Dashboard</a>
        <a href="logout.php" style="color:var(--neon-red); text-decoration:none;">Logout</a>
    </div>
</nav>

<div class="main-wrapper">
    <div class="dashboard-grid">
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card" data-tilt>
                <form method="POST" onsubmit="return confirm('Delete this record permanently?');">
                    <input type="hidden" name="record_id" value="<?= $row['id'] ?>">
                    <button type="submit" name="delete_record" class="btn-trash" title="Delete record">🗑️</button>
                </form>

                <a class="user-link" onclick="openPreview('<?= addslashes($row['full_name']) ?>', '@<?= $row['username'] ?>', '<?= $row['cnic'] ?>', '<?= $row['phone'] ?>', '<?= $row['email'] ?>', '<?= $row['profile_picture'] ?>')">
                    <?= htmlspecialchars($row['full_name'] ?: $row['username']) ?>
                </a>

                <?php
                    $refImg = "";
                    $refQ = $conn->query("SELECT signature_image FROM signature_records WHERE user_id=".$row['user_id']." AND doc_type='reference' LIMIT 1");
                    if($refQ && $refQ->num_rows > 0) $refImg = $refQ->fetch_assoc()['signature_image'];
                ?>

                <div class="comp-container">
                    <div class="comp-box">
                        <h4>Suspect</h4>
                        <img src="<?= htmlspecialchars($row['signature_image']) ?>" class="border-red">
                    </div>
                    <div class="vs-badge">VS</div>
                    <div class="comp-box">
                        <h4>Database Ref</h4>
                        <img src="<?= htmlspecialchars($refImg) ?>" class="border-green">
                    </div>
                </div>

                <?php if ($row['verification_result'] === 'Pending'): ?>
                    <form method="POST">
                        <input type="hidden" name="record_id" value="<?= $row['id'] ?>">
                        <input type="hidden" name="user_id" value="<?= $row['user_id'] ?>">
                        <input type="hidden" name="image_path" value="<?= htmlspecialchars($row['signature_image']) ?>">
                        <button type="submit" name="verify_ai" style="width:100%; background:var(--neon-green); color:#000; padding:12px; border:none; border-radius:8px; font-weight:bold; cursor:pointer;">⚡ VERIFY WITH AI</button>
                    </form>
                <?php else: ?>
                    <div class="result-box <?= ($row['verification_result'] == 'Genuine' || $row['verification_result'] == 'Verified') ? 'bg-genuine' : 'bg-forged' ?>">
                        RESULT: <?= ($row['verification_result'] == 'Genuine' || $row['verification_result'] == 'Verified') ? '✔ GENUINE' : '✘ FORGED' ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
    </div>
</div>

<div id="userModal" class="modal-overlay" onclick="closePreview()">
    <div class="modal-content" onclick="event.stopPropagation()">
        <img id="modalPic" src="" class="modal-avatar">
        <h2 id="modalName" style="color:var(--neon-green); margin-bottom:5px;"></h2>
        <p id="modalUser" style="color:#888; margin-bottom:25px;"></p>
        <div style="text-align:left; border-top:1px solid #2c3350; padding-top:15px;">
            <p style="font-size:13px;"><span style="color:#888">CNIC:</span> <span id="modalCNIC" style="float:right"></span></p>
            <p style="font-size:13px;"><span style="color:#888">PHONE:</span> <span id="modalPhone" style="float:right"></span></p>
            <p style="font-size:13px;"><span style="color:#888">EMAIL:</span> <span id="modalEmail" style="float:right"></span></p>
        </div>
        <button onclick="closePreview()" style="margin-top:20px; width:100%; padding:10px; background:#333; color:white; border:none; border-radius:5px; cursor:pointer;">Close</button>
    </div>
</div>

<div id="loadingOverlay" class="scanner-overlay">
    <div class="scan-box"><div class="scan-line"></div></div>
    <h2 style="color:var(--neon-green); margin-top:20px; letter-spacing:2px;">ANALYZING BIOMETRICS...</h2>
</div>

<script>
    VanillaTilt.init(document.querySelectorAll(".card"), { max: 10, speed: 400, glare: true, "max-glare": 0.2 });

    function openPreview(name, user, cnic, phone, email, pic) {
        document.getElementById('modalName').innerText = name;
        document.getElementById('modalUser').innerText = user;
        document.getElementById('modalCNIC').innerText = cnic;
        document.getElementById('modalPhone').innerText = phone;
        document.getElementById('modalEmail').innerText = email;
        document.getElementById('modalPic').src = pic ? pic : 'https://cdn-icons-png.flaticon.com/512/3135/3135715.png';
        document.getElementById('userModal').style.display = 'flex';
    }
    function closePreview() { document.getElementById('userModal').style.display = 'none'; }
    document.querySelectorAll('form').forEach(f => {
        f.addEventListener('submit', function() {
            if(this.querySelector('button[name="verify_ai"]')) {
                document.getElementById('loadingOverlay').style.display='flex';
            }
        });
    });
</script>

</body>
</html>