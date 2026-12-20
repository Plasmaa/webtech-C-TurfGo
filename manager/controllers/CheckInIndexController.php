<?php
require_once(__DIR__ . "/../models/Checkin.php");

session_start();
$q = isset($_GET['q']) ? trim($_GET['q']) : "";
$filter = isset($_GET['filter']) ? trim($_GET['filter']) : "all";

$_SESSION['mgr_checkins'] = getAllCheckins($q, $filter);
$_SESSION['mgr_checkin_q'] = $q;
$_SESSION['mgr_checkin_filter'] = $filter;

header("Location: ../views/check-in.php");
exit();
?>
