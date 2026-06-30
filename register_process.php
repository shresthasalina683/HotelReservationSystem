<?php
session_start();
require_once('admin/inc/db_config.php');

// Disable error display for JSON response
ini_set('display_errors', 0);
error_reporting(E_ALL);

// Set JSON header
header('Content-Type: application/json');

// Check if it's a POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check if register parameter exists
if (!isset($_POST['register'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request - missing register parameter']);
    exit;
}

// Get and validate POST data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$address = isset($_POST['address']) ? trim($_POST['address']) : '';
$pincode = isset($_POST['pincode']) ? trim($_POST['pincode']) : '';
$dob = isset($_POST['dob']) ? trim($_POST['dob']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

// Validate required fields
if (empty($name) || empty($email) || empty($phone) || empty($address) || empty($pincode) || empty($dob) || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required!']);
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Invalid email format!']);
    exit;
}

// Validate password match
if ($password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match!']);
    exit;
}

// Validate password length
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters!']);
    exit;
}

// Check database connection
if (!$con) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// Escape strings for database
$name = mysqli_real_escape_string($con, $name);
$email = mysqli_real_escape_string($con, $email);
$phone = mysqli_real_escape_string($con, $phone);
$address = mysqli_real_escape_string($con, $address);
$pincode = mysqli_real_escape_string($con, $pincode);
$dob = mysqli_real_escape_string($con, $dob);
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if email already exists
$check_query = "SELECT id FROM user_cred WHERE email = '$email'";
$check_result = mysqli_query($con, $check_query);

if (!$check_result) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
    exit;
}

if (mysqli_num_rows($check_result) > 0) {
    echo json_encode(['success' => false, 'message' => 'Email already registered!']);
    exit;
}

// Handle profile picture upload (optional)
$profile = 'default-user.jpg';

if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
    $target_dir = "images/users/";
    
    // Create directory if it doesn't exist
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_size = $_FILES['profile_pic']['size'];
    $file_tmp = $_FILES['profile_pic']['tmp_name'];
    $file_name = $_FILES['profile_pic']['name'];
    
    // Get file extension
    $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    // Check file size (max 2MB)
    if ($file_size > 2 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File too large. Max 2MB allowed.']);
        exit;
    }
    
    // Check file type
    if (in_array($ext, $allowed)) {
        $profile = time() . '_' . uniqid() . '.' . $ext;
        $target_file = $target_dir . $profile;
        
        if (move_uploaded_file($file_tmp, $target_file)) {
            // File uploaded successfully
        } else {
            $profile = 'default-user.jpg';
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP']);
        exit;
    }
}

// Generate random token for email verification
$token = bin2hex(random_bytes(16));

// Insert user into user_cred table
$query = "INSERT INTO user_cred (name, email, phone, address, pincode, dob, profile, password, status, is_verified, token, created_at) 
          VALUES ('$name', '$email', '$phone', '$address', '$pincode', '$dob', '$profile', '$hashed_password', 1, 0, '$token', NOW())";

if (mysqli_query($con, $query)) {
    echo json_encode(['success' => true, 'message' => 'Registration successful! Please login.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . mysqli_error($con)]);
}
exit;
?>