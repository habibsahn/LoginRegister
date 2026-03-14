<?php 

$serverName = "db";
$dbUsername ="root";
$dbPassword = "rootpassword";
$dbName = "reglog";

$conn = mysqli_connect($serverName, $dbUsername, $dbPassword, $dbName);

if (!$conn) {
    die("Bağlantı başarısız: " . mysqli_connect_error());
}