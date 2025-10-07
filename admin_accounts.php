<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "root"; 
$password = ""; 
$database = "Profiling";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Hash passwords for security
$dev_password = password_hash("DevPass123!", PASSWORD_DEFAULT);
$chairman_password = password_hash("ChairmanPass456!", PASSWORD_DEFAULT);

// Example Resident IDs for the admin accounts (you can adjust this to your needs)
$dev_residentID = "R0001";
$chairman_residentID = "R0002";

// Insert accounts into the administrators table
$sql = "INSERT INTO administrators (residentID, username, password, role) VALUES 
        ('$dev_residentID', 'admin_developer', '$dev_password', 'Developer'),
        ('$chairman_residentID', 'admin_chairman', '$chairman_password', 'Chairman/Council')";

if ($conn->query($sql) === TRUE) {
    echo "Administrator accounts created successfully!";
} else {
    echo "Error creating accounts: " . $conn->error;
}

$conn->close();
?>
