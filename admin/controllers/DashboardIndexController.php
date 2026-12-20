<?php
require_once(__DIR__ . "/../models/Turf.php");
require_once(__DIR__ . "/../models/Pool.php");

session_start();

$turfs = getAllTurfs();
$pools = getAllPools();

$activeTurfs = 0;
foreach ($turfs as $t) {
    if ($t['status'] === "active") $activeTurfs++;
}

$_SESSION['admin_active_turfs'] = $activeTurfs;
$_SESSION['admin_total_pools'] = count($pools);

header("Location: ../views/dashboard.php");
exit();
?>
