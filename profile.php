<?php
session_start();
require_once('admin/inc/db_config.php');
require_once('inc/frontend.php');

// Check if user is logged in - FIXED: Show message instead of redirect
if (!isset($_SESSION['login']) || $_SESSION['login'] != true) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Login Required - HYATT HOTEL</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <?php require('inc/links.php'); ?>
        <style>
            :root {
                --teal: #2c3e50;
            }
            body {
                background: #f8f9fa;
                font-family: 'Segoe UI', Arial, sans-serif;
            }
            .login-container {
                min-height: 80vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .login-card {
                background: white;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
                padding: 50px;
                max-width: 500px;
                width: 90%;
                text-align: center;
            }
            .login-card i {
                font-size: 80px;
                color: var(--teal);
                margin-bottom: 20px;
            }
            .login-card h2 {
                color: #333;
                margin-bottom: 15px;
                font-weight: 600;
            }
            .login-card p {
                color: #666;
                margin-bottom: 30px;
                font-size: 16px;
            }
            .btn-login {
                background: var(--teal);
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                font-weight: 500;
                cursor: pointer;
                transition: all 0.3s;
                margin: 10px;
            }
            .btn-login:hover {
                background: #1a252f;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(44,62,80,0.3);
            }
            .btn-home {
                background: #6c757d;
                color: white;
                padding: 12px 40px;
                border: none;
                border-radius: 5px;
                font-size: 16px;
                text-decoration: none;
                display: inline-block;
                transition: all 0.3s;
            }
            .btn-home:hover {
                background: #5a6268;
                color: white;
                transform: translateY(-2px);
            }
        </style>
    </head>
    <body>
        <?php require('inc/header.php'); ?>
        
        <div class="container">
            <div class="login-container">
                <div class="login-card">
                    <i class="bi bi-person-lock"></i>
                    <h2>Login Required</h2>
                    <p>Please login to view and manage your profile information.</p>
                    <div>
                        <button class="btn-login" data-bs-toggle="modal" data-bs-target="#LoginModal">
                            <i class="bi bi-box-arrow-in-right"></i> Login Now
                        </button>
                    </div>
                    <div class="mt-3">
                        <a href="homepage.php" class="btn-home">
                            <i class="bi bi-house"></i> Back to Home
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <?php require('inc/footer.php'); ?>
        
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script>
        // Auto-show login modal when page loads
        document.addEventListener('DOMContentLoaded', function() {
            var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
            loginModal.show();
        });
        </script>
    </body>
    </html>
    <?php
    exit;
}

// User is logged in - continue with normal page
$user_id = $_SESSION['user_id'];

// Get user details
$q = "SELECT * FROM user_cred WHERE id = ?";
$values = [$user_id];
$res = select_data($q, $values, 'i');
$user = mysqli_fetch_assoc($res);

// Handle profile update
$success_msg = '';
$error_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($GLOBALS['con'], $_POST['name']);
    $phone = mysqli_real_escape_string($GLOBALS['con'], $_POST['phone']);
    $address = mysqli_real_escape_string($GLOBALS['con'], $_POST['address']);
    $pincode = mysqli_real_escape_string($GLOBALS['con'], $_POST['pincode']);
    
    $update_q = "UPDATE user_cred SET name = ?, phone = ?, address = ?, pincode = ? WHERE id = ?";
    $update_values = [$name, $phone, $address, $pincode, $user_id];
    $update_res = update_data($update_q, $update_values, 'ssssi');
    
    if ($update_res > 0) {
        $_SESSION['user_name'] = $name;
        $success_msg = 'Profile updated successfully!';
        
        // Refresh user data
        $res = select_data($q, $values, 'i');
        $user = mysqli_fetch_assoc($res);
    } else {
        $error_msg = 'Failed to update profile.';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Verify current password
    if (password_verify($current_password, $user['password'])) {
        if ($new_password === $confirm_password) {
            if (strlen($new_password) >= 8) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $update_q = "UPDATE user_cred SET password = ? WHERE id = ?";
                $update_values = [$hashed_password, $user_id];
                $update_res = update_data($update_q, $update_values, 'si');
                
                if ($update_res > 0) {
                    $success_msg = 'Password changed successfully!';
                } else {
                    $error_msg = 'Failed to change password.';
                }
            } else {
                $error_msg = 'Password must be at least 8 characters.';
            }
        } else {
            $error_msg = 'New passwords do not match.';
        }
    } else {
        $error_msg = 'Current password is incorrect.';
    }
}

