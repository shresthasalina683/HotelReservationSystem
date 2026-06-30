<?php
session_start();

// Remove ONLY user sessions
unset($_SESSION['login']);
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_profile']);
// Keep admin sessions intact

// Redirect to homepage
header('Location: homepage.php');
exit;
?>