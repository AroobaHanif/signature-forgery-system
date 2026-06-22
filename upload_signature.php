<?php 
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo "<h3 style='color:white;'>Please <a href='login.php'>log in</a> first.</h3>";
    exit();
}

$message = '';
$message_class = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['signatures'])) {
    $user_id = $_SESSION['user_id'];
    $files = $_FILES['signatures'];
    $upload_path = "signatures/";

    if (!is_dir($upload_path)) {
        mkdir($upload_path, 0777, true);
    }

    $valid_files = [];
    $invalid_files = [];

    for ($i = 0; $i < count($files['name']); $i++) {
        $tmp = $files['tmp_name'][$i];
        $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));

        // Only allow PNG files
        if ($ext !== 'png') {
            $invalid_files[] = $files['name'][$i];
            continue;
        }

        $img_info = getimagesize($tmp);
        if (!$img_info) {
            $invalid_files[] = $files['name'][$i];
            continue;
        }

        $width = $img_info[0];
        $height = $img_info[1];

        // Reject too small images
        if ($width < 50 || $height < 20) {
            $invalid_files[] = $files['name'][$i];
            continue;
        }

        $valid_files[] = $i;
    }

    // Save valid files
    if (count($valid_files) > 0) {
        $saved = 0;
        foreach ($valid_files as $i) {
            $tmp = $files['tmp_name'][$i];
            $filename = time() . "_u{$user_id}_sig_$i.png";
            $target = $upload_path . $filename;

            if (move_uploaded_file($tmp, $target)) {
                $stmt = $conn->prepare("INSERT INTO signature_records (user_id, signature_image, verification_result) VALUES (?, ?, 'Pending')");
                $stmt->bind_param("is", $user_id, $target);
                $stmt->execute();
                $saved++;
            }
        }
        $message = "✅ $saved PNG signature image(s) uploaded successfully.";
        $message_class = 'message';
    }

    if (count($invalid_files) > 0) {
        $message .= " ❌ The following files are not valid PNG signature images: " . implode(", ", $invalid_files);
        $message_class = 'error';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Signature for Verification - ARA BANK</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background-color: #0e1323;
            color: white;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }
        .logo-header {
            background-color: #151a2e;
            padding: 15px 30px;
            display: flex;
            align-items: center;
        }
        .logo-image {
            width: 50px;
            height: 50px;
            margin-right: 15px;
            object-fit: contain;
        }
        .logo-header h1 {
            color: #ffffff;
            font-size: 22px;
            margin: 0;
        }
        .container {
            max-width: 600px;
            margin: 60px auto;
            background-color: #1c223a;
            padding: 30px;
            border-radius: 12px;
        }
        h2 {
            color: #00ffb3;
            text-align: center;
        }
        input[type="file"] {
            width: 100%;
            padding: 10px;
            background-color: #151a2e;
            color: white;
            border: 1px solid #444;
            border-radius: 6px;
            margin-top: 15px;
        }
        button {
            margin-top: 20px;
            padding: 10px;
            width: 100%;
            background-color: #00ffb3;
            color: black;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background-color: #00d49b;
        }
        .message {
            text-align: center;
            margin-top: 20px;
            color: #00ffb3;
        }
        .error {
            text-align: center;
            margin-top: 20px;
            color: red;
        }
    </style>
</head>
<body>

<header class="logo-header">
    <img src="logo.png" alt="ARA BANK Logo" class="logo-image">
    <h1>ARA BANK</h1>
</header>

<div class="container">
    <h2>Upload Signature for Verification</h2>

    <?php 
    if (!empty($message)) {
        echo "<p class='{$message_class}'>$message</p>";
    }
    ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Select PNG signature images:</label>
        <input type="file" name="signatures[]" accept=".png,image/png" multiple required>
        <button type="submit">Upload Signature(s)</button>
    </form>
</div>

</body>
</html>