// Handle profile picture upload
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['upload_picture'])) {
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0) {
        $target_dir = "images/users/";
        
        // Create directory if it doesn't exist
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        
        $image = $_FILES['profile_pic'];
        $ext = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        
        if (in_array($ext, $allowed)) {
            if ($image['size'] <= 2 * 1024 * 1024) { // 2MB max
                $new_filename = 'user_' . $user_id . '_' . time() . '.' . $ext;
                $target_file = $target_dir . $new_filename;
                
                if (move_uploaded_file($image['tmp_name'], $target_file)) {
                    // Delete old profile picture if not default
                    if ($user['profile'] != 'default-user.jpg' && file_exists($target_dir . $user['profile'])) {
                        unlink($target_dir . $user['profile']);
                    }
                    
                    $update_q = "UPDATE user_cred SET profile = ? WHERE id = ?";
                    $update_values = [$new_filename, $user_id];
                    update_data($update_q, $update_values, 'si');
                    
                    $_SESSION['user_profile'] = $new_filename;
                    $success_msg = 'Profile picture updated successfully!';
                    
                    // Refresh user data
                    $res = select_data($q, $values, 'i');
                    $user = mysqli_fetch_assoc($res);
                } else {
                    $error_msg = 'Failed to upload image.';
                }
            } else {
                $error_msg = 'Image size must be less than 2MB.';
            }
        } else {
            $error_msg = 'Only JPG, JPEG, PNG & WEBP files are allowed.';
        }
    }
}

