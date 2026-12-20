<?php
session_start();
// data IndexController session e rekhe dise, view sudhu dekhai
if (!isset($_SESSION['bookings'])) {
    header("Location: ../controllers/BookingListIndexController.php");
    exit();
}
$rows = $_SESSION['bookings'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Bookings - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 1000px; margin: 40px auto;">
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

        <h1>All Bookings</h1>
        <p>
            <a href="../controllers/BookingIndexController.php" class="btn">Add New Booking</a>
            <a href="../controllers/DashboardIndexController.php" class="btn btn-outline">Back to Dashboard</a>
        </p>

        <section class="card">
            <?php if (count($rows) == 0) { ?>
                <p>No bookings found. Book a turf first.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Turf</th>
                            <th>Date</th>
                            <th>Start</th>
                            <th>End</th>
                            <th>Players</th>
                            <th>Team</th>
                            <th>Payment</th>
                            <th>Booked At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row) { // row gula table e bosai ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["turf"]); ?></td>
                                <td><?php echo $row["booking_date"]; ?></td>
                                <td><?php echo $row["start_time"]; ?></td>
                                <td><?php echo $row["end_time"]; ?></td>
                                <td><?php echo $row["players"]; ?></td>
                                <td><?php echo htmlspecialchars($row["team"]); ?></td>
                                <td><?php echo htmlspecialchars($row["payment"]); ?></td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td>
                                    <!-- id diye bujhbe kon booking ta -->
                                    <a href="../controllers/BookingEditIndexController.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm">Edit</a>
                                    <a href="../controllers/BookingDeleteIndexController.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </section>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
