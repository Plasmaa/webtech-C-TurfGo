<?php
require_once(__DIR__ . "/../models/Booking.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: BookingListIndexController.php");
    exit();
}

$id = (int) $_POST["id"]; // kon booking ta delete hobe
$booking = getById($id);

$success = false;
if ($booking && delete($id)) {
    $success = true;
}
if (!$booking) {
    $_SESSION['errors'] = array("Booking not found. Maybe already deleted.");
} else if ($success) {
    $_SESSION['success'] = "Booking deleted successfully.";
    $_SESSION['errors'] = array();
} else {
    $_SESSION['errors'] = array("Delete failed. Please try again.");
}
header("Location: BookingListIndexController.php");
exit();
?>
