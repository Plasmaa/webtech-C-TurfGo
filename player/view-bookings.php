<?php
include "db.php";

// bookings table er sob row ani
$sql = "SELECT * FROM bookings ORDER BY id DESC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Bookings - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 1000px; margin: 40px auto;">
        <h1>All Bookings</h1>
        <p>
            <a href="booking-form.html" class="btn">Add New Booking</a>
            <a href="dashboard.html" class="btn btn-outline">Back to Dashboard</a>
        </p>

        <section class="card">
            <?php if (mysqli_num_rows($result) == 0) { ?>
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
                        <?php while ($row = mysqli_fetch_assoc($result)) { // row gula table e bosai ?>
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
                                    <a href="edit-booking.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm">Edit</a>
                                    <a href="delete-booking.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger">Delete</a>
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
<?php mysqli_close($conn); ?>
