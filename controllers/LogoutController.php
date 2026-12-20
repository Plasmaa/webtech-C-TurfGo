<?php
session_start();
$lastUser = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";

session_unset();
session_destroy();

session_start();
$_SESSION['last_user_name'] = $lastUser;
$_SESSION['logoutMsg'] = "You have been safely logged out of your TurfGo session.";

header("Location: LogoutIndexController.php");
exit();
?>
