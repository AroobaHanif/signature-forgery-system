<?php
session_start();

// Unset only client-specific session variables
unset($_SESSION['user_id']);
unset($_SESSION['username']);

// Optional: If no other session data exists, you can destroy it, 
// but unsetting is safer for multi-role sessions.
header("Location: login.php");
exit();
?>