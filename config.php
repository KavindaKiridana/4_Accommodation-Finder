<?php

$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;
$dbname = "accommodation finder";
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // Uncomment for testing
?>