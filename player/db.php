<?php
// database connection, xampp e host localhost
$host = "localhost";
$user = "root";
$pass = ""; // xampp e password nai
$dbname = "turfgo_db"; // amar database er nam

// error check nije korbo tai exception off
mysqli_report(MYSQLI_REPORT_OFF);

// host, user, pass, dbname diye connect kori
$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    // connect na hole ekhanei theme jabe
    die("Database connection failed: " . mysqli_connect_error());
}
?>
