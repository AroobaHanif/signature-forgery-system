<?php
include 'db.php';

echo "<h2>Updating Database...</h2>";

// 1. Add doc_type column if it's missing
$sql = "ALTER TABLE signature_records ADD COLUMN doc_type VARCHAR(20) DEFAULT 'test'";
if ($conn->query($sql) === TRUE) {
    echo "✅ 'doc_type' column added successfully.<br>";
} else {
    echo "ℹ️ Column might already exist (Error: " . $conn->error . ")<br>";
}

echo "<h3>Current Columns in 'signature_records':</h3>";
$result = $conn->query("DESCRIBE signature_records");
while($row = $result->fetch_assoc()) {
    echo $row['Field'] . " | ";
}

echo "<br><br><strong>Done! Go back and try uploading again.</strong>";
?>