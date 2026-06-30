<?php
// test-form.php - Simple form to test your availability checker
?>
<!DOCTYPE html>
<html>
<head>
    <title>Test Availability</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">
    <div class="container">
        <h2>Test Room Availability</h2>
        <form method="post" action="ajax/check_availability.php">
            <div class="mb-3">
                <label>Check-in</label>
                <input type="date" name="check_in" class="form-control" value="<?php echo date('Y-m-d'); ?>">
            </div>
            <div class="mb-3">
                <label>Check-out</label>
                <input type="date" name="check_out" class="form-control" value="<?php echo date('Y-m-d', strtotime('+2 days')); ?>">
            </div>
            <div class="mb-3">
                <label>Adults</label>
                <select name="adults" class="form-control">
                    <option value="2">2 Adults</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Children</label>
                <select name="children" class="form-control">
                    <option value="0">0 Children</option>
                </select>
            </div>
            <input type="hidden" name="check_availability" value="1">
            <button type="submit" class="btn btn-primary">Test</button>
        </form>
        
        <hr class="my-4">
        
        <h4>Try these direct links:</h4>
        <ul>
            <li><a href="ajax/check_availability.php" target="_blank">ajax/check_availability.php</a></li>
            <li><a href="check_availability.php" target="_blank">check_availability.php</a></li>
            <li><a href="inc/check_availability.php" target="_blank">inc/check_availability.php</a></li>
        </ul>
    </div>
</body>
</html>