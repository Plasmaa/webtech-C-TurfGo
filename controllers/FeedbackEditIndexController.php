<?php
require_once(__DIR__ . "/../models/Feedback.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$feedback = getFeedbackById($id);

if (!$feedback) {
    $_SESSION['dashErr'] = "Feedback record not found.";
    header("Location: DashboardIndexController.php");
    exit();
}

$_SESSION['edit_feedback'] = $feedback;
header("Location: ../views/feedback-edit.php");
exit();
?>
