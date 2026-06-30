<?php
// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white px-lg-3 py-lg-2 shadow sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold fs-3 h-font" href="homepage.php">HYATT HOTEL</a>

    <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
      data-bs-target="#navbarSupportedContent">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="homepage.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="facilities.php">Facilities</a></li>
        <li class="nav-item"><a class="nav-link" href="features.php">Features</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact us</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
      </ul>

      <div class="d-flex" id="userSection">
        <?php if(isset($_SESSION['login']) && $_SESSION['login'] == true): ?>
          <div class="dropdown">
            <button class="btn btn-outline-dark dropdown-toggle d-flex align-items-center" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
              <?php 
              // Check if profile image exists
              $profile_pic = isset($_SESSION['user_profile']) && !empty($_SESSION['user_profile']) 
                  ? 'images/users/' . $_SESSION['user_profile'] 
                  : 'images/users/default-user.jpg';
              
              // Check if file exists, otherwise use default
              if(!file_exists($profile_pic)) {
                  $profile_pic = 'images/users/default-user.jpg';
              }
              ?>
              <img src="<?php echo $profile_pic; ?>" alt="Profile" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover; margin-right: 8px;">
              <?php echo $_SESSION['user_name']; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
              <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person"></i> My Profile</a></li>
              <li><a class="dropdown-item" href="my_bookings.php"><i class="bi bi-calendar-check"></i> My Bookings</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item" href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
          </div>
        <?php else: ?>
          <button class="btn btn-outline-dark me-2" data-bs-toggle="modal" data-bs-target="#LoginModal">Login</button>
          <button class="btn btn-outline-dark" data-bs-toggle="modal" data-bs-target="#RegisterModal">Register</button>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- JavaScript for Active Navigation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop();
    const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
    
    navLinks.forEach(link => {
        const linkPage = link.getAttribute('href');
        if (linkPage === currentPage) {
            link.classList.add('active');
        }
    });
});
</script>

<!-- LOGIN MODAL -->
<div class="modal fade" id="LoginModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="loginForm" method="POST">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="bi bi-person-circle me-2"></i>User Login
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div id="loginAlert" class="alert" style="display: none;"></div>
          
          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <div class="d-flex justify-content-between align-items-center">
            <button type="submit" class="btn btn-dark" name="login">LOGIN</button>
            <a href="#" class="text-decoration-none" data-bs-toggle="modal" data-bs-target="#ForgotPasswordModal" data-bs-dismiss="modal">Forgot password?</a>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- REGISTER MODAL -->
<div class="modal fade" id="RegisterModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <form id="registerForm" method="POST" enctype="multipart/form-data">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="bi bi-person-lines-fill me-2"></i>User Registration
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">
          <div id="registerAlert" class="alert" style="display: none;"></div>
          
          <span class="badge bg-light text-dark mb-3 d-block">
            Note: Details must match your official ID.
          </span>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label>Name</label>
              <input type="text" name="name" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Phone</label>
              <input type="number" name="phone" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Picture</label>
              <input type="file" name="profile_pic" class="form-control" accept="image/*">
              <small class="text-muted">Leave empty for default avatar</small>
            </div>
            
            <div class="col-md-12 mb-3">
              <label>Address</label>
              <textarea name="address" class="form-control" rows="2" required></textarea>
            </div>

            <div class="col-md-6 mb-3">
              <label>Pincode</label>
              <input type="number" name="pincode" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Date of Birth</label>
              <input type="date" name="dob" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
              <label>Password</label>
              <input type="password" name="password" id="regPassword" class="form-control" required>
              <small class="text-muted">Minimum 8 characters</small>
            </div>
            
            <div class="col-md-6 mb-3">
              <label>Confirm Password</label>
              <input type="password" name="confirm_password" id="confirmPassword" class="form-control" required>
              <small id="passwordMatchMsg" class="text-muted"></small>
            </div>
          </div>            
          
          <button type="submit" class="btn btn-dark w-100 mt-3" name="register">REGISTER</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- FORGOT PASSWORD MODAL - Normal styling like login modal -->
