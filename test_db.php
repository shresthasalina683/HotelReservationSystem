<?php
// test_db.php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Database Connection Test</h2>";

// Include the database config from admin folder
require_once('admin/inc/db_config.php');

if(isset($con) && $con) {
    echo "<p style='color:green'>✓ Database connected successfully!</p>";
    echo "<p>Database name: website</p>";
    
    // Check if rooms table exists
    $result = mysqli_query($con, "SHOW TABLES LIKE 'rooms'");
    if(mysqli_num_rows($result) > 0) {
        echo "<p style='color:green'>✓ Rooms table exists!</p>";
        
        // Show table structure
        echo "<h3>Rooms Table Structure:</h3>";
        $columns = mysqli_query($con, "DESCRIBE rooms");
        echo "<table border='1' cellpadding='5'>";
        echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
        while($col = mysqli_fetch_assoc($columns)) {
            echo "<tr>";
            echo "<td>" . $col['Field'] . "</td>";
            echo "<td>" . $col['Type'] . "</td>";
            echo "<td>" . $col['Null'] . "</td>";
            echo "<td>" . $col['Key'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        // Count total rooms
        $count = mysqli_query($con, "SELECT COUNT(*) as total FROM rooms");
        $row = mysqli_fetch_assoc($count);
        echo "<p>Total rooms in table: <strong>" . $row['total'] . "</strong></p>";
        
        // Count active rooms (status = 1)
        $active = mysqli_query($con, "SELECT COUNT(*) as total FROM rooms WHERE status = 1");
        $row_active = mysqli_fetch_assoc($active);
        echo "<p>Active rooms (status=1): <strong>" . $row_active['total'] . "</strong></p>";
        
        // Show all rooms
        $rooms = mysqli_query($con, "SELECT id, name, price, status, featured FROM rooms");
        
        if(mysqli_num_rows($rooms) > 0) {
            echo "<h3>Rooms in database:</h3>";
            echo "<table border='1' cellpadding='8' cellspacing='0'>";
            echo "<tr><th>ID</th><th>Name</th><th>Price</th><th>Status</th><th>Featured</th></tr>";
            
            while($room = mysqli_fetch_assoc($rooms)) {
                echo "<tr>";
                echo "<td>" . $room['id'] . "</td>";
                echo "<td>" . $room['name'] . "</td>";
                echo "<td>₹" . $room['price'] . "</td>";
                echo "<td>" . ($room['status'] == 1 ? 'Active' : 'Inactive') . "</td>";
                echo "<td>" . (isset($room['featured']) ? ($room['featured'] == 1 ? 'Yes' : 'No') : 'Column not found') . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p style='color:orange'>No rooms found in the rooms table!</p>";
        }
        
        // Check room_images table
        $img_table = mysqli_query($con, "SHOW TABLES LIKE 'room_images'");
        if(mysqli_num_rows($img_table) > 0) {
            echo "<h3>Room Images:</h3>";
            $images = mysqli_query($con, "SELECT * FROM room_images LIMIT 10");
            if(mysqli_num_rows($images) > 0) {
                echo "<table border='1' cellpadding='8'>";
                echo "<tr><th>ID</th><th>Room ID</th><th>Image</th><th>Thumb</th></tr>";
                while($img = mysqli_fetch_assoc($images)) {
                    echo "<tr>";
                    echo "<td>" . $img['id'] . "</td>";
                    echo "<td>" . $img['room_id'] . "</td>";
                    echo "<td>" . $img['image'] . "</td>";
                    echo "<td>" . ($img['thumb'] == 1 ? 'Yes' : 'No') . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No images found in room_images table</p>";
            }
        }
        
    } else {
        echo "<p style='color:red'>✗ Rooms table does not exist!</p>";
        
        // Show all tables
        echo "<h3>Available tables in 'website' database:</h3>";
        $tables = mysqli_query($con, "SHOW TABLES");
        if(mysqli_num_rows($tables) > 0) {
            echo "<ul>";
            while($table = mysqli_fetch_array($tables)) {
                echo "<li>" . $table[0] . "</li>";
            }
            echo "</ul>";
        } else {
            echo "<p>No tables found in database!</p>";
        }
    }
    
} else {
    echo "<p style='color:red'>✗ Database connection failed!</p>";
    echo "<p>Error: " . mysqli_connect_error() . "</p>";
}
?>