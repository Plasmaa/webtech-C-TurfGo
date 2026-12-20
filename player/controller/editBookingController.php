<?php
include_once "../model/bookingModel.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../view/view-bookings.php");
    exit();
}

$id = (int) $_POST["id"];
$booking = getBookingById($id); // old date check er jonno lage

$turf = $_POST["turf"];
$date = $_POST["date"];
$start = $_POST["start_time"];
$end = $_POST["end_time"];
$players = $_POST["players"];
$team = trim($_POST["team"]);
$payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

$errors = array();

// validation check ekhane, booking er motoi
$turfs = array("Green Field", "Victory Turf", "Play Arena");
if (!in_array($turf, $turfs)) {
    $errors[] = "Please select a turf ground.";
}

if ($date == "") {
    $errors[] = "Please select a booking date.";
} else if ($date < date("Y-m-d") && (!$booking || $date != $booking["booking_date"])) {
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

$success = false;
if (count($errors) == 0) {
    $players = (int) $players;
    if (updateBooking($id, $turf, $date, $start, $end, $players, $team, $payment)) {
        $success = true;
    } else {
        $errors[] = "Update failed. Please try again.";
    }
}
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
        <h1>Edit Booking</h1>
        <?php if ($success) { ?>
            <div class="alert alert-success">Booking updated successfully.</div>
            <p><a href="../view/view-bookings.php" class="btn">Back to Booking List</a></p>
        <?php } else { ?>
            <div class="alert alert-error">
                <b>Please fix these errors:</b>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            </div>
            <p><a href="../view/edit-booking.php?id=<?php echo $id; ?>" class="btn">Back to Edit Form</a></p>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
