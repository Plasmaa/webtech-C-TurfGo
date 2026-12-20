<?php
require_once(__DIR__ . "/../models/Checkin.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $bookingCode = isset($_POST['booking_code']) ? strtoupper(trim($_POST['booking_code'])) : "";
    $playerName = isset($_POST['player_name']) ? trim($_POST['player_name']) : "";
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : "";
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $turfName = isset($_POST['turf_name']) ? trim($_POST['turf_name']) : "";
    $matchDate = isset($_POST['match_date']) ? trim($_POST['match_date']) : "";
    $timeSlot = isset($_POST['time_slot']) ? trim($_POST['time_slot']) : "";
    $amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : "confirmed";

    if ($id <= 0 || strlen($bookingCode) < 4 || strlen($playerName) < 3) {
        $_SESSION['mgrErr'] = "Valid booking code and player name are required.";
    } else if (!preg_match("/^01[3-9]\d{8}$/", $phone) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['mgrErr'] = "Valid 11-digit phone and email are required.";
    } else if (empty($turfName) || empty($matchDate) || empty($timeSlot) || $amount < 100) {
        $_SESSION['mgrErr'] = "Valid turf, date, slot, and amount are required.";
    } else {
        if (updateCheckin($id, $bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status)) {
            $_SESSION['mgrMsg'] = "Check-in record updated successfully!";
        } else {
            $_SESSION['mgrErr'] = "Failed to update check-in record.";
        }
    }
}

header("Location: CheckInIndexController.php");
exit();
?>
