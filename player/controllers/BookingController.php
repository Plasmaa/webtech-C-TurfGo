<?php
// controller: booking er validation ekhane, save model e
require_once(__DIR__ . "/../models/Booking.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: BookingIndexController.php");
    exit();
}

// booking form er data $_POST e ashe
$turf = $_POST["turf"];
$date = $_POST["date"];
$start = $_POST["start_time"];
$end = $_POST["end_time"];
$players = $_POST["players"];
$team = trim($_POST["team"]);
$payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

$errors = array();

// ekhane validation check kora hoise
// 3ta turf er ekta hote hobe
$turfs = array("Green Field", "Victory Turf", "Play Arena");
if (!in_array($turf, $turfs)) {
    $errors[] = "Please select a turf ground.";
}

if ($date == "") {
    $errors[] = "Please select a booking date.";
} else if ($date < date("Y-m-d")) { // past date e booking hobe na
    $errors[] = "Booking date cannot be in the past.";
}

if ($start == "") {
    $errors[] = "Please select a start time.";
}

if ($end == "") {
    $errors[] = "Please select an end time.";
} else if ($start != "") {
    // time ta minute banaiya hisab kori
    $sParts = explode(":", $start);
    $eParts = explode(":", $end);
    $startMin = $sParts[0] * 60 + $sParts[1];
    $endMin = $eParts[0] * 60 + $eParts[1];
    if ($endMin - $startMin < 60) { // end time start er 1 hour pore
        $errors[] = "End time must be at least 1 hour after start time.";
    }
}

// player 10 theke 22 jon
if (!is_numeric($players) || $players < 10 || $players > 22) {
    $errors[] = "Number of players must be between 10 and 22.";
}

if ($team == "") {
    $errors[] = "Team name is required.";
}

$payments = array("bKash", "Nagad", "Cash");
if (!in_array($payment, $payments)) { // payment method select korte hobe
    $errors[] = "Please select a payment method.";
}

$success = false;
if (count($errors) == 0) {
    $players = (int) $players;
    if (save($turf, $date, $start, $end, $players, $team, $payment)) {
        $success = true;
    } else {
        $errors[] = "Booking failed. Please try again.";
    }
}
if ($success) {
    $_SESSION['success'] = "Booking submitted successfully! " . $team . " booked " . $turf . " on " . $date . ".";
    $_SESSION['errors'] = array();
    header("Location: BookingListIndexController.php");
} else {
    $_SESSION['errors'] = $errors;
    header("Location: BookingIndexController.php");
}
exit();
?>
