<?php
session_start();

// 1. Clear Data
$_SESSION = array();

// 2. Destroy Session
session_destroy();

// 3. Force Redirect (PHP)
header("Location: login.php");

// 4. Force Redirect (JavaScript Backup - in case PHP fails)
echo '<script>window.location.href="login.php";</script>';
exit();
?>