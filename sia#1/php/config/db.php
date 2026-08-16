<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$database = "sia_db";

// Create connection
$connection = new mysqli($servername, $username, $password, $database);

// Check connection
if ($connection->connect_error) {
    die("Connection failed: " . $connection->connect_error);
}

// set charset to utf8
$connection->set_charset("utf8");