// Format date of birth
$dob_formatted = !empty($user['dob']) ? date('Y-m-d', strtotime($user['dob'])) : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - HYATT HOTEL</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php require('inc/links.php'); ?>
    <style>
        :root {
            --teal: #2c3e50;
            --dark-teal: #1a252f;
        }
        
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            margin-bottom: 40px;
            text-align: center;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }
        
        .profile-sidebar {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 100px;
        }
        
        .profile-image {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--teal);
            margin: 0 auto 20px;
            display: block;
        }
        
        .profile-name {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .profile-name h3 {
            color: #333;
            font-weight: 600;
        }
        
        .profile-name p {
            color: #666;
            margin-bottom: 5px;
        }
        
        .profile-menu {
            list-style: none;
            padding: 0;
            margin: 20px 0 0;
        }
        
        .profile-menu li {
            margin-bottom: 10px;
        }
        
        .profile-menu li a {
            display: block;
            padding: 12px 15px;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            transition: 0.3s;
        }
        
        .profile-menu li a:hover {
            background: #f0f0f0;
            color: var(--teal);
        }
        
        .profile-menu li a.active {
            background: var(--teal);
            color: white;
        }
        
        .profile-menu li a i {
            width: 25px;
            margin-right: 10px;
        }
        
        .form-section {
            margin-bottom: 30px;
        }
        
        .form-section h4 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid var(--teal);
        }
        
        .btn-save {
            background: var(--teal);
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-save:hover {
            background: var(--dark-teal);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(44,62,80,0.3);
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 15px;
        }
        
        .info-item label {
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
            display: block;
        }
        
        .info-item .value {
            color: #333;
            font-size: 16px;
            font-weight: 500;
        }
        
        .custom-alert {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body class="bg-light">
    <?php require('inc/header.php'); ?>

    <!-- Profile Header -->
    <div class="profile-header">
        <div class="container">
            <h1 class="display-4 fw-bold">My Profile</h1>
            <p class="lead">Manage your account information and settings</p>
        </div>
    </div>

    <div class="container mb-5">
        <?php if($success_msg): ?>
            <div class="custom-alert" style="background-color: #28a745;">
                <i class="bi bi-check-circle me-2"></i> <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>
        
        <?php if($error_msg): ?>
            <div class="custom-alert" style="background-color: #dc3545;">
                <i class="bi bi-exclamation-triangle me-2"></i> <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>
        
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-4 mb-4">
                <div class="profile-sidebar">
                    <img src="<?php 
                        $profile_image = !empty($user['profile']) ? 'images/users/' . $user['profile'] : 'images/users/default-user.jpg';
                        if(!file_exists($profile_image)) {
                            $profile_image = 'images/users/default-user.jpg';
                        }
                        echo $profile_image;
                    ?>" alt="Profile" class="profile-image">
                    
                    <div class="profile-name">
                        <h3><?php echo htmlspecialchars($user['name']); ?></h3>
                        <p><i class="bi bi-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                        <p><i class="bi bi-phone"></i> <?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></p>
                    </div>
                    
                    <ul class="profile-menu">
                        <li><a href="#personal-info" class="active" onclick="showSection('personal-info')"><i class="bi bi-person"></i> Personal Information</a></li>
                        <li><a href="#change-password" onclick="showSection('change-password')"><i class="bi bi-key"></i> Change Password</a></li>
                        <li><a href="#upload-photo" onclick="showSection('upload-photo')"><i class="bi bi-camera"></i> Update Photo</a></li>
                        <li><a href="my_bookings.php"><i class="bi bi-calendar-check"></i> My Bookings</a></li>
                        <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Personal Information Section -->
                <div id="personal-info" class="profile-card">
                    <h4 class="mb-4"><i class="bi bi-person-circle me-2"></i>Personal Information</h4>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Full Name</label>
                                <div class="value"><?php echo htmlspecialchars($user['name']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Email Address</label>
                                <div class="value"><?php echo htmlspecialchars($user['email']); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Phone Number</label>
                                <div class="value"><?php echo htmlspecialchars($user['phone'] ?? 'Not provided'); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Date of Birth</label>
                                <div class="value"><?php echo !empty($user['dob']) ? date('d M Y', strtotime($user['dob'])) : 'Not provided'; ?></div>
                            </div>
                        </div>
                        <div class="col-12 mb-3">
                            <div class="info-item">
                                <label>Address</label>
                                <div class="value"><?php echo htmlspecialchars($user['address'] ?? 'Not provided'); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Pincode</label>
                                <div class="value"><?php echo htmlspecialchars($user['pincode'] ?? 'Not provided'); ?></div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="info-item">
                                <label>Member Since</label>
                                <div class="value"><?php echo !empty($user['created_at']) ? date('d M Y', strtotime($user['created_at'])) : 'N/A'; ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <button class="btn btn-outline-dark mt-3" onclick="editProfile()">
                        <i class="bi bi-pencil-square me-2"></i>Edit Profile
                    </button>
                </div>
                
                <!-- Edit Profile Form (Hidden by default) -->
                <div id="edit-profile" class="profile-card" style="display: none;">
                    <h4 class="mb-4"><i class="bi bi-pencil-square me-2"></i>Edit Profile</h4>
                    
                    <form method="POST" action="">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Address</label>
                                <textarea name="address" class="form-control" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="<?php echo htmlspecialchars($user['pincode'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mt-3">
                            <button type="submit" name="update_profile" class="btn btn-save">
                                <i class="bi bi-check-circle me-2"></i>Save Changes
                            </button>
                            <button type="button" class="btn btn-secondary ms-2" onclick="cancelEdit()">
                                <i class="bi bi-x-circle me-2"></i>Cancel
                            </button>
                        </div>
                    </form>
                </div>
                
                <!-- Change Password Section -->
                <div id="change-password" class="profile-card" style="display: none;">
                    <h4 class="mb-4"><i class="bi bi-key me-2"></i>Change Password</h4>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="new_password" class="form-control" required>
                            <small class="text-muted">Minimum 8 characters</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <button type="submit" name="change_password" class="btn btn-save">
                            <i class="bi bi-check-circle me-2"></i>Change Password
                        </button>
                    </form>
                </div>
                
                <!-- Upload Photo Section -->
                <div id="upload-photo" class="profile-card" style="display: none;">
                    <h4 class="mb-4"><i class="bi bi-camera me-2"></i>Update Profile Photo</h4>
                    
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="text-center mb-4">
                            <img src="<?php echo $profile_image; ?>" alt="Current Profile" style="width: 150px; height: 150px; border-radius: 50%; object-fit: cover; border: 3px solid var(--teal);">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Choose New Photo</label>
                            <input type="file" name="profile_pic" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                            <small class="text-muted">Max 2MB. JPG, PNG, WEBP only.</small>
                        </div>
                        
                        <div id="imagePreview" class="text-center mb-3" style="display: none;">
                            <img src="" alt="Preview" style="max-width: 200px; max-height: 200px; border-radius: 10px;">
                        </div>
                        
                        <button type="submit" name="upload_picture" class="btn btn-save">
                            <i class="bi bi-upload me-2"></i>Upload Photo
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php require('inc/footer.php'); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show different sections
        function showSection(sectionId) {
            // Hide all sections
            document.getElementById('personal-info').style.display = 'none';
            document.getElementById('edit-profile').style.display = 'none';
            document.getElementById('change-password').style.display = 'none';
            document.getElementById('upload-photo').style.display = 'none';
            
            // Show selected section
            document.getElementById(sectionId).style.display = 'block';
            
            // Update active menu
            document.querySelectorAll('.profile-menu a').forEach(link => {
                link.classList.remove('active');
            });
            event.target.classList.add('active');
        }
        
        // Edit profile
        function editProfile() {
            document.getElementById('personal-info').style.display = 'none';
            document.getElementById('edit-profile').style.display = 'block';
        }
        
        // Cancel edit
        function cancelEdit() {
            document.getElementById('edit-profile').style.display = 'none';
            document.getElementById('personal-info').style.display = 'block';
        }
        
        // Image preview
        document.querySelector('input[name="profile_pic"]')?.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let preview = document.getElementById('imagePreview');
                    preview.querySelector('img').src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
        
        // Auto-hide alerts after 3 seconds
        setTimeout(() => {
            document.querySelectorAll('.custom-alert').forEach(alert => {
                alert.style.display = 'none';
            });
        }, 3000);
        
        // Check URL hash on page load
        window.addEventListener('load', function() {
            if (window.location.hash === '#change-password') {
                showSection('change-password');
            } else if (window.location.hash === '#upload-photo') {
                showSection('upload-photo');
            }
        });
    </script>
</body>
</html>