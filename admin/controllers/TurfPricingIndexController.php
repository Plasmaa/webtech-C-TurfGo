<?php
require_once(__DIR__ . "/../models/Turf.php");

session_start();
$_SESSION['turfs'] = getAllTurfs();

header("Location: ../views/turf-pricing.php");
exit();
?>
