<?php
$host = "localhost";
$user = "root";    
$pass = "";      // empty
$db   = "file_upload_db";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>