<div class="modal fade" id="ForgotPasswordModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">
          <i class="bi bi-question-circle me-2"></i>Forgot Password?
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info">
          <i class="bi bi-info-circle me-2"></i>
          Please contact hotel reception to reset your password.
        </div>
        
        <div class="text-center p-3">
          <h6 class="mb-3">Contact Information:</h6>
          <p class="mb-2">
            <i class="bi bi-telephone me-2 text-primary"></i> 
            <strong>+977-1-4411222</strong>
          </p>
          <p class="mb-2">
            <i class="bi bi-envelope me-2 text-primary"></i> 
            <strong>info@hyathotel.com</strong>
          </p>
          <p class="mb-2">
            <i class="bi bi-building me-2 text-primary"></i> 
            <strong>Visit Front Desk</strong>
          </p>
          <hr>
          <p class="text-muted small">
            Our staff will verify your identity and help reset your password.
          </p>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
// Password match validation
document.getElementById('confirmPassword').addEventListener('keyup', function() {
    let password = document.getElementById('regPassword').value;
    let confirm = this.value;
    let msg = document.getElementById('passwordMatchMsg');
    
    if(confirm.length === 0) {
        msg.textContent = '';
    } else if(password === confirm) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = 'green';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = 'red';
    }
});

// Handle login form submission
document.getElementById('loginForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let formData = new FormData(this);
    formData.append('login', '1');
    
    let alertDiv = document.getElementById('loginAlert');
    alertDiv.style.display = 'block';
    alertDiv.className = 'alert alert-info';
    alertDiv.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
    
    fetch('login_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if(data.success) {
            alertDiv.className = 'alert alert-success';
            alertDiv.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message;
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            alertDiv.className = 'alert alert-danger';
            alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + data.message;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alertDiv.className = 'alert alert-danger';
        alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Connection error. Please try again.';
    });
});

// Handle register form submission
document.getElementById('registerForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let password = document.getElementById('regPassword').value;
    let confirm = document.getElementById('confirmPassword').value;
    
    if(password !== confirm) {
        alert('Passwords do not match!');
        return;
    }
    
    if(password.length < 8) {
        alert('Password must be at least 8 characters!');
        return;
    }
    
    let formData = new FormData(this);
    formData.append('register', '1');
    
    let alertDiv = document.getElementById('registerAlert');
    alertDiv.style.display = 'block';
    alertDiv.className = 'alert alert-info';
    alertDiv.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';
    
    fetch('register_process.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok');
        }
        return response.json();
    })
    .then(data => {
        if(data.success) {
            alertDiv.className = 'alert alert-success';
            alertDiv.innerHTML = '<i class="bi bi-check-circle"></i> ' + data.message;
            
            // Reset form
            document.getElementById('registerForm').reset();
            
            // Close register modal and open login modal after 2 seconds
            setTimeout(() => {
                var registerModal = bootstrap.Modal.getInstance(document.getElementById('RegisterModal'));
                if(registerModal) {
                    registerModal.hide();
                }
                
                // Clear alert
                alertDiv.style.display = 'none';
                
                // Show success message in login modal
                let loginAlert = document.getElementById('loginAlert');
                loginAlert.style.display = 'block';
                loginAlert.className = 'alert alert-success';
                loginAlert.innerHTML = '<i class="bi bi-check-circle"></i> Registration successful! Please login.';
                
                var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
                loginModal.show();
            }, 2000);
        } else {
            alertDiv.className = 'alert alert-danger';
            alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> ' + data.message;
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alertDiv.className = 'alert alert-danger';
        alertDiv.innerHTML = '<i class="bi bi-exclamation-triangle"></i> Connection error. Please try again.';
    });
});

// Reset alerts when modals are closed
document.getElementById('LoginModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('loginAlert').style.display = 'none';
    document.getElementById('loginForm').reset();
});

document.getElementById('RegisterModal').addEventListener('hidden.bs.modal', function () {
    document.getElementById('registerAlert').style.display = 'none';
    document.getElementById('registerForm').reset();
    document.getElementById('passwordMatchMsg').textContent = '';
});

document.getElementById('ForgotPasswordModal').addEventListener('hidden.bs.modal', function () {
    // Show login modal again when forgot password modal is closed
    var loginModal = new bootstrap.Modal(document.getElementById('LoginModal'));
    loginModal.show();
});

// Handle forgot password link click
document.querySelector('a[data-bs-target="#ForgotPasswordModal"]').addEventListener('click', function() {
    // Hide login modal
    var loginModal = bootstrap.Modal.getInstance(document.getElementById('LoginModal'));
    if(loginModal) {
        loginModal.hide();
    }
});
</script>

<!-- ADD BOOTSTRAP JAVASCRIPT HERE -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>