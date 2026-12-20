<?php
require_once(__DIR__ . "/../models/Pool.php");

session_start();
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$pool = getPoolById($id);

if (!$pool) {
    $_SESSION['adminErr'] = "Swimming pool not found.";
    header("Location: PoolIndexController.php");
    exit();
}

$_SESSION['edit_pool'] = $pool;
header("Location: ../views/pool-edit.php");
exit();
?>
