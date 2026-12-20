<?php
require_once(__DIR__ . "/db.php");

function getAllCheckins($q = "", $filter = "all") {
    global $conn;
    $sql = "SELECT * FROM checkins WHERE 1=1";
    if (!empty($q)) {
        $safeQ = mysqli_real_escape_string($conn, $q);
        $sql .= " AND (booking_code LIKE '%$safeQ%' OR player_name LIKE '%$safeQ%' OR phone LIKE '%$safeQ%')";
    }
    if (!empty($filter) && $filter !== "all") {
        if ($filter === "ready") $filter = "confirmed";
        $safeFilter = mysqli_real_escape_string($conn, $filter);
        $sql .= " AND status = '$safeFilter'";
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

function getCheckinById($id) {
    global $conn;
    $sql = "SELECT * FROM checkins WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function insertCheckin($bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status) {
    global $conn;
    $sql = "INSERT INTO checkins (booking_code, player_name, phone, email, turf_name, match_date, time_slot, amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssis", $bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateCheckin($id, $bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status) {
    global $conn;
    $sql = "UPDATE checkins SET booking_code = ?, player_name = ?, phone = ?, email = ?, turf_name = ?, match_date = ?, time_slot = ?, amount = ?, status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssisi", $bookingCode, $playerName, $phone, $email, $turfName, $matchDate, $timeSlot, $amount, $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function confirmCheckin($id) {
    global $conn;
    $sql = "UPDATE checkins SET status = 'completed' WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteCheckin($id) {
    global $conn;
    $sql = "DELETE FROM checkins WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
