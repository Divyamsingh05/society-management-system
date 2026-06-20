<?php
$host = 'localhost';
$db_name = 'society_db';
$username = 'root';
$password = ''; // Default XAMPP/WAMP password is empty

try {
    $conn = new mysqli($host, $username, $password, $db_name);
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
} catch (Exception $e) {
    die("Error connecting to database: " . $e->getMessage());
}

// Function to sanitize input
function sanitize($data) {
    global $conn;
    return $conn->real_escape_string(trim($data));
}
?>
