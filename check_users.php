<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'wisata';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Connected successfully to database '$db'\n";

$sql = "SELECT id_user, email, password FROM akun LIMIT 5";
$result = $conn->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $email = $row["email"];
            $pwd = $row["password"];
            $isHash = (password_get_info($pwd)['algo'] != 0);
            
            echo "ID: " . $row['id_user'] . "\n";
            echo "Email: " . $email . "\n";
            echo "Password: " . $pwd . "\n"; 
            echo "Valid Hash Algo? " . ($isHash ? "Yes" : "No") . "\n";
            
            // Try verify with itself if not hash
            if (!$isHash) {
                echo "Warning: This appears to be plain text!\n";
            }
             echo "------------------\n";
        }
    } else {
        echo "0 results in table 'akun'\n";
    }
} else {
    echo "Error querying table 'akun': " . $conn->error . "\n";
}

$conn->close();
?>
