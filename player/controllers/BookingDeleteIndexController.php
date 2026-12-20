<?php
require_once(__DIR__ . "/../models/Booking.php");

session_start();

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$booking = getById($id);

if (!$booking) {
    $_SESSION['errors'] = array("Booking not found. Maybe already deleted.");
    header("Location: BookingListIndexController.php");
    exit();
}

$_SESSION['booking'] = $booking;

header("Location: ../views/delete-booking.php");
exit();
?>
