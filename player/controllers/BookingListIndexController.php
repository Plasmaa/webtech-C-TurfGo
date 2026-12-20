<?php
require_once(__DIR__ . "/../models/Booking.php");

session_start();

$_SESSION['bookings'] = getAll();

header("Location: ../views/view-bookings.php");
exit();
?>
