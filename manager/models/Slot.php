<?php
require_once(__DIR__ . "/db.php");

function getAllSlots($turf = "", $date = "") {
    global $conn;
    $sql = "SELECT * FROM slots WHERE 1=1";
    if (!empty($turf) && $turf !== "all") {
        $safeTurf = mysqli_real_escape_string($conn, $turf);
        $sql .= " AND turf_name = '$safeTurf'";
    }
    if (!empty($date)) {
        $safeDate = mysqli_real_escape_string($conn, $date);
        $sql .= " AND slot_date = '$safeDate'";
    }
    $sql .= " ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $rows = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function getSlotById($id) {
    global $conn;
    $sql = "SELECT * FROM slots WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function insertSlot($turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks) {
    global $conn;
    $sql = "INSERT INTO slots (turf_name, slot_date, slot_hours, slot_window, status, remarks) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssss", $turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateSlot($id, $turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks) {
    global $conn;
    $sql = "UPDATE slots SET turf_name = ?, slot_date = ?, slot_hours = ?, slot_window = ?, status = ?, remarks = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssi", $turfName, $slotDate, $slotHours, $slotWindow, $status, $remarks, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function toggleSlotStatus($id) {
    global $conn;
    $slot = getSlotById($id);
    if (!$slot) return false;
    $newStatus = ($slot['status'] === "available") ? "blocked" : "available";
    $remarks = ($newStatus === "blocked") ? "Blocked by Manager" : "";
    $sql = "UPDATE slots SET status = ?, remarks = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $newStatus, $remarks, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteSlot($id) {
    global $conn;
    $sql = "DELETE FROM slots WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
