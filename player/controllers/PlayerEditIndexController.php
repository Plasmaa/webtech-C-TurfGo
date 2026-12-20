<?php
// sample er UserEditIndexController er moto
require_once(__DIR__ . "/../models/Player.php");

session_start();

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // edit link theke id ashe
$player = getById($id);

if (!$player) {
    $_SESSION['errors'] = array("Player not found.");
    header("Location: PlayerListIndexController.php");
    exit();
}

$_SESSION['player'] = $player;

header("Location: ../views/edit-player.php");
exit();
?>
