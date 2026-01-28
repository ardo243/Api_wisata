<?php
$mysqli = new mysqli("localhost", "root", "", "wisata");
if ($mysqli->connect_errno) {
    die("Failed to connect to MySQL: " . $mysqli->connect_error);
}

// Check if column exists
$result = $mysqli->query("SHOW COLUMNS FROM transaksi LIKE 'status'");
if ($result->num_rows == 0) {
    // Add column if it doesn't exist. Default 2 (Lunas) for existing records for now, or 0? 
    // Plan said 0: Belum Bayar, 1: Belum Lunas, 2: Lunas.
    // Let's default to 0 for safety, or 2 if we assume past transactions are done. 
    // Given the request "bisakah anda membuat agar ketika belum bayar maka akan beum bayar", 
    // maybe existing ones should be considered 'Lunas' (2) to avoid confusion?
    // Let's set default to 0 for new ones, but update existing to 2.
    
    $sql = "ALTER TABLE transaksi ADD COLUMN status INT(11) DEFAULT 0";
    if ($mysqli->query($sql) === TRUE) {
        echo "Column 'status' added successfully.\n";
        
        // Update existing records to Lunas (2) so we don't break current view of history
        $mysqli->query("UPDATE transaksi SET status = 2"); 
        echo "Existing records updated to status 2 (Lunas).\n";
        
    } else {
        echo "Error adding column: " . $mysqli->error;
    }
} else {
    echo "Column 'status' already exists.\n";
}

$mysqli->close();
?>
