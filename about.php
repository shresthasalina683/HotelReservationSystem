<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Hotel - About Us</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
<?php require('inc/links.php'); ?>
<?php require('inc/frontend.php'); ?>

<style>
.about-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 60px 0;
}
.stat-card {
    background: white;
    border-radius: 10px;
    padding: 30px;
    text-align: center;
    transition: 0.3s;
    border-bottom: 4px solid var(--teal);
}
.stat-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.stat-icon {
    font-size: 48px;
    color: var(--teal);
    margin-bottom: 15px;
}
.stat-number {
    font-size: 36px;
    font-weight: 700;
    color: #333;
    margin-bottom: 5px;
}
.stat-label {
    color: #666;
    font-size: 16px;
    text-transform: uppercase;
    letter-spacing: 1px;
}
.team-card {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    transition: 0.3s;
    border: none;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.team-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 30px rgba(0,0,0,0.15);
}
.team-img {
    width: 100%;
    height: 280px;
    object-fit: cover;
}
.team-info {
    padding: 20px;
    text-align: center;
}
.team-name {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #333;
}
.team-role {
    color: var(--teal);
    font-size: 14px;
    margin-bottom: 15px;
}
</style>
</head>
<body class="bg-light">

<?php 
require('inc/header.php');
$settings = getSettings();
$team = getTeam();

// Get stats
$con = $GLOBALS['con'];
$rooms_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM rooms WHERE status=1"))['count'] ?? 0;
$users_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM user_cred"))['count'] ?? 0;
$reviews_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM rating_review"))['count'] ?? 0;
$staff_count = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) as count FROM team_details"))['count'] ?? 0;
?>

<!-- Hero Section -->
<div class="about-section text-center">
  <div class="container">
    <h1 class="display-4 fw-bold mb-3">About Hyatt Hotel</h1>
    <p class="lead">Experience luxury redefined in the heart of Kathmandu since 2010</p>
  </div>
</div>

<!-- Story Section -->
<div class="container my-5">
  <div class="row align-items-center">
    <div class="container my-5">
  <div class="row align-items-center">
    <div class="col-lg-6 mb-4">
      <h2 class="fw-bold mb-4">Our Journey</h2>
      <p class="text-muted">It all began in 2010 with a simple dream – to create a home away from home for travelers visiting Kathmandu. Today, Hyatt Hotel stands tall as a symbol of Nepalese hospitality, where every guest is treated like family.</p>
      <p class="text-muted">Step into our world of 100+ beautifully crafted rooms, each designed to give you stunning views of the Himalayas or our vibrant city. Whether you're here for business or pleasure, our award-winning restaurant and modern fitness center are ready to pamper you.</p>
      <p class="text-muted">But what truly makes us special is our people. Our team doesn't just work here – they pour their hearts into making your stay unforgettable. Come experience the magic of Hyatt, where every moment feels like a warm hug.</p>
    </div>
    <div class="col-lg-6 mb-4">
      <img src="images/Screenshot 2026-02-21 152057.png" class="img-fluid rounded shadow" alt="Hyatt Hotel Exterior">
    </div>
  </div>
</div>
  </div>
</div>

<!-- Stats Section -->
<div class="container my-5">
  <div class="row g-4">
    <div class="col-lg-3 col-md-6">
      <div class="stat-card">
        <i class="bi bi-building stat-icon"></i>
        <div class="stat-number">20+</div>
        <div class="stat-label">Luxury Rooms</div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="stat-card">
  <i class="bi bi-building stat-icon"></i>
  <div class="stat-number">100+</div>
  <div class="stat-label">Cozy Rooms</div>
</div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="stat-card">
  <i class="bi bi-people stat-icon"></i>
  <div class="stat-number">10k+</div>
  <div class="stat-label">Happy Faces</div>
</div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="stat-card">
  <i class="bi bi-person-badge stat-icon"></i>
  <div class="stat-number">50+</div>
  <div class="stat-label">Friendly Staff</div>
</div>
    </div>
  </div>
</div>

<!-- Mission & Vision -->
<div class="container my-5">
  <div class="row">
    <div class="col-md-6 mb-4">
      <div class="bg-white p-4 rounded shadow h-100">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-bullseye fs-1 text-primary me-3"></i>
          <h3 class="mb-0">Our Mission</h3>
        </div>
        <p class="text-muted">To provide exceptional hospitality experiences that exceed our guests' expectations, creating lasting memories through personalized service, luxurious accommodations, and authentic Nepalese warmth.</p>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="bg-white p-4 rounded shadow h-100">
        <div class="d-flex align-items-center mb-3">
          <i class="bi bi-eye fs-1 text-primary me-3"></i>
          <h3 class="mb-0">Our Vision</h3>
        </div>
        <p class="text-muted">To be Kathmandu's most preferred luxury hotel, recognized globally for our commitment to excellence, sustainable practices, and authentic Nepalese hospitality.</p>
      </div>
    </div>
  </div>
</div>

<!-- Management Team -->
<h2 class="text-center fw-bold mb-5">Our Management Team</h2>
<div class="container mb-5">
  <div class="row">
    <?php 
    if(mysqli_num_rows($team) > 0) {
      while($member = mysqli_fetch_assoc($team)) {
        $image = !empty($member['picture']) ? 'images/team/' . $member['picture'] : 'images/default-user.jpg';
    ?>
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="team-card">
        <img src="<?php echo $image; ?>" class="team-img" alt="<?php echo $member['name']; ?>">
        <div class="team-info">
          <h5 class="team-name"><?php echo $member['name']; ?></h5>
          <p class="team-role">Management Team</p>
        </div>
      </div>
    </div>
    <?php 
      }
    } else {
      echo '<div class="col-12 text-center"><p class="text-muted">Management team coming soon.</p></div>';
    }
    ?>
  </div>
</div>

<?php require('inc/footer.php'); ?>
</body>
</html>