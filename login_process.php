<?php
session_start();
require_once('admin/inc/db_config.php');

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set header to return JSON
header('Content-Type: application/json');

if(isset($_POST['login'])) {
    
    if(empty($_POST['email']) || empty($_POST['password'])) {
        echo json_encode(['success' => false, 'message' => 'Email and password are required!']);
        exit;
    }
    
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = $_POST['password'];
    
    // Check if user exists in user_cred table
    $query = "SELECT * FROM user_cred WHERE email = '$email' AND status = 1";
    $result = mysqli_query($con, $query);
    
    if(!$result) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
        exit;
    }
    
    if(mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        
        // Verify password
        if(password_verify($password, $user['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_profile'] = $user['profile'];
            
            echo json_encode(['success' => true, 'message' => 'Login successful! Redirecting...']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Invalid password!']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Email not found or account inactive!']);
    }
    exit;
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}
?>