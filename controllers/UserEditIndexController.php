<?php
require_once(__DIR__ . "/../models/User.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$user = getUserById($id);

if (!$user) {
    $_SESSION['dashErr'] = "User not found.";
    header("Location: DashboardIndexController.php");
    exit();
}

$_SESSION['edit_user'] = $user;
header("Location: ../views/user-edit.php");
exit();
?>
