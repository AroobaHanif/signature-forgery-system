<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$user_id = $_SESSION['user_id'];
$query = "SELECT id, signature_image, verification_result, uploaded_at 
          FROM signature_records 
          WHERE user_id = $user_id AND doc_type = 'test' 
          ORDER BY uploaded_at DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Results - ARA BANK</title>
    <link rel="stylesheet" href="style.css"> 
    <style>
        :root {
            --bg-deep: #0b0f19;
            --card-dark: #151a2e;
            --neon-green: #00ffb3;
            --neon-red: #ff4e4e;
            --neon-yellow: #ffbb00;
            --neon-purple: #9d4edd;
        }

        body { 
            background: var(--bg-deep); 
            color: white; 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            margin: 0;
            padding: 20px; 
        }

        .container {
            max-width: 1000px; 
            margin: 0 auto;
        }

        .back-link {
            color: var(--neon-green); 
            text-decoration: none; 
            font-weight: bold;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 20px;
            transition: 0.3s;
        }
        .back-link:hover { text-shadow: 0 0 10px var(--neon-green); }

        h2 { border-bottom: 2px solid var(--neon-purple); padding-bottom: 10px; margin-bottom: 30px; }

        /* Responsive Table */
        .table-wrapper { overflow-x: auto; border-radius: 12px; }
        .res-table { 
            width: 100%; 
            border-collapse: collapse; 
            background: var(--card-dark); 
            min-width: 600px; /* Ensures table doesn't squash on tiny screens */
        }

        th, td { padding: 18px 15px; text-align: left; border-bottom: 1px solid #2c3350; }
        th { background: #1c223a; color: var(--neon-green); text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }

        .badge { padding: 6px 12px; border-radius: 6px; font-size: 11px; font-weight: 800; text-transform: uppercase; }
        .pending { background: rgba(255, 187, 0, 0.1); color: var(--neon-yellow); border: 1px solid var(--neon-yellow); }
        .genuine { background: rgba(0, 255, 179, 0.1); color: var(--neon-green); border: 1px solid var(--neon-green); }
        .verified { background: rgba(0, 255, 179, 0.1); color: var(--neon-green); border: 1px solid var(--neon-green); }
        .forged { background: rgba(255, 78, 78, 0.1); color: var(--neon-red); border: 1px solid var(--neon-red); }

        .btn-dl { 
            background: var(--neon-purple); 
            color: white; 
            padding: 8px 16px; 
            text-decoration: none; 
            border-radius: 6px; 
            font-size: 12px; 
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }
        .btn-dl:hover { box-shadow: 0 0 15px var(--neon-purple); transform: translateY(-2px); }

        @media (max-width: 600px) {
            body { padding: 10px; }
            th, td { padding: 12px 10px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="client_dashboard.php" class="back-link">← Return to Dashboard</a>
        <h2>Biometric Verification History</h2>

        <div class="table-wrapper">
            <table class="res-table">
                <thead>
                    <tr>
                        <th>Access Date</th>
                        <th>Document Preview</th>
                        <th>AI/Admin Status</th>
                        <th>Forensic Report</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td style="font-weight: bold; color: #aaa;">
                            <?= date('M d, Y') ?> 
                        </td>
                        
                        <td>
                            <img src="<?= htmlspecialchars($row['signature_image']) ?>" height="45" style="border-radius:6px; border: 1px solid #333; background: #000; padding: 2px;">
                        </td>
                        
                        <td>
                            <?php 
                            $res = $row['verification_result'];
                            $class = strtolower($res);
                            echo "<span class='badge $class'>".htmlspecialchars($res)."</span>";
                            ?>
                        </td>
                        
                        <td>
                            <?php if($res !== 'Pending'): ?>
                                <a href="report.php?id=<?= $row['id'] ?>" class="btn-dl">📥 Download PDF</a>
                            <?php else: ?>
                                <span style="color:#555; font-size: 11px;">Awaiting Review...</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>