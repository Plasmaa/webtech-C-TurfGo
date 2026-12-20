<?php
session_start();
if (!isset($_SESSION['booking'])) {
    header("Location: ../controllers/BookingListIndexController.php");
    exit();
}
$booking = $_SESSION['booking'];
$id = $booking["id"];
$turf = $booking["turf"];
$date = $booking["booking_date"];
$start = $booking["start_time"];
$end = $booking["end_time"];
$players = $booking["players"];
$team = $booking["team"];
$payment = $booking["payment"];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Booking - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

        <h1>Edit Booking</h1>

            <section class="card">
                <form action="../controllers/BookingUpdateController.php" method="POST">
                    <!-- id ta lukiye pathai -->
                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <div class="form-group">
                        <label>Turf Name</label>
                        <select name="turf">
                            <option value="">-- Select a Turf --</option>
                            <option value="Green Field" <?php if ($turf == "Green Field") echo "selected"; ?>>Green Field - Mirpur, Dhaka</option>
                            <option value="Victory Turf" <?php if ($turf == "Victory Turf") echo "selected"; ?>>Victory Turf - Banani, Dhaka</option>
                            <option value="Play Arena" <?php if ($turf == "Play Arena") echo "selected"; ?>>Play Arena - Uttara, Dhaka</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Booking Date</label>
                        <input type="date" name="date" value="<?php echo htmlspecialchars($date); ?>">
                    </div>

                    <div class="form-group">
                        <label>Start Time</label>
                        <input type="time" name="start_time" value="<?php echo htmlspecialchars($start); ?>">
                    </div>

                    <div class="form-group">
                        <label>End Time</label>
                        <input type="time" name="end_time" value="<?php echo htmlspecialchars($end); ?>">
                    </div>

                    <div class="form-group">
                        <label>Number of Players</label>
                        <input type="number" name="players" min="10" max="22" value="<?php echo htmlspecialchars($players); ?>">
                    </div>

                    <div class="form-group">
                        <label>Team Name</label>
                        <input type="text" name="team" value="<?php echo htmlspecialchars($team); ?>">
                    </div>

                    <div class="form-group">
                        <label>Payment Method</label>
                        <div style="display: flex; gap: 18px; padding: 6px 0;">
                            <label style="font-weight: 400; font-size: 14px;">
                                <input type="radio" name="payment" value="bKash" <?php if ($payment == "bKash") echo "checked"; ?>> bKash
                            </label>
                            <label style="font-weight: 400; font-size: 14px;">
                                <input type="radio" name="payment" value="Nagad" <?php if ($payment == "Nagad") echo "checked"; ?>> Nagad
                            </label>
                            <label style="font-weight: 400; font-size: 14px;">
                                <input type="radio" name="payment" value="Cash" <?php if ($payment == "Cash") echo "checked"; ?>> Cash at Venue
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-block">Update Booking</button>
                </form>
            </section>
            <p><a href="../controllers/BookingListIndexController.php">Back to Booking List</a></p>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
