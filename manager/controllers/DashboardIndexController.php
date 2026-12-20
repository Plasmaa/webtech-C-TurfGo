<?php
require_once(__DIR__ . "/../models/Slot.php");
require_once(__DIR__ . "/../models/Checkin.php");

session_start();
$slots = getAllSlots();
$checkins = getAllCheckins();

$completedCount = 0;
$cancelledCount = 0;
foreach ($checkins as $c) {
    if ($c['status'] === "completed") $completedCount++;
    if ($c['status'] === "cancelled") $cancelledCount++;
}

$_SESSION['mgr_total_slots'] = count($slots);
$_SESSION['mgr_total_checkins'] = count($checkins);
$_SESSION['mgr_completed'] = $completedCount;
$_SESSION['mgr_cancelled'] = $cancelledCount;

header("Location: ../views/dashboard.php");
exit();
?>
