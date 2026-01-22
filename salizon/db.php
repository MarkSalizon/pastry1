<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pastry_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
