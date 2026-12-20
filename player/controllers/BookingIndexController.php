<?php
session_start();

// slot theke ashle turf/time gula session e rekhe dei
if (isset($_GET['turf'])) {
    $_SESSION['slot'] = $_GET;
}

header("Location: ../views/booking-form.php");
exit();
?>
