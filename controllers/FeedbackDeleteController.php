<?php
require_once(__DIR__ . "/../models/Feedback.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (deleteFeedback($id)) {
        $_SESSION['dashMsg'] = "Feedback deleted successfully!";
    } else {
        $_SESSION['dashErr'] = "Failed to delete feedback.";
    }
}

header("Location: DashboardIndexController.php");
exit();
?>
