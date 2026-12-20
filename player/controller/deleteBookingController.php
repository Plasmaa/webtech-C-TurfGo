<?php
include_once "../model/bookingModel.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../view/view-bookings.php");
    exit();
}

$id = (int) $_POST["id"]; // kon booking ta delete hobe
$booking = getBookingById($id);

$success = false;
if ($booking && deleteBooking($id)) {
    $success = true;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Booking - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Delete Booking</h1>
        <?php if (!$booking) { ?>
            <div class="alert alert-error">Booking not found. Maybe already deleted.</div>
        <?php } else if ($success) { ?>
            <div class="alert alert-success">Booking deleted successfully.</div>
        <?php } else { ?>
            <div class="alert alert-error">Delete failed. Please try again.</div>
        <?php } ?>
        <p><a href="../view/view-bookings.php" class="btn">Back to Booking List</a></p>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
