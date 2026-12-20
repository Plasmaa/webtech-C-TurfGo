<?php
require_once(__DIR__ . "/../models/User.php");
require_once(__DIR__ . "/../models/Feedback.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first to view the dashboard.";
    header("Location: LoginIndexController.php");
    exit();
}

$_SESSION['users'] = getAllUsers();
$_SESSION['feedbacks'] = getAllFeedbacks();

header("Location: ../views/dashboard.php");
exit();
?>
