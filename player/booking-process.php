<?php
include "db.php"; // db connection

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: booking-form.html");
    exit();
}

// booking form er data $_POST e ashe
$turf = $_POST["turf"];
$date = $_POST["date"];
$start = $_POST["start_time"];
$end = $_POST["end_time"];
$players = $_POST["players"];
$team = trim($_POST["team"]);
$payment = isset($_POST["payment"]) ? $_POST["payment"] : "";

$errors = array();

// ekhane validation check kora hoise
// 3ta turf er ekta hote hobe
$turfs = array("Green Field", "Victory Turf", "Play Arena");
if (!in_array($turf, $turfs)) {
    $errors[] = "Please select a turf ground.";
}

if ($date == "") {
    $errors[] = "Please select a booking date.";
} else if ($date < date("Y-m-d")) { // past date e booking hobe na
    $errors[] = "Booking date cannot be in the past.";
}

if ($start == "") {
    $errors[] = "Please select a start time.";
}

if ($end == "") {
    $errors[] = "Please select an end time.";
} else if ($start != "") {
    // time ta minute banaiya hisab kori
    $sParts = explode(":", $start);
    $eParts = explode(":", $end);
    $startMin = $sParts[0] * 60 + $sParts[1];
    $endMin = $eParts[0] * 60 + $eParts[1];
    if ($endMin - $startMin < 60) { // end time start er 1 hour pore
        $errors[] = "End time must be at least 1 hour after start time.";
    }
}

// player 10 theke 22 jon
if (!is_numeric($players) || $players < 10 || $players > 22) {
    $errors[] = "Number of players must be between 10 and 22.";
}

if ($team == "") {
    $errors[] = "Team name is required.";
}

$payments = array("bKash", "Nagad", "Cash");
if (!in_array($payment, $payments)) { // payment method select korte hobe
    $errors[] = "Please select a payment method.";
}

$success = false;
if (count($errors) == 0) {
    $players = (int) $players;
    // bookings table e notun row jabe
    $sql = "INSERT INTO bookings (turf, booking_date, start_time, end_time, players, team, payment) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    // ? er jaygay value gula bosai
    mysqli_stmt_bind_param($stmt, "ssssiss", $turf, $date, $start, $end, $players, $team, $payment);

    if (mysqli_stmt_execute($stmt)) { // save hoye jabe ekhane
        $success = true;
    } else {
        $errors[] = "Booking failed. Please try again.";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Turf Slot Booking - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <?php if ($success) { ?>
            <div class="alert alert-success">
                Booking submitted successfully! <?php echo htmlspecialchars($team); ?> booked
                <?php echo htmlspecialchars($turf); ?> on <?php echo htmlspecialchars($date); ?>.
            </div>
            <p>
                <a href="view-bookings.php" class="btn">View My Bookings</a>
                <a href="my-bookings.html" class="btn btn-outline">Sample Bookings Page</a>
            </p>
        <?php } else { ?>
            <div class="alert alert-error">
                <b>Please fix these errors:</b>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            </div>
            <p><a href="booking-form.html" class="btn">Back to Booking Form</a></p>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
