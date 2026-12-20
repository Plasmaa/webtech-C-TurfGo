<?php
require_once(__DIR__ . "/../models/Booking.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: BookingListIndexController.php");
    exit();
}

$id = (int) $_POST["id"];
$booking = getById($id); // old date check er jonno lage

$turf = $_POST["turf"];
$date = $_POST["date"];
$start = $_POST["start_time"];
$end = $_POST["end_time"];
$players = $_POST["players"];
$team = trim($_POST["team"]);
$payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

$errors = array();

// validation check ekhane, booking er motoi
$turfs = array("Green Field", "Victory Turf", "Play Arena");
if (!in_array($turf, $turfs)) {
    $errors[] = "Please select a turf ground.";
}

if ($date == "") {
    $errors[] = "Please select a booking date.";
} else if ($date < date("Y-m-d") && (!$booking || $date != $booking["booking_date"])) {
    // old date thakle problem nai, notun past date hobe na
    $errors[] = "Booking date cannot be in the past.";
}

if ($start == "") {
    $errors[] = "Please select a start time.";
}

if ($end == "") {
    $errors[] = "Please select an end time.";
} else if ($start != "") {
    // 1 hour gap ache kina check
    $startParts = explode(":", $start);
    $endParts = explode(":", $end);
    $startMinutes = $startParts[0] * 60 + $startParts[1];
    $endMinutes = $endParts[0] * 60 + $endParts[1];
    if ($endMinutes - $startMinutes < 60) {
        $errors[] = "End time must be at least 1 hour after start time.";
    }
}

if (!is_numeric($players) || $players < 10 || $players > 22) {
    $errors[] = "Number of players must be between 10 and 22.";
}

if ($team == "") {
    $errors[] = "Team name is required.";
}

$payments = array("bKash", "Nagad", "Cash");
if (!in_array($payment, $payments)) {
    $errors[] = "Please select a payment method.";
}

$success = false;
if (count($errors) == 0) {
    $players = (int) $players;
    if (update($id, $turf, $date, $start, $end, $players, $team, $payment)) {
        $success = true;
    } else {
        $errors[] = "Update failed. Please try again.";
    }
}
if ($success) {
    $_SESSION['success'] = "Booking updated successfully.";
    $_SESSION['errors'] = array();
    header("Location: BookingListIndexController.php");
} else {
    $_SESSION['errors'] = $errors;
    header("Location: BookingEditIndexController.php?id=" . $id);
}
exit();
?>
