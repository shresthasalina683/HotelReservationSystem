<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hyatt Hotel - Luxury Stay in Kathmandu</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<?php 
// Include files
require('inc/links.php'); 
require_once('inc/frontend.php'); 

// Make sure database connection is available
global $con;
?>
<style>
:root {
    --teal: #2c3e50;
    --dark-teal: #1a252f;
}

.availability-form {
    margin-top: -50px;
    z-index: 2;
    position: relative;
}
@media screen and (max-width: 575px) {
    .availability-form {
        margin-top: 25px;
        padding: 0 35px;
    } 
}
.room-card {
    transition: 0.3s;
    border: 1px solid #e5e5e5;
    border-radius: 0;
    overflow: hidden;
}
.room-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    border-color: var(--teal);
}
.custom-bg {
    background-color: var(--teal);
}
.custom-bg:hover {
    background-color: var(--dark-teal);
}
/* Carousel overlay styles */
.carousel-overlay {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    color: white;
    padding: 50px 30px 30px;
    text-align: center;
    z-index: 10;
}
.carousel-overlay h3 {
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.5);
}
.carousel-overlay p {
    font-size: 16px;
    opacity: 0.9;
    max-width: 600px;
    margin: 0 auto;
}
.swiper-slide {
    position: relative;
}
.swiper-button-next, .swiper-button-prev {
    color: white !important;
    background: rgba(0,0,0,0.3);
    padding: 25px;
    border-radius: 50%;
    width: 40px;
    height: 40px;
}
.swiper-button-next:hover, .swiper-button-prev:hover {
    background: rgba(0,0,0,0.6);
}
.swiper-pagination-bullet {
    background: white !important;
    opacity: 0.7;
}
.swiper-pagination-bullet-active {
    background: #ffd700 !important;
    opacity: 1;
}
.btn-outline-dark {
    border-color: var(--teal);
    color: var(--teal);
}
.btn-outline-dark:hover {
    background-color: var(--teal);
    color: white;
}
.badge {
    background: #f8f9fa;
    color: #333;
    padding: 8px 12px;
    border-radius: 0;
    font-weight: 500;
}
.h-font {
    font-family: 'Segoe UI', Arial, sans-serif;
}
footer {
    background: var(--teal);
    color: white;
    padding: 30px 0;
    margin-top: 50px;
    text-align: center;
}
</style>
</head>

<body class="bg-light">

<?php 
require('inc/header.php');
$con = $GLOBALS['con'];
?>

<!-- Hero Slider with Carousel Images -->
<div class="container-fluid px-lg-4 mt-4">      
    <div class="swiper swiper-container">
        <div class="swiper-wrapper">
            <?php 
            // Get carousel images from database
            $carousel_displayed = false;
            
            // Check if carousel table exists
            $table_check = mysqli_query($con, "SHOW TABLES LIKE 'carousel'");
            if(mysqli_num_rows($table_check) > 0) {
                $carousel_q = "SELECT * FROM carousel WHERE status = 1 ORDER BY id DESC";
                $carousel_res = mysqli_query($con, $carousel_q);
                if($carousel_res && mysqli_num_rows($carousel_res) > 0) {
                    while($row = mysqli_fetch_assoc($carousel_res)) {
                        $image_path = "images/carousel/" . $row['image'];
                        if(file_exists($image_path)) {
                            $carousel_displayed = true;
            ?>
            <div class="swiper-slide">
                <img src="<?php echo $image_path; ?>" alt="Hotel Image" class="w-100 d-block" style="height: 500px; object-fit: cover;">
                <?php if(!empty($row['title']) || !empty($row['description'])): ?>
                <div class="carousel-overlay">
                    <?php if(!empty($row['title'])): ?>
                    <h3><?php echo $row['title']; ?></h3>
                    <?php endif; ?>
                    <?php if(!empty($row['description'])): ?>
                    <p><?php echo $row['description']; ?></p>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php
                        }
                    }
                }
            }
            
            // If no images from database, show placeholder
            if(!$carousel_displayed) {
            ?>
            <div class="swiper-slide">
                <img src="images/default-hotel.jpg" alt="Hotel" class="w-100 d-block" style="height: 500px; object-fit: cover;">
                <div class="carousel-overlay">
                    <h3>Welcome to Hyatt Hotel</h3>
                    <p>Experience luxury in the heart of Kathmandu</p>
                </div>
            </div>
            <?php
            }
            ?>
        </div>
        <!-- Add pagination and navigation -->
        <div class="swiper-pagination"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</div>

