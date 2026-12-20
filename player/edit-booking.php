<?php
// booking edit korar page
include "db.php";

// edit link theke id ashe
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // id ta number kore nei
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
}

// old booking data, WHERE id diye ekta row
$sql = "SELECT * FROM bookings WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$booking = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$booking) {
    echo "Booking not found. <a href='view-bookings.php'>Back to booking list</a><br><br>&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA";
    exit();
}

// form e old value bosbe
$turf = $booking["turf"];
$date = $booking["booking_date"];
$start = $booking["start_time"];
$end = $booking["end_time"];
$players = $booking["players"];
$team = $booking["team"];
$payment = $booking["payment"];

$errors = array();
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $turf = $_POST["turf"];
    $date = $_POST["date"];
    $start = $_POST["start_time"];
    $end = $_POST["end_time"];
    $players = $_POST["players"];
    $team = trim($_POST["team"]);
    $payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

    // validation check ekhane
    $turfs = array("Green Field", "Victory Turf", "Play Arena");
    if (!in_array($turf, $turfs)) {
        $errors[] = "Please select a turf ground.";
    }

    if ($date == "") {
        $errors[] = "Please select a booking date.";
    } else if ($date < date("Y-m-d") && $date != $booking["booking_date"]) {
        // old date thakle problem nai, notun past date hobe na
        $errors[] = "Booking date cannot be in the past.";
    }

    if ($start == "") {
        $errors[] = "Please select a start time.";
    }

    if ($end == "") {
        $errors[] = "Please select an end time.";
    } else if ($start != "") {
        // 1 hour gap ache kina check
        $startParts = explode(":", $start);
        $endParts = explode(":", $end);
        $startMinutes = $startParts[0] * 60 + $startParts[1];
        $endMinutes = $endParts[0] * 60 + $endParts[1];
        if ($endMinutes - $startMinutes < 60) {
            $errors[] = "End time must be at least 1 hour after start time.";
        }
    }

    if (!is_numeric($players) || $players < 10 || $players > 22) {
        $errors[] = "Number of players must be between 10 and 22.";
    }

    if ($team == "") {
        $errors[] = "Team name is required.";
    }

    $payments = array("bKash", "Nagad", "Cash");
    if (!in_array($payment, $payments)) {
        $errors[] = "Please select a payment method.";
    }

    if (count($errors) == 0) {
        $players = (int) $players;
        // update query, WHERE id diye sudhu ei booking tai
        $sql = "UPDATE bookings SET turf = ?, booking_date = ?, start_time = ?, end_time = ?, players = ?, team = ?, payment = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssissi", $turf, $date, $start, $end, $players, $team, $payment, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else {
            $errors[] = "Update failed. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Booking - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Edit Booking</h1>

        <?php if ($success) { ?>
            <div class="alert alert-success">Booking updated successfully.</div>
            <p><a href="view-bookings.php" class="btn">Back to Booking List</a></p>
        <?php } else { ?>
            <?php if (count($errors) > 0) { ?>
                <div class="alert alert-error">
                    <b>Please fix these errors:</b>
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <section class="card">
                <form action="edit-booking.php" method="POST">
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
            <p><a href="view-bookings.php">Back to Booking List</a></p>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
