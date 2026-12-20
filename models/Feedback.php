<?php
require_once(__DIR__ . "/db.php");

function getAllFeedbacks() {
    global $conn;
    $sql = "SELECT id, user_name, rating, comment, created_at FROM feedbacks ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $feedbacks = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $feedbacks[] = $row;
        }
    }
    return $feedbacks;
}

function getFeedbackById($id) {
    global $conn;
    $sql = "SELECT id, user_name, rating, comment, created_at FROM feedbacks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $feedback = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $feedback;
}

function insertFeedback($userName, $rating, $comment) {
    global $conn;
    $sql = "INSERT INTO feedbacks (user_name, rating, comment) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sss", $userName, $rating, $comment);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function updateFeedback($id, $userName, $rating, $comment) {
    global $conn;
    $sql = "UPDATE feedbacks SET user_name = ?, rating = ?, comment = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssi", $userName, $rating, $comment, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function deleteFeedback($id) {
    global $conn;
    $sql = "DELETE FROM feedbacks WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>
