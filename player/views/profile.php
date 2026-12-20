<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Player Profile - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/BookTurfIndexController.php">Book Turf</a>
                <a href="../controllers/MyBookingsIndexController.php">My Bookings</a>
                <a href="../controllers/RegistrationIndexController.php">Registration</a>
                <a href="../controllers/BookingIndexController.php">Slot Booking</a>
                <a href="../controllers/PlayerListIndexController.php">View Players</a>
                <a href="../controllers/BookingListIndexController.php">View Bookings</a>
                <a href="../controllers/FindOpponentIndexController.php">Find Opponent</a>
                <a href="../controllers/ReviewIndexController.php">Review & Feedback</a>
                <a href="../controllers/ProfileIndexController.php" class="active">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Player Profile</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Player Profile &amp; Account Settings</h1>
                </div>
                <section class="card">
                    <h3 class="card-title">Personal Profile Information</h3>
                    <form action="../controllers/ProfileIndexController.php" method="POST">
                        <div class="form-group">
                            <label for="ply_name">Full Name</label>
                            <input type="text" id="ply_name" name="name" value="JISAN AL BANNA" required>
                        </div>
                        <div class="form-group">
                            <label for="ply_email">Email Address <em>(Registered login email)</em></label>
                            <input type="email" id="ply_email" name="email" value="jisan@example.com" readonly>
                        </div>
                        <div class="form-group">
                            <label for="ply_phone">Phone Number</label>
                            <input type="tel" id="ply_phone" name="phone" value="01722222222" required>
                        </div>
                        <div class="form-group">
                            <label for="ply_address">Residential Address</label>
                            <input type="text" id="ply_address" name="address" value="Mirpur, Dhaka">
                        </div>
                        <input type="submit" value="Save Profile Updates" class="btn">
                        <input type="reset" value="Undo Changes" class="btn btn-outline">
                    </form>
                </section>
                <section class="card">
                    <h3 class="card-title">Update Password</h3>
                    <form action="../controllers/ProfileIndexController.php" method="POST">
                        <div class="form-group">
                            <label for="curr_pass">Current Password</label>
                            <input type="password" id="curr_pass" name="current_password" required
                                placeholder="Enter current password">
                        </div>
                        <div class="form-group">
                            <label for="new_pass">New Password</label>
                            <input type="password" id="new_pass" name="new_password" required minlength="6"
                                placeholder="Minimum 6 characters">
                        </div>
                        <div class="form-group">
                            <label for="conf_pass">Confirm New Password</label>
                            <input type="password" id="conf_pass" name="confirm_password" required minlength="6"
                                placeholder="Re-type new password">
                        </div>
                        <input type="submit" value="Change Password" class="btn">
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>
</body>

</html>