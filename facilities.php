<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Hotel - Facilities</title>
<?php require('inc/links.php'); ?>
<?php require('inc/frontend.php'); ?>
<style>
.facility-card {
    background: white;
    border-radius: 10px;
    padding: 30px 20px;
    text-align: center;
    transition: 0.3s;
    height: 100%;
    border-bottom: 4px solid transparent;
}
.facility-card:hover {
    transform: translateY(-10px);
    border-bottom-color: var(--teal);
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.facility-icon {
    font-size: 48px;
    color: var(--teal);
    margin-bottom: 20px;
}
.facility-card h4 {
    color: #333;
    margin-bottom: 15px;
    font-size: 20px;
}
.facility-card p {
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
$facilities = getFacilities();
?>

<!-- Page Header -->
<div class="container-fluid bg-primary py-5 mb-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
  <div class="container text-center text-white">
    <h1 class="display-4 fw-bold">Our Facilities</h1>
    <p class="lead">Experience world-class amenities designed for your comfort</p>
  </div>
</div>

<div class="container mb-5">
  <div class="row g-4">
    <?php 
    $facility_descriptions = [
        'WiFi' => 'High-speed fiber optic internet available throughout the hotel. Perfect for business travelers and streaming.',
        'Swimming Pool' => 'Outdoor infinity pool with panoramic views of the Himalayas. Open 6 AM to 8 PM.',
        'Restaurant' => 'Multi-cuisine restaurant serving authentic Nepali, Indian, and Continental dishes.',
        'Spa' => 'Luxurious spa treatments including traditional Nepali massage and aromatherapy.',
        'Gym' => 'Fully equipped fitness center with modern cardio and strength training equipment.',
        'Parking' => 'Secure valet parking with 24/7 surveillance for all guests.',
        'Conference Hall' => 'State-of-the-art meeting spaces for corporate events and social gatherings.',
        'Bar' => 'Elegant bar serving premium wines, spirits, and signature cocktails.',
        'Room Service' => '24/7 in-room dining service with an extensive menu.',
        'Laundry' => 'Same-day laundry and dry cleaning services available.',
        'Airport Shuttle' => 'Convenient airport pickup and drop-off service.',
        'Business Center' => 'Fully equipped business center with printing and secretarial services.'
    ];
    
    if(mysqli_num_rows($facilities) > 0) {
      while($fac = mysqli_fetch_assoc($facilities)) {
    ?>
    <div class="col-lg-4 col-md-6">
      <div class="facility-card shadow-sm">
        <i class="<?php echo $fac['icon']; ?> facility-icon"></i>
        <h4><?php echo $fac['name']; ?></h4>
        <p><?php echo $facility_descriptions[$fac['name']] ?? 'Premium facility for your comfort and convenience.'; ?></p>
      </div>
    </div>
    <?php 
      }
    } else {
      echo "<div class='col-12 text-center'><p class='text-muted'>Our facilities are being updated. Please check back soon.</p></div>";
    }
    ?>
  </div>
</div>

<?php require('inc/footer.php'); ?>
</body>
</html>