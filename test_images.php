<?php
require('admin/inc/db_config.php');
require('inc/frontend.php');

echo "<h2>Image Path Test</h2>";

// Test database connection
$q = "SELECT * FROM rooms LIMIT 1";
$res = mysqli_query($GLOBALS['con'], $q);

if(mysqli_num_rows($res) > 0) {
    $room = mysqli_fetch_assoc($res);
    $thumb = getRoomThumb($room['id']);
    
    echo "<h3>Room: " . $room['name'] . "</h3>";
    echo "<p>Thumbnail from database: " . $thumb . "</p>";
    
    // Test different paths
    $paths = [
        '/website/admin/images/rooms/' . $thumb,
        'admin/images/rooms/' . $thumb,
        '../admin/images/rooms/' . $thumb,
        '/admin/images/rooms/' . $thumb
    ];
    
    foreach($paths as $path) {
        echo "<p>Testing path: " . $path . "</p>";
        echo "<img src='" . $path . "' style='max-width:200px; border:1px solid red;' onerror='this.style.borderColor=\"red\"; console.log(\"Failed: " . $path . "\")' onload='this.style.borderColor=\"green\"'><br><br>";
    }
} else {
    echo "<p>No rooms found</p>";
}

// Check if images folder exists
$folder = 'admin/images/rooms/';
echo "<h3>Folder Check:</h3>";
echo "<p>Images folder exists: " . (is_dir($folder) ? 'YES' : 'NO') . "</p>";

if(is_dir($folder)) {
    $files = scandir($folder);
    echo "<p>Files in folder:</p><ul>";
    foreach($files as $file) {
        if($file != '.' && $file != '..') {
            echo "<li>" . $file . "</li>";
        }
    }
    echo "</ul>";
}
?>