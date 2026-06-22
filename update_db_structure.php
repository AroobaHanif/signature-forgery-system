<?php
include 'db.php';

echo "<h2>Updating Database Structure...</h2>";

// Add a column to distinguish between 'reference' (training) and 'test' (verification)
$sql = "ALTER TABLE signature_records ADD COLUMN doc_type VARCHAR(20) DEFAULT 'test'";

if ($conn->query($sql) === TRUE) {
    echo "✅ 'doc_type' column added successfully.<br>";
} else {
    // Ignore error if column already exists
    echo "ℹ️ Database is already updated.<br>";
}

echo "<br><strong>Done! You can delete this file now.</strong>";
?>