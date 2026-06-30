<?php
session_start();

// Remove ONLY admin sessions
unset($_SESSION['adminLogin']);
unset($_SESSION['adminId']);
// Keep user sessions intact

// Redirect to admin login
header('Location: index.php');
exit;
?>