<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
$servername = "localhost";
$username = "u670636633_saniauser"; // XAMPP default username
$password = "Saniahenna@3"; // XAMPP default password (usually blank)
$dbname = "u670636633_saniahenna";

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to utf8
mysqli_set_charset($conn, "utf8");
?>