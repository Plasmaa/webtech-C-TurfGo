<?php
include_once "../model/bookingModel.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

$booking = getBookingById($id); // kon ta delete hobe age dekhai

$notFound = !$booking;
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

        <?php if ($notFound) { ?>
            <div class="alert alert-error">Booking not found. Maybe already deleted.</div>
            <p><a href="view-bookings.php" class="btn">Back to Booking List</a></p>
        <?php } else { ?>
            <section class="card">
                <p>Are you sure you want to delete this booking?</p>
                <p>
                    <b><?php echo htmlspecialchars($booking["team"]); ?></b><br>
                    <?php echo htmlspecialchars($booking["turf"]); ?>,
                    <?php echo $booking["booking_date"]; ?>
                    (<?php echo $booking["start_time"]; ?> - <?php echo $booking["end_time"]; ?>)
                </p>
                <form action="../controller/deleteBookingController.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <a href="view-bookings.php" class="btn btn-outline">Cancel</a>
                </form>
            </section>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
