<?php
$mysqli = new mysqli("localhost", "root", "", "wisata");
if ($mysqli->connect_errno) {
    echo "Failed to connect to MySQL: " . $mysqli->connect_error;
    exit();
}

$result = $mysqli->query("SHOW COLUMNS FROM transaksi");
if ($result) {
    while($row = $result->fetch_assoc()) {
        echo $row['Field'] . " - " . $row['Type'] . "\n";
    }
} else {
    echo "Error showing columns: " . $mysqli->error;
}
?>
