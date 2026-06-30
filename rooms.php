<?php
require('inc/frontend.php');
require('admin/inc/db_config.php');

// Get all rooms for display
$con = $GLOBALS['con'];
$q = "SELECT * FROM rooms WHERE status = 1 ORDER BY featured DESC, id DESC";
$res = mysqli_query($con, $q);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Rooms - HYATT HOTEL</title>
    <link rel="stylesheet" href="css/common.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
    <?php require('inc/header.php'); ?>
    
    <div class="container my-5">
        <h1 class="text-center mb-4">Our Luxury Rooms</h1>
        
        <div class="row" id="rooms-container">
            <?php
            if(mysqli_num_rows($res) > 0) {
                while($room = mysqli_fetch_assoc($res)) {
                    // Get thumbnail from room_images table
                    $thumb = getRoomThumb($room['id']);
                    
                    // CORRECT PATH: From root directory
                    $image_path = '/website/images/' . $thumb;
                    $default_path = '/website/images/';
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card h-100 shadow">
                            <img src="<?php echo $image_path; ?>" 
                                 class="card-img-top" 
                                 style="height: 250px; object-fit: cover;"
                                 alt="<?php echo htmlspecialchars($room['name']); ?>"
                                 onerror="this.onerror=null; this.src='<?php echo $default_path; ?>';">
                            
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($room['name']); ?></h5>
                                <h6 class="text-primary"><?php echo getCurrencySymbol(); ?><?php echo number_format($room['price']); ?>/night</h6>
                                <p class="card-text">
                                    <i class="bi bi-people"></i> <?php echo $room['adult_limit']; ?> Adults, <?php echo $room['child_limit']; ?> Children
                                </p>
                                <p class="card-text"><?php echo htmlspecialchars(substr($room['description'], 0, 100)); ?>...</p>
                                <a href="room_details.php?id=<?php echo $room['id']; ?>" class="btn btn-dark w-100">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12"><div class="alert alert-info">No rooms available</div></div>';
            }
            ?>
        </div>
    </div>
    
    <?php require('inc/footer.php'); ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>