<?php
include 'db.php';

echo "<h2>🔧 Fixing Users Table...</h2>";

// 1. Add 'profile_picture' if missing
$conn->query("ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) DEFAULT ''");

// 2. Add 'cnic' if missing
$conn->query("ALTER TABLE users ADD COLUMN cnic VARCHAR(20) DEFAULT ''");

// 3. Add 'phone' if missing
$conn->query("ALTER TABLE users ADD COLUMN phone VARCHAR(20) DEFAULT ''");

// 4. Add 'full_name' if missing
$conn->query("ALTER TABLE users ADD COLUMN full_name VARCHAR(100) DEFAULT ''");

echo "✅ Database columns checked and fixed.<br>";
echo "<h3>Current Columns in 'users' table:</h3>";

$result = $conn->query("DESCRIBE users");
while($row = $result->fetch_assoc()) {
    echo "• " . $row['Field'] . "<br>";
}

echo "<br><strong>👉 Now go back and try Registering again!</strong>";
?>