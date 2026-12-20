<?php
require_once(__DIR__ . "/../models/User.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if (deleteUser($id)) {
        $_SESSION['dashMsg'] = "User deleted successfully!";
    } else {
        $_SESSION['dashErr'] = "Failed to delete user.";
    }
}

header("Location: DashboardIndexController.php");
exit();
?>
