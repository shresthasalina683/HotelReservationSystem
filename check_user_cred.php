<?php
require_once('admin/inc/db_config.php');

echo "<h2>User Cred Table Structure</h2>";

$q = "DESCRIBE user_cred";
$res = mysqli_query($GLOBALS['con'], $q);

if($res) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while($row = mysqli_fetch_assoc($res)) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "Error: " . mysqli_error($GLOBALS['con']);
}
?>