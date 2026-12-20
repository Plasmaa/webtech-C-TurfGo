<?php
require_once(__DIR__ . "/../models/Slot.php");

session_start();
$turf = isset($_GET['turf']) ? trim($_GET['turf']) : "";
$date = isset($_GET['date']) ? trim($_GET['date']) : "";

$_SESSION['mgr_slots'] = getAllSlots($turf, $date);
$_SESSION['mgr_slot_turf'] = $turf;
$_SESSION['mgr_slot_date'] = $date;

header("Location: ../views/manage-slots.php");
exit();
?>
