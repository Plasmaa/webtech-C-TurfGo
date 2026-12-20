<?php
require_once(__DIR__ . "/../models/Slot.php");

session_start();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$slot = getSlotById($id);

if (!$slot) {
    $_SESSION['mgrErr'] = "Slot not found.";
    header("Location: ManageSlotsIndexController.php");
    exit();
}

$_SESSION['edit_slot'] = $slot;
header("Location: ../views/slot-edit.php");
exit();
?>
