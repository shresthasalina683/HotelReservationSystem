<!DOCTYPE html>
<html>
<head>
    <title>Simple Image Test</title>
</head>
<body>
    <h2>Simple Image Test</h2>
    
    <?php
    $folder = 'C:/xamppp/htdocs/website/admin/images/carousel/';
    $images = glob($folder . "*.{jpg,jpeg,png,gif,webp}", GLOB_BRACE);
    
    echo "<h3>Images found: " . count($images) . "</h3>";
    
    foreach($images as $img) {
        $filename = basename($img);
        $web_path = '/website/admin/images/carousel/' . $filename;
        
        echo "<div style='margin:20px; padding:10px; border:1px solid #ccc;'>";
        echo "<h4>$filename</h4>";
        echo "<p>Web Path: $web_path</p>";
        echo "<img src='$web_path' style='max-width:300px; border:2px solid blue;'>";
        echo "</div>";
    }
    ?>
</body>
</html>