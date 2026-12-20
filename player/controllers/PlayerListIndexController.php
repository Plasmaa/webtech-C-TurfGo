<?php
// sample er DashboardIndexController er moto: model theke data ene session e rakhi
require_once(__DIR__ . "/../models/Player.php");

session_start();

$_SESSION['players'] = getAll();

header("Location: ../views/view-players.php");
exit();
?>
