<?php
require_once(__DIR__ . "/../models/User.php");

session_start();
$_SESSION['loginErrMsg'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $email = isset($_POST['email']) ? trim($_POST['email']) : "";
    $password = isset($_POST['password']) ? $_POST['password'] : "";
    $role = isset($_POST['role']) ? trim($_POST['role']) : "";

    $allowedRoles = array("player", "manager", "admin");

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['loginErrMsg'] = "Please enter a valid email address.";
        header("Location: LoginIndexController.php");
        exit();
    } else if (empty($password) || strlen($password) < 6) {
        $_SESSION['loginErrMsg'] = "Password must be at least 6 characters.";
        header("Location: LoginIndexController.php");
        exit();
    } else if (!in_array($role, $allowedRoles)) {
        $_SESSION['loginErrMsg'] = "Please select a valid role.";
        header("Location: LoginIndexController.php");
        exit();
    } else {
        $user = credentialsMatch($email, $password, $role);
        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];
            header("Location: DashboardIndexController.php");
            exit();
        } else {
            $_SESSION['loginErrMsg'] = "Email, password, or role does not match.";
            header("Location: LoginIndexController.php");
            exit();
        }
    }
} else {
    $_SESSION['loginErrMsg'] = "Something went wrong.";
    header("Location: LoginIndexController.php");
    exit();
}
?>
