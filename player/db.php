<?php
// database connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "turfgo_db";

// error check nije korbo tai exception off
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
