<?php
require_once(__DIR__ . "/../models/Checkin.php");

session_start();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$checkin = getCheckinById($id);

if (!$checkin) {
    $_SESSION['mgrErr'] = "Check-in record not found.";
    header("Location: CheckInIndexController.php");
    exit();
}

$_SESSION['edit_checkin'] = $checkin;
header("Location: ../views/checkin-edit.php");
exit();
?>