<!-- Check Availability Form -->
<div class="container availability-form">
    <div class="row">
        <div class="col-lg-12 bg-white shadow p-4 rounded">
            <h5 class="mb-4">Check Room Availability</h5>
            <form id="availability-form">
                <div class="row align-items-end">
                    <div class="col-lg-3 mb-3">
                        <label class="form-label fw-bold">Check-in</label>
                        <input type="date" name="check_in" class="form-control shadow-none" 
                               value="<?php echo date('Y-m-d'); ?>"
                               min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-lg-3 mb-3">
                        <label class="form-label fw-bold">Check-out</label>
                        <input type="date" name="check_out" class="form-control shadow-none" 
                               value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>"
                               min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label fw-bold">Adults</label>
                        <select name="adults" class="form-select shadow-none" required>
                            <option value="1">1 Adult</option>
                            <option value="2" selected>2 Adults</option>
                            <option value="3">3 Adults</option>
                            <option value="4">4 Adults</option>
                        </select>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <label class="form-label fw-bold">Children</label>
                        <select name="children" class="form-select shadow-none">
                            <option value="0">0 Children</option>
                            <option value="1" selected>1 Child</option>
                            <option value="2">2 Children</option>
                            <option value="3">3 Children</option>
                        </select>
                    </div>
                    <div class="col-lg-2 mb-3">
                        <button type="submit" class="btn w-100 text-white shadow-none custom-bg">
                            CHECK AVAILABILITY
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Available Rooms Results -->
<div class="container">
    <div id="available-rooms" class="row mt-4"></div>
</div>

