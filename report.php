<?php
session_start();
include 'db.php';

if (!isset($_GET['id'])) die("Invalid Request");
$id = (int)$_GET['id'];

// Fetch the Record
$stmt = $conn->prepare("
    SELECT sr.*, u.full_name, u.cnic, u.email, u.phone 
    FROM signature_records sr 
    JOIN users u ON sr.user_id = u.id 
    WHERE sr.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (!$data) die("Record not found");

// COLOR LOGIC
$status = $data['verification_result'];
$color = ($status == 'Genuine' || $status == 'Verified') ? '#00ffb3' : '#ff4e4e'; // Green or Red
$status_text = strtoupper($status);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Forensic Report #<?= $id ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #eee; padding: 40px; }
        .paper {
            background: white; max-width: 800px; margin: 0 auto; padding: 50px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1); border-top: 10px solid <?= $color ?>;
        }
        .header { display: flex; justify-content: space-between; border-bottom: 2px solid #eee; padding-bottom: 20px; margin-bottom: 30px; }
        .logo h1 { margin: 0; color: #333; }
        .meta { text-align: right; color: #777; font-size: 14px; }
        
        .result-box {
            background: <?= $color ?>20; /* 20% Opacity */
            border: 2px solid <?= $color ?>;
            color: <?= ($status == 'Genuine' || $status == 'Verified') ? '#008f64' : '#b30000' ?>;
            padding: 20px; text-align: center; border-radius: 8px; margin: 30px 0;
        }
        .result-box h1 { margin: 0; font-size: 36px; letter-spacing: 2px; }
        
        .images { display: flex; gap: 20px; margin-top: 40px; }
        .img-box { flex: 1; text-align: center; }
        .img-box img { width: 100%; max-height: 150px; object-fit: contain; border: 1px solid #ddd; padding: 10px; }
        .img-box p { color: #888; font-size: 12px; text-transform: uppercase; margin-bottom: 5px; }

        .details { margin-top: 40px; }
        .row { display: flex; border-bottom: 1px solid #eee; padding: 10px 0; }
        .label { width: 150px; font-weight: bold; color: #555; }
        .val { color: #000; }

        @media print {
            body { background: white; padding: 0; }
            .paper { box-shadow: none; margin: 0; max-width: 100%; }
            .btn-print { display: none; }
        }
        .btn-print {
            background: #333; color: white; border: none; padding: 10px 20px; 
            cursor: pointer; float: right; border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="paper">
    <button onclick="window.print()" class="btn-print">🖨️ Print PDF</button>

    <div class="header">
        <div class="logo">
            <h1>ARA BANK</h1>
            <small>Forensic Analysis Unit</small>
        </div>
        <div class="meta">
            Report ID: #<?= $id ?><br>
            Date: <?= date('d M Y') ?>
        </div>
    </div>

    <div class="result-box">
        <small>FINAL VERIFICATION RESULT</small>
        <h1><?= $status_text ?></h1>
    </div>

    <div class="details">
        <div class="row"><div class="label">Client Name:</div><div class="val"><?= htmlspecialchars($data['full_name']) ?></div></div>
        <div class="row"><div class="label">CNIC:</div><div class="val"><?= htmlspecialchars($data['cnic']) ?></div></div>
        <div class="row"><div class="label">Analysis Date:</div><div class="val"><?= $data['verified_at'] ?></div></div>
        <div class="row"><div class="label">Verified By:</div><div class="val">Admin Officer (ID: <?= $data['verified_by'] ?>)</div></div>
    </div>

    <div class="images">
        <div class="img-box">
            <p>Questioned Signature</p>
            <img src="<?= htmlspecialchars($data['signature_image']) ?>">
        </div>
        </div>

    <div style="margin-top: 50px; font-size: 12px; color: #999; text-align: center;">
        This is a computer-generated forensic report. <br>
        ARA BANK Authentication System v2.0
    </div>
</div>

</body>
</html>