<?php
session_start();

// Unset only admin-specific session variables
unset($_SESSION['admin_id']);
unset($_SESSION['admin_username']);

header("Location: admin_login.php");
exit();
?>