<!-- Featured Rooms -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">FEATURED ROOMS</h2>
<div class="container">
    <div class="row">
        <?php 
        // DIRECT QUERY to get featured rooms
        $query = "SELECT * FROM rooms WHERE status = 1 AND featured = 1 ORDER BY id DESC LIMIT 3";
        $result = mysqli_query($con, $query);
        
        if($result && mysqli_num_rows($result) > 0) {
            // Loop through database rooms
            while($room = mysqli_fetch_assoc($result)) {
                // Get room thumbnail
                $thumb_query = "SELECT image FROM room_images WHERE room_id = '{$room['id']}' AND thumb = 1 LIMIT 1";
                $thumb_result = mysqli_query($con, $thumb_query);
                $image = 'default-room.jpg';
                
                if($thumb_result && mysqli_num_rows($thumb_result) > 0) {
                    $thumb_row = mysqli_fetch_assoc($thumb_result);
                    $image = $thumb_row['image'];
                }
                
                // CORRECT IMAGE PATH - matches your ajax/rooms_crud.php
                $image_path = "/website/images/" . $image;
                
                // Check if file exists
                $full_path = $_SERVER['DOCUMENT_ROOT'] . "/website/images/" . $image;
                $image_exists = file_exists($full_path) && $image != 'default-room.jpg';
                
                // Shorten description
                $desc = substr($room['description'], 0, 80) . '...';
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-0 shadow room-card h-100">
                <?php if($image_exists): ?>
                <img src="<?php echo $image_path; ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?php echo $room['name']; ?>">
                <?php else: ?>
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                    <i class="bi bi-image fs-1"></i>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $room['name']; ?></h5>
                    <h6 class="text-primary mb-3"><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?> <small class="text-muted">/night</small></h6>
                    <p class="card-text text-muted small"><?php echo $desc; ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark">Max <?php echo $room['adult_limit']; ?> Adults</span>
                        <a href="room_details.php?id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-dark">View Details</a>
                    </div>
                </div>
            </div>
        </div>
        <?php 
            }
        } else {
            // If no featured rooms, get any active rooms
            $fallback_query = "SELECT * FROM rooms WHERE status = 1 ORDER BY id DESC LIMIT 3";
            $fallback_result = mysqli_query($con, $fallback_query);
            
            if($fallback_result && mysqli_num_rows($fallback_result) > 0) {
                while($room = mysqli_fetch_assoc($fallback_result)) {
                    // Get room thumbnail
                    $thumb_query = "SELECT image FROM room_images WHERE room_id = '{$room['id']}' AND thumb = 1 LIMIT 1";
                    $thumb_result = mysqli_query($con, $thumb_query);
                    $image = 'default-room.jpg';
                    
                    if($thumb_result && mysqli_num_rows($thumb_result) > 0) {
                        $thumb_row = mysqli_fetch_assoc($thumb_result);
                        $image = $thumb_row['image'];
                    }
                    
                    // CORRECT IMAGE PATH
                    $image_path = "/website/images/" . $image;
                    $full_path = $_SERVER['DOCUMENT_ROOT'] . "/website/images/" . $image;
                    $image_exists = file_exists($full_path) && $image != 'default-room.jpg';
                    
                    // Shorten description
                    $desc = substr($room['description'], 0, 80) . '...';
        ?>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="card border-0 shadow room-card h-100">
                <?php if($image_exists): ?>
                <img src="<?php echo $image_path; ?>" class="card-img-top" style="height: 220px; object-fit: cover;" alt="<?php echo $room['name']; ?>">
                <?php else: ?>
                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                    <i class="bi bi-image fs-1"></i>
                </div>
                <?php endif; ?>
                <div class="card-body">
                    <h5 class="card-title"><?php echo $room['name']; ?></h5>
                    <h6 class="text-primary mb-3"><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?> <small class="text-muted">/night</small></h6>
                    <p class="card-text text-muted small"><?php echo $desc; ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-light text-dark">Max <?php echo $room['adult_limit']; ?> Adults</span>
                        <a href="room_details.php?id=<?php echo $room['id']; ?>" class="btn btn-sm btn-outline-dark">View Details</a>
                    </div>
                </div>
            </div>
        </div>
        <?php 
                }
            } else {
                echo "<div class='col-12 text-center'><p class='text-muted'>No rooms available at the moment. Please check back later.</p></div>";
            }
        }
        ?>
    </div>
    
    <?php 
    // Show "View All Rooms" button if there are rooms
    $count_query = "SELECT COUNT(*) as total FROM rooms WHERE status = 1";
    $count_result = mysqli_query($con, $count_query);
    if($count_result) {
        $count_row = mysqli_fetch_assoc($count_result);
        if($count_row['total'] > 0) {
    ?>
    <div class="text-center mt-4">
        <a href="rooms.php" class="btn btn-outline-dark px-4">View All Rooms</a>
    </div>
    <?php 
        }
        
    }
    ?>
</div>
   
<!-- Why Choose Us -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">WHY CHOOSE US</h2>
<div class="container">
    <div class="row">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <i class="bi bi-shield-check fs-1 text-primary"></i>
                <h5 class="mt-3">Safe & Secure</h5>
                <p class="text-muted">24/7 security and surveillance</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <i class="bi bi-wifi fs-1 text-primary"></i>
                <h5 class="mt-3">Free WiFi</h5>
                <p class="text-muted">High-speed internet throughout</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <i class="bi bi-cup-hot fs-1 text-primary"></i>
                <h5 class="mt-3">Breakfast Included</h5>
                <p class="text-muted">Complimentary breakfast buffet</p>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="text-center">
                <i class="bi bi-car-front fs-1 text-primary"></i>
                <h5 class="mt-3">Free Parking</h5>
                <p class="text-muted">Secure parking for all guests</p>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">WHAT OUR GUESTS SAY</h2>
