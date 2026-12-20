<?php
require_once(__DIR__ . "/db.php");

function getAllPools() {
    global $conn;
    $sql = "SELECT * FROM swimming_pools ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $rows = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function getPoolById($id) {
    global $conn;
    $sql = "SELECT * FROM swimming_pools WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function insertPool($name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status) {
    global $conn;
    $sql = "INSERT INTO swimming_pools (name, location, pool_type, price, capacity, open_time, close_time, lifeguard, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssiissss", $name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updatePool($id, $name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status) {
    global $conn;
    $sql = "UPDATE swimming_pools SET name = ?, location = ?, pool_type = ?, price = ?, capacity = ?, open_time = ?, close_time = ?, lifeguard = ?, status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssiissssi", $name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function togglePoolStatus($id) {
    global $conn;
    $pool = getPoolById($id);
    if (!$pool) return false;
    $newStatus = ($pool['status'] === "active") ? "inactive" : "active";
    $sql = "UPDATE swimming_pools SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deletePool($id) {
    global $conn;
    $sql = "DELETE FROM swimming_pools WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
