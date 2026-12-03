<?php

$host = 'localhost';
$dbname = 'portfolio'; 
$db_user = 'root';     
$db_pass = '';         

// Create the connection
$conn = mysqli_connect('localhost', 'root', '', 'portfolio', 3307);
// Check if the connection was successful
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>