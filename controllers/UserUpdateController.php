<?php
require_once(__DIR__ . "/../models/User.php");

session_start();

if (!isset($_SESSION['user_name'])) {
    $_SESSION['loginErrMsg'] = "Please login first.";
    header("Location: LoginIndexController.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : "";
    $address = isset($_POST['address']) ? trim($_POST['address']) : "";
    $sport = isset($_POST['sport']) ? trim($_POST['sport']) : "";
    $role = isset($_POST['role']) ? trim($_POST['role']) : "";
    $teamName = isset($_POST['team_name']) ? trim($_POST['team_name']) : "";
    $promoCode = isset($_POST['promo_code']) ? strtoupper(trim($_POST['promo_code'])) : "";

    $allowedSports = array("football", "cricket", "both");
    $allowedRoles = array("player", "manager", "admin");

    if ($id <= 0 || !preg_match("/^[A-Za-z.\s]{3,}$/", $name)) {
        $_SESSION['dashErr'] = "Full name must be at least 3 letters.";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['dashErr'] = "Please enter a valid email address.";
    } else if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
        $_SESSION['dashErr'] = "Phone must be 11 digits starting with 01.";
    } else if (strlen($address) < 5) {
        $_SESSION['dashErr'] = "Address must be at least 5 characters.";
    } else if (!in_array($sport, $allowedSports) || !in_array($role, $allowedRoles)) {
        $_SESSION['dashErr'] = "Invalid sport or role selected.";
    } else {
        $result = updateUser($id, $name, $email, $phone, $address, $sport, $role, $teamName, $promoCode);
        if ($result === true) {
            $_SESSION['dashMsg'] = "User updated successfully!";
        } else if ($result == 1062) {
            $_SESSION['dashErr'] = "That email belongs to another user.";
        } else {
            $_SESSION['dashErr'] = "Failed to update user.";
        }
    }
}

header("Location: DashboardIndexController.php");
exit();
?>
