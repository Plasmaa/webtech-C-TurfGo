<?php
include_once __DIR__ . "/db.php";

function save($turf, $date, $start, $end, $players, $team, $payment) {
    global $conn;
    // bookings table e notun row jabe
    $sql = "INSERT INTO bookings (turf, booking_date, start_time, end_time, players, team, payment) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    // ? er jaygay value gula bosai
    mysqli_stmt_bind_param($stmt, "ssssiss", $turf, $date, $start, $end, $players, $team, $payment);
    $ok = mysqli_stmt_execute($stmt); // save hoye jabe ekhane
    mysqli_stmt_close($stmt);
    return $ok;
}

function getAll() {
    global $conn;
    // bookings table er sob row ani
    $sql = "SELECT * FROM bookings ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getById($id) {
    global $conn;
    // old booking data, WHERE id diye ekta row
    $sql = "SELECT * FROM bookings WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $booking = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $booking;
}

function update($id, $turf, $date, $start, $end, $players, $team, $payment) {
    global $conn;
    // update query, WHERE id diye sudhu ei booking tai
    $sql = "UPDATE bookings SET turf = ?, booking_date = ?, start_time = ?, end_time = ?, players = ?, team = ?, payment = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssissi", $turf, $date, $start, $end, $players, $team, $payment, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function delete($id) {
    global $conn;
    // ekhon delete kori, WHERE id diye ekta booking
    $sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
