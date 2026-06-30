<?php
echo "<h2>File Structure Check</h2>";

$root = __DIR__;
echo "<p>Root directory: <strong>$root</strong></p>";

// Check images folder
$images_folder = $root . '/images/';
echo "<h3>Checking: $images_folder</h3>";
if (file_exists($images_folder)) {
    echo "✅ Images folder exists<br>";
    $contents = scandir($images_folder);
    echo "Contents: " . implode(', ', array_diff($contents, array('.', '..'))) . "<br>";
} else {
    echo "❌ Images folder does not exist<br>";
}

// Check images/team folder
$team_folder = $root . '/images/team/';
echo "<h3>Checking: $team_folder</h3>";
if (file_exists($team_folder)) {
    echo "✅ Team folder exists<br>";
    $contents = scandir($team_folder);
    $images = array_diff($contents, array('.', '..'));
    if (count($images) > 0) {
        echo "Images found: " . implode(', ', $images) . "<br>";
    } else {
        echo "⚠️ Team folder is empty<br>";
    }
} else {
    echo "❌ Team folder does not exist<br>";
    echo "Create it: mkdir('$team_folder');<br>";
}

// Check database
echo "<h3>Database Records</h3>";
require('inc/db_config.php');
$result = mysqli_query($con, "SELECT * FROM team_details");
if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Name</th><th>Picture</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>{$row['sr_no']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['picture']}</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "No records found in team_details table";
}
?>