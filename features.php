<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Hotel - Features</title>
<?php require('inc/links.php'); ?>
<?php require('inc/frontend.php'); ?>
<style>
.feature-card {
    background: white;
    border-radius: 10px;
    padding: 30px 20px;
    text-align: center;
    transition: 0.3s;
    height: 100%;
    border-bottom: 4px solid transparent;
}
.feature-card:hover {
    transform: translateY(-10px);
    border-bottom-color: var(--teal);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.feature-icon {
    font-size: 48px;
    color: var(--teal);
    margin-bottom: 20px;
}
.feature-card h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 20px;
}
.feature-card p {
    color: #666;
    font-size: 14px;
    line-height: 1.6;
    margin-bottom: 0;
}
</style>
</head>
<body class="bg-light">

<?php 
require('inc/header.php'); 
$features = getFeatures();
?>

<!-- Page Header -->
<div class="container-fluid bg-primary py-5 mb-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container text-center text-white">
    <h1 class="display-4 fw-bold">Hotel Features</h1>
    <p class="lead">Discover what makes our hotel special and unique</p>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <?php 
    $feature_descriptions = [
        'Free WiFi' => 'Stay connected with high-speed internet throughout the hotel. Perfect for business and leisure travelers.',
        'Breakfast Included' => 'Start your day with our complimentary breakfast buffet featuring local and international dishes.',
        'Free Parking' => 'Convenient and secure parking for all guests at no additional cost.',
        'Airport Shuttle' => 'Hassle-free airport transfers to and from the hotel. Available 24/7.',
        '24/7 Reception' => 'Our friendly staff is always available to assist you with any requests.',
        'Room Service' => 'Enjoy delicious meals in the comfort of your room with our 24-hour room service.',
        'Laundry Service' => 'Keep your clothes fresh with our professional laundry and dry cleaning services.',
        'Concierge' => 'Let us help you plan your stay with tour bookings, restaurant reservations, and more.',
        'Pet Friendly' => 'We welcome your furry friends with special amenities and services.',
        'Business Center' => 'Stay productive with our fully equipped business center.',
        'Fitness Center' => 'Maintain your workout routine in our modern gym.',
        'Spa Services' => 'Relax and rejuvenate with our range of spa treatments.'
    ];
    
    if($features && mysqli_num_rows($features) > 0) {
      while($feature = mysqli_fetch_assoc($features)) {
    ?>
    <div class="col-lg-4 col-md-6">
      <div class="feature-card shadow-sm">
        <i class="<?php echo $feature['icon'] ?? 'bi bi-star'; ?> feature-icon"></i>
        <h4><?php echo $feature['name']; ?></h4>
        <p><?php echo $feature_descriptions[$feature['name']] ?? 'Premium feature for your comfort and convenience.'; ?></p>
      </div>
    </div>
    <?php 
      }
    } else {
      // Default features if database is empty
      $default_features = [
        ['icon' => 'bi bi-wifi', 'name' => 'Free WiFi', 'desc' => 'Stay connected with high-speed internet throughout the hotel.'],
        ['icon' => 'bi bi-cup-hot', 'name' => 'Breakfast Included', 'desc' => 'Start your day with our complimentary breakfast buffet.'],
        ['icon' => 'bi bi-car-front', 'name' => 'Free Parking', 'desc' => 'Convenient and secure parking for all guests.'],
        ['icon' => 'bi bi-airplane', 'name' => 'Airport Shuttle', 'desc' => 'Hassle-free airport transfers available 24/7.'],
        ['icon' => 'bi bi-clock', 'name' => '24/7 Reception', 'desc' => 'Our friendly staff is always available to assist you.'],
        ['icon' => 'bi bi-bell', 'name' => 'Room Service', 'desc' => 'Enjoy delicious meals in the comfort of your room.'],
        ['icon' => 'bi bi-droplet', 'name' => 'Laundry Service', 'desc' => 'Professional laundry and dry cleaning services.'],
        ['icon' => 'bi bi-chat', 'name' => 'Concierge', 'desc' => 'Let us help you plan your stay and activities.'],
        ['icon' => 'bi bi-heart', 'name' => 'Pet Friendly', 'desc' => 'We welcome your furry friends with special amenities.'],
        ['icon' => 'bi bi-briefcase', 'name' => 'Business Center', 'desc' => 'Stay productive in our fully equipped business center.'],
        ['icon' => 'bi bi-activity', 'name' => 'Fitness Center', 'desc' => 'Maintain your workout routine in our modern gym.'],
        ['icon' => 'bi bi-flower1', 'name' => 'Spa Services', 'desc' => 'Relax and rejuvenate with our spa treatments.']
      ];
      
      foreach($default_features as $feature):
    ?>
    <div class="col-lg-4 col-md-6">
      <div class="feature-card shadow-sm">
        <i class="<?php echo $feature['icon']; ?> feature-icon"></i>
        <h4><?php echo $feature['name']; ?></h4>
        <p><?php echo $feature['desc']; ?></p>
      </div>
    </div>
    <?php 
      endforeach;
    } 
    ?>
  </div>
</div>

<!-- Additional Features Section -->
<div class="container my-5">
  <div class="row align-items-center">
    <div class="col-lg-6 mb-4">
      <img src="images/Screenshot 2026-02-21 221630.png" alt="Hotel Features" class="img-fluid rounded shadow">
    </div>
    <div class="col-lg-6">
      <h2 class="mb-4">Why Choose Hyatt Hotel?</h2>
      <div class="d-flex mb-3">
        <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
        <div>
          <h5>Prime Location</h5>
          <p class="text-muted">Located in the heart of Kathmandu, close to major attractions.</p>
        </div>
      </div>
      <div class="d-flex mb-3">
        <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
        <div>
          <h5>Exceptional Service</h5>
          <p class="text-muted">Our staff is trained to provide the highest level of hospitality.</p>
        </div>
      </div>
      <div class="d-flex mb-3">
        <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
        <div>
          <h5>Best Price Guarantee</h5>
          <p class="text-muted">We offer competitive rates and special packages year-round.</p>
        </div>
      </div>
      <div class="d-flex mb-3">
        <i class="bi bi-check-circle-fill text-success me-3 fs-4"></i>
        <div>
          <h5>Clean & Safe</h5>
          <p class="text-muted">Highest standards of cleanliness and safety protocols.</p>
        </div>
      </div>
      <a href="rooms.php" class="btn btn-primary mt-3">Book Your Stay</a>
    </div>
  </div>
</div>

<?php require('inc/footer.php'); ?>
</body>
</html>