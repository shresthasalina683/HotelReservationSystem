<?php
echo "<h2>Connection Test</h2>";
echo "Current directory: " . __DIR__ . "<br>";
echo "Document root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";

$file_to_check = __DIR__ . "/register_process.php";
if(file_exists($file_to_check)) {
    echo "✅ register_process.php EXISTS at: " . $file_to_check . "<br>";
    echo "File size: " . filesize($file_to_check) . " bytes<br>";
    echo "Last modified: " . date("Y-m-d H:i:s", filemtime($file_to_check)) . "<br>";
} else {
    echo "❌ register_process.php NOT FOUND at: " . $file_to_check . "<br>";
}

echo "<h3>Try these links:</h3>";
echo "<ul>";
echo "<li><a href='register_process.php' target='_blank'>Test register_process.php directly</a></li>";
echo "<li><a href='login_process.php' target='_blank'>Test login_process.php directly</a></li>";
echo "</ul>";
?>