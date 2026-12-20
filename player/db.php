<?php
// database connection for player part
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "turfgo_db";

// turn off exception mode so we can check errors ourselves
mysqli_report(MYSQLI_REPORT_OFF);

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
