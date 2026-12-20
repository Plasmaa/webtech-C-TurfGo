<?php
require_once(__DIR__ . "/../models/Feedback.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $userName = isset($_POST['user_name']) ? trim($_POST['user_name']) : "";
    $rating = isset($_POST['rating']) ? trim($_POST['rating']) : "";
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : "";

    $allowedRatings = array("excellent", "good", "needs_improvement");

    if ($id <= 0 || empty($userName)) {
        $_SESSION['dashErr'] = "User name is required.";
    } else if (!in_array($rating, $allowedRatings)) {
        $_SESSION['dashErr'] = "Invalid rating value.";
    } else if ($rating === "needs_improvement" && strlen($comment) < 10) {
        $_SESSION['dashErr'] = "Comment must be at least 10 characters when Needs Improvement is selected.";
    } else if (strlen($comment) > 300) {
        $_SESSION['dashErr'] = "Comment cannot exceed 300 characters.";
    } else {
        if (updateFeedback($id, $userName, $rating, $comment)) {
            $_SESSION['dashMsg'] = "Feedback updated successfully!";
        } else {
            $_SESSION['dashErr'] = "Failed to update feedback.";
        }
    }
}

header("Location: DashboardIndexController.php");
exit();
?>
