<?php
require_once(__DIR__ . "/../models/Pool.php");

session_start();
$_SESSION['pools'] = getAllPools();

header("Location: ../views/swimming-pool.php");
exit();
?>
