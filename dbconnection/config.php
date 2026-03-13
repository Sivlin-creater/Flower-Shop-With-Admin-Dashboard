<?php

$host = "localhost";
$username = "root";
$password = "";
$port = "3304";
$database = "flower_db";

//Create Connection
$conn = new mysqli($host, $username, $password, $database, $port);

//Check Connection
if ($conn->connect_error) {
    $message[] = "Database connection failed: " . $conn->connect_error;
} else {
    $conn->set_charset("utf8mb4");
}

?>