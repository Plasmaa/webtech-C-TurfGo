<?php
require_once(__DIR__ . "/../models/Player.php");

session_start();

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
$player = getById($id); // kon ta delete hobe age dekhai

if (!$player) {
    $_SESSION['errors'] = array("Player not found. Maybe already deleted.");
    header("Location: PlayerListIndexController.php");
    exit();
}

$_SESSION['player'] = $player;

header("Location: ../views/delete-player.php");
exit();
?>
