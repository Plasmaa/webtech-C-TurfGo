<?php
require_once(__DIR__ . "/../models/Slot.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $turfName = isset($_POST['turf_name']) ? trim($_POST['turf_name']) : "";
    $slotDate = isset($_POST['slot_date']) ? trim($_POST['slot_date']) : "";
    $slotHours = isset($_POST['slot_hours']) ? trim($_POST['slot_hours']) : "";
    $slotWindow = isset($_POST['slot_window']) ? trim($_POST['slot_window']) : "";
    $status = isset($_POST['status']) ? trim($_POST['status']) : "available";
    $remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : "";

    $allowedStatus = array("available", "blocked", "booked");

    if ($id <= 0 || empty($turfName) || empty($slotDate) || empty($slotHours) || empty($slotWindow)) {
        $_SESSION['mgrErr'] = "All slot fields are required.";
    } else if (!in_array($status, $allowedStatus)) {
        $_SESSION['mgrErr'] = "Invalid slot status.";
    } else {
        if (updateSlot($id, $turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks)) {
            $_SESSION['mgrMsg'] = "Slot updated successfully!";
        } else {
            $_SESSION['mgrErr'] = "Failed to update slot.";
        }
    }
}

header("Location: ManageSlotsIndexController.php");
exit();
?>
