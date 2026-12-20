<?php
require_once(__DIR__ . "/db.php");

function getAllTurfs() {
    global $conn;
    $sql = "SELECT * FROM turfs ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $rows = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rows[] = $row;
        }
    }
    return $rows;
}

function getTurfById($id) {
    global $conn;
    $sql = "SELECT * FROM turfs WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $row;
}

function insertTurf($name, $location, $price, $status) {
    global $conn;
    $sql = "INSERT INTO turfs (name, location, price, status) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssis", $name, $location, $price, $status);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateTurf($id, $name, $location, $price, $status) {
    global $conn;
    $sql = "UPDATE turfs SET name = ?, location = ?, price = ?, status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisi", $name, $location, $price, $status, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function toggleTurfStatus($id) {
    global $conn;
    $turf = getTurfById($id);
    if (!$turf) return false;
    $newStatus = ($turf['status'] === "active") ? "inactive" : "active";
    $sql = "UPDATE turfs SET status = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $newStatus, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteTurf($id) {
    global $conn;
    $sql = "DELETE FROM turfs WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