<div class="container">
    <div class="swiper swiper-testimonials">
        <div class="swiper-wrapper mb-5">
            <div class="swiper-slide bg-white p-4 rounded shadow">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-circle fs-2 me-3"></i>
                    <div>
                        <h6 class="mb-0">Rajesh Sharma</h6>
                        <small class="text-muted">Business Traveler</small>
                    </div>
                </div>
                <p class="mb-3">"Excellent service and comfortable rooms. The staff was very helpful and the location is perfect."</p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
            </div>
            <div class="swiper-slide bg-white p-4 rounded shadow">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-circle fs-2 me-3"></i>
                    <div>
                        <h6 class="mb-0">Emily Watson</h6>
                        <small class="text-muted">Tourist</small>
                    </div>
                </div>
                <p class="mb-3">"Amazing hotel with beautiful views of the mountains. The food was delicious and the rooms were spotless."</p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                </div>
            </div>
            <div class="swiper-slide bg-white p-4 rounded shadow">
                <div class="d-flex align-items-center mb-3">
                    <i class="bi bi-person-circle fs-2 me-3"></i>
                    <div>
                        <h6 class="mb-0">Michael Chen</h6>
                        <small class="text-muted">Family</small>
                    </div>
                </div>
                <p class="mb-3">"Perfect for family vacation. The pool was great and the kids loved it. Will definitely come back."</p>
                <div class="text-warning">
                    <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-half"></i>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</div>

<?php require('inc/footer.php'); ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>
<script>
  // Hero slider
  var heroSwiper = new Swiper(".swiper-container", {
    spaceBetween: 30,
    effect: "fade",
    loop: true,
    autoplay: {
      delay: 3500,
      disableOnInteraction: false,
    },
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    navigation: {
      nextEl: ".swiper-button-next",
      prevEl: ".swiper-button-prev",
    },
  });

  // Testimonials slider
  var testimonialSwiper = new Swiper(".swiper-testimonials", {
    slidesPerView: 1,
    spaceBetween: 30,
    loop: true,
    pagination: {
      el: ".swiper-pagination",
      clickable: true,
    },
    breakpoints: {
      640: { slidesPerView: 1 },
      768: { slidesPerView: 2 },
      1024: { slidesPerView: 3 },
    }
  });

  // Handle availability form submission
  document.getElementById('availability-form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    let check_in = this.elements['check_in'].value;
    let check_out = this.elements['check_out'].value;
    let adults = this.elements['adults'].value;
    let children = this.elements['children'].value;
    
    // Validate dates
    if(!check_in || !check_out) {
        alert('Please select both check-in and check-out dates');
        return;
    }
    
    if(new Date(check_out) <= new Date(check_in)) {
        alert('Check-out date must be after check-in date');
        return;
    }
    
    // Show loading
    document.getElementById('available-rooms').innerHTML = 
        '<div class="col-12 text-center py-5">' +
        '<div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">' +
        '<span class="visually-hidden">Loading...</span>' +
        '</div>' +
        '<p class="mt-3">Checking availability...</p>' +
        '</div>';
    
    let formData = new FormData();
    formData.append('check_in', check_in);
    formData.append('check_out', check_out);
    formData.append('adults', adults);
    formData.append('children', children);
    formData.append('check_availability', '1');
    
    fetch('admin/ajax/check_availability.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Network response was not ok (Status: ' + response.status + ')');
        }
        return response.text();
    })
    .then(data => {
        document.getElementById('available-rooms').innerHTML = data;
    })
    .catch(error => {
        console.error('Error:', error);
        document.getElementById('available-rooms').innerHTML = 
            '<div class="col-12">' +
            '<div class="alert alert-danger">' +
            '<h5><i class="bi bi-exclamation-triangle"></i> Error checking availability</h5>' +
            '<p>' + error.message + '</p>' +
            '<button class="btn btn-outline-danger mt-2" onclick="location.reload()">Refresh Page</button>' +
            '</div>' +
            '</div>';
    });
  });
</script>
</body>
</html>