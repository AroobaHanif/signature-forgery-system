<?php 
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['signatures'])) {
    $user_id = $_SESSION['user_id'];
    $files = $_FILES['signatures'];
    $count = count($files['name']);

    if ($count < 5) {
        $message = "⚠️ Please upload at least 5 signatures for better accuracy.";
    } else {
        $upload_path = "signatures/";
        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $saved = 0;
        $errors = 0;

        for ($i = 0; $i < $count; $i++) {
            $tmp = $files['tmp_name'][$i];
            $name = $files['name'][$i];
            $size = $files['size'][$i];
            
            // === 🛡️ SECURITY CHECK ===
            $allowed = ['jpg', 'jpeg', 'png'];
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed) || $size > 5000000) {
                $errors++;
                continue; 
            }

            $filename = time() . "_ref_{$user_id}_{$i}.{$ext}";
            $target = $upload_path . $filename;
            
            if (move_uploaded_file($tmp, $target)) {
                $stmt = $conn->prepare("INSERT INTO signature_records (user_id, signature_image, verification_result, doc_type) VALUES (?, ?, 'Pending', 'reference')");
                $stmt->bind_param("is", $user_id, $target);
                $stmt->execute();
                $saved++;
            }
        }

        if ($errors > 0) {
            $message = "⚠️ Saved $saved files. ($errors files were rejected: Invalid format or size)";
        } else {
            $message = "✅ Success! $saved Reference Signatures uploaded securely.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital ID Setup - ARA BANK</title>
    <style>
        :root {
            --bg-dark: #0d0221;
            --card-bg: #151a2e;
            --neon-green: #00ffb3;
            --neon-red: #ff4e4e;
            --text-gray: #888;
            --white: #ffffff;
        }

        body { 
            background-color: var(--bg-dark); 
            color: var(--white); 
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0; padding: 0;
        }

        /* Fixed Navigation */
        .logo-header {
            background: rgba(21, 26, 46, 0.95);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid var(--neon-green);
            position: sticky; top: 0; z-index: 1000;
            backdrop-filter: blur(10px);
        }

        .logo-container { display: flex; align-items: center; gap: 12px; }
        .logo-image { width: 35px; }
        .logo-header h1 { font-size: 18px; margin: 0; letter-spacing: 1px; }

        .btn-dash {
            background: rgba(255, 255, 255, 0.1);
            color: var(--white);
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-dash:hover { background: var(--neon-green); color: var(--bg-dark); }

        /* Content Wrapper */
        .main-wrapper {
            padding: 40px 20px;
            display: flex;
            justify-content: center;
        }

        .container {
            background: var(--card-bg);
            padding: 30px;
            border-radius: 20px;
            width: 100%;
            max-width: 500px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
        }

        .text-muted { color: var(--text-gray); font-size: 14px; line-height: 1.6; }

        /* Cyber-Styled Upload Area */
        .upload-area {
            border: 2px dashed var(--neon-green);
            background: rgba(0, 255, 179, 0.03);
            padding: 50px 20px;
            border-radius: 15px;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            margin: 25px 0;
        }

        .upload-area:hover {
            background: rgba(0, 255, 179, 0.08);
            border-style: solid;
        }

        .upload-area input[type="file"] {
            position: absolute; width: 100%; height: 100%;
            top: 0; left: 0; opacity: 0; cursor: pointer;
        }

        /* Action Buttons */
        .btn-green {
            background: var(--neon-green);
            color: var(--bg-dark);
            width: 100%;
            padding: 16px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: 0.3s;
            box-shadow: 0 0 15px rgba(0, 255, 179, 0.2);
        }
        .btn-green:hover { box-shadow: 0 0 25px var(--neon-green); transform: translateY(-2px); }

        /* Notifications */
        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 13px;
        }
        .alert-error { background: rgba(255, 78, 78, 0.1); color: var(--neon-red); border: 1px solid var(--neon-red); }
        .alert-success { background: rgba(0, 255, 179, 0.1); color: var(--neon-green); border: 1px solid var(--neon-green); }

        /* Responsive Breakpoints */
        @media (max-width: 600px) {
            .logo-header h1 { font-size: 15px; }
            .container { padding: 25px 20px; }
            .main-wrapper { padding: 20px 10px; }
        }
    </style>
</head>
<body>

<header class="logo-header">
    <div class="logo-container">
        <img src="logo.png" class="logo-image" alt="Logo">
        <h1>ARA BANK <span style="font-size:11px; color:var(--text-gray); margin-left:8px; font-weight:normal;">CLIENT PORTAL</span></h1>
    </div>
    <a href="client_dashboard.php" class="btn-dash">← BACK</a>
</header>

<div class="main-wrapper">
    <div class="container">
        <h2 style="color: var(--neon-green); margin-top: 0;">Biometric Enrollment</h2>
        <p class="text-muted">
            Upload samples of your genuine signature. <br>
            AI uses these as "Gold Standards" for comparison.
        </p>

        <?php if($message): ?>
            <div class="alert <?= strpos($message, '⚠️') !== false ? 'alert-error' : 'alert-success' ?>">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="upload-area">
                <span style="font-size:50px; display:block; margin-bottom:10px;">📤</span>
                <h3 style="margin:0; font-size:18px;">Drop Signatures Here</h3>
                <p class="text-muted" style="margin-top:5px;">Supports: PNG, JPG (Max 5MB)</p>
                <input type="file" name="signatures[]" multiple required accept="image/*" onchange="updateFileList(this)">
            </div>

            <div id="file-display" style="margin-bottom: 25px; color: var(--neon-green); font-weight: 600; min-height: 20px;"></div>

            <button type="submit" class="btn-green">Submit Enrollment</button>
        </form>
    </div>
</div>

<script>
    function updateFileList(input) {
        const display = document.getElementById('file-display');
        if (input.files.length > 0) {
            display.innerHTML = "✅ Ready: " + input.files.length + " Signature Samples";
        } else {
            display.innerHTML = "";
        }
    }
</script>

</body>
</html>