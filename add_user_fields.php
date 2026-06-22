<?php
include 'db.php';

echo "<h2>Adding User Fields to Database</h2>";

// Add CNIC field
$sql = "ALTER TABLE users ADD COLUMN cnic VARCHAR(15) AFTER email";
if ($conn->query($sql) === TRUE) {
    echo "✅ CNIC field added successfully<br>";
} else {
    echo "❌ Error adding CNIC field: " . $conn->error . "<br>";
}

// Add phone field
$sql = "ALTER TABLE users ADD COLUMN phone VARCHAR(15) AFTER cnic";
if ($conn->query($sql) === TRUE) {
    echo "✅ Phone field added successfully<br>";
} else {
    echo "❌ Error adding phone field: " . $conn->error . "<br>";
}

// Add full_name field
$sql = "ALTER TABLE users ADD COLUMN full_name VARCHAR(100) AFTER phone";
if ($conn->query($sql) === TRUE) {
    echo "✅ Full name field added successfully<br>";
} else {
    echo "❌ Error adding full_name field: " . $conn->error . "<br>";
}

// Add profile_picture field
$sql = "ALTER TABLE users ADD COLUMN profile_picture VARCHAR(255) AFTER full_name";
if ($conn->query($sql) === TRUE) {
    echo "✅ Profile picture field added successfully<br>";
} else {
    echo "❌ Error adding profile_picture field: " . $conn->error . "<br>";
}

// Show current table structure
echo "<h3>Current Users Table Structure:</h3>";
$result = $conn->query("DESCRIBE users");
if ($result->num_rows > 0) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row["Field"] . "</td>";
        echo "<td>" . $row["Type"] . "</td>";
        echo "<td>" . $row["Null"] . "</td>";
        echo "<td>" . $row["Key"] . "</td>";
        echo "<td>" . $row["Default"] . "</td>";
        echo "<td>" . $row["Extra"] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
}

echo "<br><a href='register.php'>Go to Registration</a>";
?>

