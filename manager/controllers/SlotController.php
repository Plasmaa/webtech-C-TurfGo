<?php
require_once(__DIR__ . "/../models/Slot.php");

session_start();
$_SESSION['mgrMsg'] = "";
$_SESSION['mgrErr'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $turfName = isset($_POST['turf_name']) ? trim($_POST['turf_name']) : "";
    $slotDate = isset($_POST['slot_date']) ? trim($_POST['slot_date']) : "";
    $slotHours = isset($_POST['slot_hours']) ? trim($_POST['slot_hours']) : "";
    $slotWindow = isset($_POST['slot_window']) ? trim($_POST['slot_window']) : "";
    $status = isset($_POST['status']) ? trim($_POST['status']) : "available";
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : "";

    $allowedStatus = array("available", "blocked", "booked");

    if (empty($turfName)) {
        $_SESSION['mgrErr'] = "Please select a turf ground.";
    } else if (empty($slotDate)) {
        $_SESSION['mgrErr'] = "Please choose a slot date.";
    } else if (strlen($slotHours) < 5 || strlen($slotWindow) < 5) {
        $_SESSION['mgrErr'] = "Please enter valid slot hours and window.";
    } else if (!in_array($status, $allowedStatus)) {
        $_SESSION['mgrErr'] = "Invalid slot status.";
    } else {
        if (insertSlot($turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks)) {
            $_SESSION['mgrMsg'] = "Slot added successfully!";
        } else {
            $_SESSION['mgrErr'] = "Failed to add slot.";
        }
    }
} else if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === "toggle") {
        if (toggleSlotStatus($id)) {
            $_SESSION['mgrMsg'] = "Slot status updated!";
        } else {
            $_SESSION['mgrErr'] = "Failed to update slot status.";
        }
    } else if ($action === "delete") {
        if (deleteSlot($id)) {
            $_SESSION['mgrMsg'] = "Slot deleted successfully!";
        } else {
            $_SESSION['mgrErr'] = "Failed to delete slot.";
        }
    }
}

header("Location: ManageSlotsIndexController.php");
exit();
?>
