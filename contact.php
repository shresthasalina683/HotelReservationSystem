<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Regency Kathmandu - Contact Us</title>
<?php require('inc/links.php'); ?>
<?php require('inc/frontend.php'); ?>
<style>
.contact-info-card {
    background: white;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    transition: 0.3s;
    height: 100%;
}
.contact-info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.contact-icon {
    font-size: 40px;
    color: var(--teal);
    margin-bottom: 20px;
}
.social-link {
    display: inline-block;
    width: 45px;
    height: 45px;
    line-height: 45px;
    text-align: center;
    background: #f8f9fa;
    color: var(--teal);
    border-radius: 50%;
    margin: 0 5px;
    transition: 0.3s;
    font-size: 20px;
}
.social-link:hover {
    background: var(--teal);
    color: white;
    transform: translateY(-3px);
}
</style>
</head> 

<body class="bg-light">

<?php
require('inc/header.php');
require('admin/inc/db_config.php'); 
require('admin/inc/essentials.php'); 
?>

<!-- Page Header -->
<div class="container-fluid bg-primary py-5 mb-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container text-center text-white">
    <h1 class="display-4 fw-bold">Contact Us</h1>
    <p class="lead">We'd love to hear from you. Get in touch with us today!</p>
  </div>
</div>

<div class="container">
  <!-- Contact Info Cards -->
  <div class="row g-4 mb-5">
    <div class="col-lg-4 col-md-6">
      <div class="contact-info-card shadow-sm">
        <i class="bi bi-geo-alt-fill contact-icon"></i>
        <h5>Visit Us</h5>
        <p>Taragaon, Boudha</p>
        <p>Kathmandu, Nepal</p>
        <a href="https://goo.gl/maps/HyattRegencyKathmandu" target="_blank" class="text-decoration-none">Get Directions →</a>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="contact-info-card shadow-sm">
        <i class="bi bi-telephone-fill contact-icon"></i>
        <h5>Call Us</h5>
        <p>Reservations: +977 1 449 1234</p>
        <p>Front Desk: +977 1 449 1235</p>
        <p>Emergency: +977 1 449 1236</p>
        <a href="tel:+97714491234" class="text-decoration-none">Call Now →</a>
      </div>
    </div>
    <div class="col-lg-4 col-md-6">
      <div class="contact-info-card shadow-sm">
        <i class="bi bi-envelope-fill contact-icon"></i>
        <h5>Email Us</h5>
        <p>General: info.kathmandu@hyatt.com</p>
        <p>Reservations: reservations.kathmandu@hyatt.com</p>
        <p>Sales: sales.kathmandu@hyatt.com</p>
        <a href="mailto:info.kathmandu@hyatt.com" class="text-decoration-none">Send Email →</a>
      </div>
    </div>
  </div>

  <!-- Social Media Section -->
  <div class="row mb-5">
    <div class="col-12">
      <div class="bg-white p-4 rounded shadow text-center">
        <h3 class="mb-4">Connect With Hyatt Regency Kathmandu</h3>
        <p class="text-muted mb-4">Follow us on social media for the latest updates, offers, and events at our Taragaon location</p>
        <div class="d-flex justify-content-center">
          <a href="https://www.facebook.com/HyattRegencyKathmandu" target="_blank" class="social-link" title="Facebook">
            <i class="bi bi-facebook"></i>
          </a>
          <a href="https://www.instagram.com/hyattregencykathmandu" target="_blank" class="social-link" title="Instagram">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="https://www.linkedin.com/company/hyatt-regency-kathmandu" target="_blank" class="social-link" title="LinkedIn">
            <i class="bi bi-linkedin"></i>
          </a>
        </div>
      </div>
    </div>
  </div>

  <!-- Business Hours -->
  <div class="row mb-5">
    <div class="col-12">
      <div class="bg-white p-4 rounded shadow">
        <h3 class="text-center mb-4">Business Hours</h3>
        <div class="row text-center">
          <div class="col-md-3">
            <h6>Monday - Friday</h6>
            <p class="text-muted">9:00 AM - 8:00 PM</p>
          </div>
          <div class="col-md-3">
            <h6>Saturday</h6>
            <p class="text-muted">10:00 AM - 6:00 PM</p>
          </div>
          <div class="col-md-3">
            <h6>Sunday</h6>
            <p class="text-muted">10:00 AM - 6:00 PM</p>
          </div>
          <div class="col-md-3">
            <h6>Hotel Services</h6>
            <p class="text-muted">24/7 Available</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <!-- Map -->
    <div class="col-lg-6 col-md-12 mb-4">
      <div class="bg-white rounded shadow p-3 h-100">
        <h4 class="mb-3">Find Us at Taragaon, Boudha</h4>
        <iframe class="w-100 rounded" height="400" 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3531.956876345678!2d85.349876543210!3d27.723456789012!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb190aa1a1a1a1%3A0x1234567890abcdef!2sHyatt%20Regency%20Kathmandu!5e0!3m2!1sen!2snp!4v1234567890!5m2!1sen!2snp" 
          style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        <p class="mt-2 text-muted"><i class="bi bi-geo-alt-fill me-2"></i>Taragaon, Boudha, Kathmandu, Nepal</p>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="col-lg-6 col-md-12 mb-4">
      <div class="bg-white rounded shadow p-4">
        <h4 class="mb-4">Send us a Message</h4>
        <form method="POST">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Your Name</label>
              <input type="text" name="name" class="form-control shadow-none" required placeholder="Enter your full name">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Email Address</label>
              <input type="email" name="email" class="form-control shadow-none" required placeholder="Enter your email">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label fw-bold">Subject</label>
              <input type="text" name="subject" class="form-control shadow-none" required placeholder="What is this about?">
            </div>
            <div class="col-12 mb-3">
              <label class="form-label fw-bold">Message</label>
              <textarea name="message" class="form-control shadow-none" rows="5" required placeholder="Your message..."></textarea>
            </div>
            <div class="col-12">
              <button type="submit" name="send" class="btn w-100 text-white custom-bg py-2 fw-bold">SEND MESSAGE</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php
if(isset($_POST['send'])) {
    $frm_data = filter_data($_POST);  // Using renamed function
    $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`, `date`, `seen`) VALUES (?,?,?,?,NOW(),0)";
    $values = [$frm_data['name'], $frm_data['email'], $frm_data['subject'], $frm_data['message']];
    $res = insert_data($q, $values, 'ssss');  // Using renamed function
    if($res == 1) {
        echo "<script>alert('success', 'Thank you! Your message has been sent. We will get back to you within 24 hours.');</script>";
    } else {
        echo "<script>alert('error', 'Something went wrong. Please try again.');</script>";
    }
}
?>

<?php require('inc/footer.php'); ?>
</body>
</html>