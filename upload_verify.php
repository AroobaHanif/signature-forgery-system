<?php 
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['suspect_image'])) {
    $user_id = $_SESSION['user_id'];
    $file = $_FILES['suspect_image'];
    
    $allowed = ['jpg', 'jpeg', 'png'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        $message = "❌ SECURITY ALERT: Only JPG, JPEG, and PNG images are allowed.";
    } elseif ($file['size'] > 5000000) { 
        $message = "❌ FILE TOO LARGE: Maximum 5MB allowed.";
    } else {
        $upload_path = "uploads/";
        if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

        $filename = time() . "_check_{$user_id}.{$ext}";
        $target = $upload_path . $filename;

        if (move_uploaded_file($file['tmp_name'], $target)) {
            $stmt = $conn->prepare("INSERT INTO signature_records (user_id, signature_image, verification_result, doc_type) VALUES (?, ?, 'Pending', 'test')");
            $stmt->bind_param("is", $user_id, $target);
            $stmt->execute();
            $message = "✅ Document uploaded successfully. Status: PENDING ANALYSIS.";
        } else { 
            $message = "❌ Error uploading file."; 
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Request Verification - ARA BANK</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { background-color: #0e1323; color: white; font-family: 'Segoe UI', sans-serif; margin: 0; }
        .logo-header { background-color: #151a2e; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        .logo-image { width: 40px; height: 40px; margin-right: 15px; }
        .logo-container { display: flex; align-items: center; }
        
        .main-wrapper { display: flex; justify-content: center; align-items: center; min-height: 80vh; padding: 20px; }
        .container-verify { background-color: #1c223a; padding: 40px; border-radius: 12px; width: 100%; max-width: 500px; text-align: center; box-shadow: 0 0 20px rgba(0,0,0,0.3); }
        
        /* The Upload Box */
        .upload-area { 
            border: 2px dashed #00ffb3; /* Changed from red to neon blue/green */
            padding: 30px; 
            border-radius: 10px; 
            position: relative; 
            margin-bottom: 20px;
            cursor: pointer;
            transition: 0.3s;
        }
        .upload-area:hover { background: rgba(0, 255, 179, 0.05); }
        .upload-area input[type="file"] { position: absolute; width: 100%; height: 100%; top: 0; left: 0; opacity: 0; cursor: pointer; }
        
        /* The Submit Button - Blue/Green Style */
        .btn-submit { 
            width: 100%; 
            padding: 12px; 
            background-color: #00ffb3; 
            color: black; 
            border: none; 
            border-radius: 6px; 
            font-weight: bold; 
            font-size: 16px;
            cursor: pointer; 
        }
        .btn-submit:hover { background-color: #00d49b; }
        
        .btn-dark { color: #aaa; text-decoration: none; font-size: 14px; }
        .text-muted { color: #888; }
    </style>
</head>
<body>

<header class="logo-header">
    <div class="logo-container">
        <img src="logo.png" class="logo-image" alt="Logo">
        <h1 style="font-size: 20px; margin: 0;">ARA BANK</h1>
    </div>
    <a href="client_dashboard.php" class="btn-dark">&larr; Dashboard</a>
</header>

<div class="main-wrapper">
    <div class="container container-verify">
        <h2 style="color: #00ffb3;">Request Verification</h2>
        <p class="text-muted">Upload the document or signature you want to verify.</p>

        <?php if($message): ?>
            <p style="padding:10px; border-radius:6px; background: rgba(0, 255, 179, 0.1); color: #00ffb3;">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="upload-area">
                <span style="font-size:40px;">📂</span>
                <h3 style="margin:10px 0 0; color:white;">Drag & Drop Document</h3>
                <p class="text-muted" style="font-size:14px;">or click to browse</p>
                <input type="file" name="suspect_image" required accept="image/*" onchange="updateFileList(this)">
            </div>

            <div id="file-display" style="margin-bottom: 20px; color: #00ffb3; font-weight: bold;"></div>

            <button type="submit" class="btn-submit">Submit for Analysis</button>
        </form>
    </div>
</div>

<script>
    function updateFileList(input) {
        const display = document.getElementById('file-display');
        if (input.files.length > 0) {
            display.innerHTML = "📄 Selected: " + input.files[0].name;
        }
    }
</script>
</body>
</html>