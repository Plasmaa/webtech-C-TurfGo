<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings - TurfGo Player</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-player">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/BookTurfIndexController.php">Book Turf</a>
                <a href="../controllers/MyBookingsIndexController.php" class="active">My Bookings</a>
                <a href="../controllers/RegistrationIndexController.php">Registration</a>
                <a href="../controllers/BookingIndexController.php">Slot Booking</a>
                <a href="../controllers/PlayerListIndexController.php">View Players</a>
                <a href="../controllers/BookingListIndexController.php">View Bookings</a>
                <a href="../controllers/FindOpponentIndexController.php">Find Opponent</a>
                <a href="../controllers/ReviewIndexController.php">Review & Feedback</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">My Bookings</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>
            <main class="content">
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

                <div class="page-header">
                    <h1>My Match Bookings &amp; History</h1>
                </div>
                <section class="card">
                    <p><strong>Bookings saved in the database:</strong>
                    <!-- asol booking gula database theke ashe -->
                    <a href="../controllers/BookingListIndexController.php" class="btn">View Bookings from Database</a></p>
                    <p>The table below is sample data. New bookings from the Slot Booking form are saved in MySQL and shown on the database page, where they can be edited or deleted.</p>
                </section>
                <div class="tab-bar">
                    <a href="../controllers/MyBookingsIndexController.php?status=all" class="active">All Matches (4)</a>
                    <a href="../controllers/MyBookingsIndexController.php?status=upcoming">Upcoming Confirmed (2)</a>
                    <a href="../controllers/MyBookingsIndexController.php?status=completed">Completed (1)</a>
                    <a href="../controllers/MyBookingsIndexController.php?status=cancelled">Cancelled (1)</a>
                </div>
                <section class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Turf Ground</th>
                                <th>Match Date</th>
                                <th>Time Slot</th>
                                <th>Total Cost</th>
                                <th>Booking Status</th>
                                <th>Payment Status</th>
                                <th>Player Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>BKG98214</strong></td>
                                <td>Green Field (Mirpur)</td>
                                <td>26 Oct 2026</td>
                                <td>6:00 PM - 7:00 PM</td>
                                <td>৳1,200.00</td>
                                <td><span class="badge badge-confirmed">Confirmed</span></td>
                                <td><span class="badge badge-unpaid">Unpaid (Pay at Desk)</span></td>
                                <td>
                                    <form action="../controllers/MyBookingsIndexController.php" method="POST">
                                        <input type="hidden" name="cancel_id" value="98214">
                                        <input type="submit" value="Cancel Booking" class="btn btn-danger btn-sm">
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>BKG81923</strong></td>
                                <td>Play Arena (Uttara)</td>
                                <td>30 Oct 2026</td>
                                <td>7:00 PM - 8:00 PM</td>
                                <td>৳1,500.00</td>
                                <td><span class="badge badge-confirmed">Confirmed</span></td>
                                <td><span class="badge badge-unpaid">Unpaid (Pay at Desk)</span></td>
                                <td>
                                    <form action="../controllers/MyBookingsIndexController.php" method="POST">
                                        <input type="hidden" name="cancel_id" value="81923">
                                        <input type="submit" value="Cancel Booking" class="btn btn-danger btn-sm">
                                    </form>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>BKG71024</strong></td>
                                <td>Victory Turf (Banani)</td>
                                <td>19 Oct 2026</td>
                                <td>8:00 PM - 9:00 PM</td>
                                <td>৳1,000.00</td>
                                <td><span class="badge badge-completed">Completed</span></td>
                                <td><span class="badge badge-paid">Paid (Cash)</span></td>
                                <td>
                                    <em>Match Finished</em>
                                </td>
                            </tr>
                            <tr>
                                <td><strong>BKG62910</strong></td>
                                <td>Green Field (Mirpur)</td>
                                <td>12 Oct 2026</td>
                                <td>5:00 PM - 6:00 PM</td>
                                <td>৳1,200.00</td>
                                <td><span class="badge badge-cancelled">Cancelled</span></td>
                                <td><span class="badge badge-cancelled">Cancelled</span></td>
                                <td>
                                    <em>Cancelled by Player</em>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </section>
                <section class="card">
                    <p>Want to book another match? <a href="../controllers/BookTurfIndexController.php">Browse available grounds &raquo;</a></p>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>
</body>
</html>
