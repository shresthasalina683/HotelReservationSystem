<?php
echo "<h2>Testing Links</h2>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Document root: " . $_SERVER['DOCUMENT_ROOT'] . "</p>";
echo "<p>Request URI: " . $_SERVER['REQUEST_URI'] . "</p>";
echo "<h3>Test Links:</h3>";
echo "<ul>";
echo "<li><a href='room_details.php'>room_details.php (relative)</a></li>";
echo "<li><a href='/website/room_details.php'>/website/room_details.php (absolute)</a></li>";
echo "<li><a href='http://localhost/website/room_details.php'>Full URL</a></li>";
echo "</ul>";
?>