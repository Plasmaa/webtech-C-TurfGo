<?php
// confirm page theke Yes chaple ekhane ashe
require_once(__DIR__ . "/../models/Player.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: PlayerListIndexController.php");
    exit();
}

$id = (int) $_POST["id"];
$player = getById($id);

$success = false;
if ($player && delete($id)) { // model diye delete
    $success = true;
}
if (!$player) {
    $_SESSION['errors'] = array("Player not found. Maybe already deleted.");
} else if ($success) {
    $_SESSION['success'] = "Player deleted successfully.";
    $_SESSION['errors'] = array();
} else {
    $_SESSION['errors'] = array("Delete failed. Please try again.");
}
header("Location: PlayerListIndexController.php");
exit();
?>
