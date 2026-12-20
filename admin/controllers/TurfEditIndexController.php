<?php
require_once(__DIR__ . "/../models/Turf.php");

session_start();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$turf = getTurfById($id);

if (!$turf) {
    $_SESSION['adminErr'] = "Turf not found.";
    header("Location: TurfPricingIndexController.php");
    exit();
}

$_SESSION['edit_turf'] = $turf;
header("Location: ../views/turf-edit.php");
exit();
?>
