<?php
require_once(__DIR__ . "/../models/User.php");

session_start();
$_SESSION['regErrMsg'] = "";
$_SESSION['regSuccess'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : "";
    $address = isset($_POST['address']) ? trim($_POST['address']) : "";
    $sport = isset($_POST['sport']) ? trim($_POST['sport']) : "";
    $password = isset($_POST['password']) ? $_POST['password'] : "";
    $confirmPassword = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : "";
    $terms = isset($_POST['terms']);

    $teamName = isset($_POST['applied_team_name']) && trim($_POST['applied_team_name']) !== ""
        ? trim($_POST['applied_team_name'])
        : (isset($_SESSION['applied_team_name']) ? $_SESSION['applied_team_name'] : "");
    $teamSize = isset($_SESSION['applied_team_size']) ? $_SESSION['applied_team_size'] : "";
    $promoCode = isset($_POST['applied_promo_code']) && trim($_POST['applied_promo_code']) !== ""
        ? strtoupper(trim($_POST['applied_promo_code']))
        : (isset($_SESSION['applied_promo_code']) ? $_SESSION['applied_promo_code'] : "");

    $allowedSports = array("football", "cricket", "both");

    if (empty($name) || !preg_match("/^[A-Za-z.\s]{3,}$/", $name)) {
        $_SESSION['regErrMsg'] = "Full name must be at least 3 letters.";
    } else if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['regErrMsg'] = "Please enter a valid email address.";
    } else if (empty($phone) || !preg_match("/^01[3-9]\d{8}$/", $phone)) {
        $_SESSION['regErrMsg'] = "Phone must be 11 digits starting with 01.";
    } else if (strlen($address) < 5) {
        $_SESSION['regErrMsg'] = "Address must be at least 5 characters.";
    } else if (!in_array($sport, $allowedSports)) {
        $_SESSION['regErrMsg'] = "Please select your primary sport.";
    } else if (strlen($password) < 6) {
        $_SESSION['regErrMsg'] = "Password must be at least 6 characters.";
    } else if ($password !== $confirmPassword) {
        $_SESSION['regErrMsg'] = "Confirm password does not match.";
    } else if (!$terms) {
        $_SESSION['regErrMsg'] = "You must agree to the terms of service.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $result = insertUser($name, $email, $phone, $address, $sport, "player", $teamName, $teamSize, $promoCode, $hashed);

        if ($result === true) {
            unset($_SESSION['applied_team_name'], $_SESSION['applied_team_size'], $_SESSION['applied_promo_code']);
            $_SESSION['regSuccess'] = "Account created for " . $name . "! You can now login.";
        } else if ($result == 1062) {
            $_SESSION['regErrMsg'] = "This email is already registered.";
        } else {
            $_SESSION['regErrMsg'] = "Registration failed. Please try again.";
        }
    }
} else {
    $_SESSION['regErrMsg'] = "Invalid request method.";
}

header("Location: RegisterIndexController.php");
exit();
?>
