<?php
session_start();
$totalSlots = isset($_SESSION['mgr_total_slots']) ? (int)$_SESSION['mgr_total_slots'] : 5;
$totalCheckins = isset($_SESSION['mgr_total_checkins']) ? (int)$_SESSION['mgr_total_checkins'] : 5;
$completed = isset($_SESSION['mgr_completed']) ? (int)$_SESSION['mgr_completed'] : 1;
$cancelled = isset($_SESSION['mgr_cancelled']) ? (int)$_SESSION['mgr_cancelled'] : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-manager">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php" class="active">Dashboard</a>
                <a href="../controllers/ManageSlotsIndexController.php">Manage Slots</a>
                <a href="../controllers/BookingsIndexController.php">Bookings</a>
                <a href="../controllers/CheckInIndexController.php">Check-in</a>
                <a href="../controllers/ScheduleIndexController.php">Schedule</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Manager Dashboard</div>
                <div class="topbar-user">
                    <span class="role-badge">Manager</span>
                    <span>Jahid Hasan</span>
                    <div class="avatar">JH</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Manager Daily Dashboard</h1>
                </div>
                <section>
                    <h3 class="card-title">Today's Activity Metrics</h3>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="label">Managed Slots</div>
                            <div class="value"><?php echo $totalSlots; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Total Check-in Records</div>
                            <div class="value"><?php echo $totalCheckins; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Checked-in Completed</div>
                            <div class="value"><?php echo $completed; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Cancelled</div>
                            <div class="value"><?php echo $cancelled; ?></div>
                        </div>
                    </div>
                </section>
                <section class="card">
                    <h3 class="card-title">Manager Duties &amp; Quick Links</h3>
                    <ul>
                        <li><a href="../controllers/CheckInIndexController.php">Verify Player Arrival &amp; Process Check-in (CRUD)</a></li>
                        <li><a href="../controllers/ManageSlotsIndexController.php">View &amp; Manage Hourly Slot Availability (CRUD)</a></li>
                        <li><a href="../controllers/BookingsIndexController.php">Review Pending Match Booking Requests</a></li>
                        <li><a href="../controllers/ScheduleIndexController.php">Inspect Full Day Facility Schedule</a></li>
                    </ul>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Turf Manager Portal (MVC).</footer>
            </main>
        </div>
    </div>
</body>
</html>
