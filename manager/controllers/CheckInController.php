<?php
require_once(__DIR__ . "/../models/Checkin.php");

session_start();
$_SESSION['mgrMsg'] = "";
$_SESSION['mgrErr'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $action = isset($_POST['action']) ? $_POST['action'] : "create";

    if ($action === "confirm" && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        if (confirmCheckin($id)) {
            $_SESSION['mgrMsg'] = "Player check-in confirmed!";
        } else {
            $_SESSION['mgrErr'] = "Failed to confirm check-in.";
        }
    } else {
        $bookingCode = isset($_POST['booking_code']) ? strtoupper(trim($_POST['booking_code'])) : "";
        $playerName = isset($_POST['player_name']) ? trim($_POST['player_name']) : "";
        $phone = isset($_POST['phone']) ? trim($_POST['phone']) : "";
        $email = isset($_POST['email']) ? trim($_POST['email']) : "";
        $turfName = isset($_POST['turf_name']) ? trim($_POST['turf_name']) : "";
        $matchDate = isset($_POST['match_date']) ? trim($_POST['match_date']) : "";
        $timeSlot = isset($_POST['time_slot']) ? trim($_POST['time_slot']) : "";
        $amount = isset($_POST['amount']) ? (int)$_POST['amount'] : 0;
        $status = isset($_POST['status']) ? trim($_POST['status']) : "confirmed";

        if (strlen($bookingCode) < 4) {
            $_SESSION['mgrErr'] = "Booking code must be at least 4 characters.";
        } else if (strlen($playerName) < 3) {
            $_SESSION['mgrErr'] = "Player name must be at least 3 characters.";
        } else if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
            $_SESSION['mgrErr'] = "Phone must be 11 digits starting with 01.";
        } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['mgrErr'] = "Enter a valid email address.";
        } else if (empty($turfName) || empty($matchDate) || empty($timeSlot) || $amount < 100) {
            $_SESSION['mgrErr'] = "Please fill in turf, date, time slot, and valid amount.";
        } else {
            if (insertCheckin($bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status)) {
                $_SESSION['mgrMsg'] = "Check-in record added successfully!";
            } else {
                $_SESSION['mgrErr'] = "Failed to add check-in record.";
            }
        }
    }
} else if (isset($_GET['action']) && $_GET['action'] === "delete" && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (deleteCheckin($id)) {
        $_SESSION['mgrMsg'] = "Check-in record deleted!";
    } else {
        $_SESSION['mgrErr'] = "Failed to delete record.";
    }
}

header("Location: CheckInIndexController.php");
exit();
?>
