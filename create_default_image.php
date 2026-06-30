<?php
// Alternative method to create default image without GD library

$folder = 'admin/images/rooms/';

// Create folder if it doesn't exist
if (!file_exists($folder)) {
    mkdir($folder, 0777, true);
    echo "Folder created: " . $folder . "<br>";
}

// Create a simple HTML page that we'll screenshot or use as is
$html_content = '
<!DOCTYPE html>
<html>
<head>
    <style>
        body { margin: 0; padding: 0; }
        .container {
            width: 500px;
            height: 300px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }
        .message {
            text-align: center;
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .sub-message {
            font-size: 16px;
            margin-top: 10px;
            opacity: 0.9;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="message">
            No Image Available
            <div class="sub-message">HYATT HOTEL</div>
        </div>
    </div>
</body>
</html>
';

// Save as HTML file
$html_file = $folder . 'default-image.html';
file_put_contents($html_file, $html_content);
echo "HTML default image created: " . $html_file . "<br>";

// Create a simple text file with instructions
$readme = $folder . 'README.txt';
$readme_content = "Place your default room image here as 'default-room.jpg'\n";
$readme_content .= "Recommended size: 500x300 pixels\n";
$readme_content .= "You can also rename any existing JPG file to default-room.jpg";
file_put_contents($readme, $readme_content);
echo "README file created: " . $readme . "<br>";

// Create a simple data URI for testing
echo "<h3>Preview of default image (data URI):</h3>";
echo '<img src="data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' width=\'500\' height=\'300\' viewBox=\'0 0 500 300\'%3E%3Crect width=\'500\' height=\'300\' fill=\'%23667eea\'/%3E%3Ctext x=\'50%25\' y=\'45%25\' font-size=\'24\' font-family=\'Arial\' fill=\'white\' text-anchor=\'middle\'%3ENo Image Available%3C/text%3E%3Ctext x=\'50%25\' y=\'55%25\' font-size=\'16\' font-family=\'Arial\' fill=\'white\' text-anchor=\'middle\'%3EHYATT HOTEL%3C/text%3E%3C/svg%3E" style="max-width:500px; border:1px solid #ccc;">';

echo "<br><br>";
echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Download a placeholder image from <a href='https://via.placeholder.com/500x300' target='_blank'>https://via.placeholder.com/500x300</a></li>";
echo "<li>Save it as: <strong>C:/xamppp/htdocs/website/admin/images/rooms/default-room.jpg</strong></li>";
echo "<li>Or copy any JPG image to that location and rename it to default-room.jpg</li>";
echo "</ol>";
?>