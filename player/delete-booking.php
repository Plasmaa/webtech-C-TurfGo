<?php
// delete one booking, first ask confirm then delete
include "db.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
}

// load booking info for showing in confirm page
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$success = false;
$notFound = false;

if (!$booking) {
    $notFound = true;
} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // user pressed delete button, now delete from table
    $sql = "DELETE FROM bookings WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = true;
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Booking - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Delete Booking</h1>

        <?php if ($notFound) { ?>
            <div class="alert alert-error">Booking not found. Maybe already deleted.</div>
            <p><a href="view-bookings.php" class="btn">Back to Booking List</a></p>
        <?php } else if ($success) { ?>
            <div class="alert alert-success">Booking deleted successfully.</div>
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
                <form action="delete-booking.php" method="POST">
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
