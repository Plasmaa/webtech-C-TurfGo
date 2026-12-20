<?php
session_start();
$activeTurfs = isset($_SESSION['admin_active_turfs']) ? (int)$_SESSION['admin_active_turfs'] : 3;
$totalPools = isset($_SESSION['admin_total_pools']) ? (int)$_SESSION['admin_total_pools'] : 4;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php" class="active">Dashboard</a>
                <a href="../controllers/TurfPricingIndexController.php">Turf &amp; Pricing</a>
                <a href="../controllers/PoolIndexController.php">Swimming Pool</a>
                <a href="../controllers/StaffUsersIndexController.php">Staff &amp; Users</a>
                <a href="../controllers/BookingsIndexController.php">Bookings</a>
                <a href="../controllers/PaymentsIndexController.php">Payments</a>
                <a href="../controllers/ReportsIndexController.php">Reports</a>
                <a href="../controllers/SettingsIndexController.php">Settings</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Admin Dashboard</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Admin Overview &amp; Key Metrics</h1>
                </div>

                <section>
                    <h3 class="card-title">System Performance Summary</h3>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="label">Total Bookings</div>
                            <div class="value">42</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Swimming Pools</div>
                            <div class="value"><?php echo $totalPools; ?></div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Total Revenue</div>
                            <div class="value">৳52,400</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Active Turfs</div>
                            <div class="value"><?php echo $activeTurfs; ?></div>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h3 class="card-title">Recent Bookings</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Turf Name</th>
                                <th>Booking Date</th>
                                <th>Time Slot</th>
                                <th>Customer</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>BKG98214</strong></td>
                                <td>Green Field</td>
                                <td>26 Oct 2026</td>
                                <td>6:00 PM - 7:00 PM</td>
                                <td>Rifat Hasan</td>
                                <td><span class="badge badge-confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td><strong>BKG87231</strong></td>
                                <td>Victory Turf</td>
                                <td>26 Oct 2026</td>
                                <td>7:00 PM - 8:00 PM</td>
                                <td>Tanvir Ahmed</td>
                                <td><span class="badge badge-completed">Completed</span></td>
                            </tr>
                            <tr>
                                <td><strong>BKG65190</strong></td>
                                <td>Play Arena</td>
                                <td>27 Oct 2026</td>
                                <td>8:00 PM - 9:00 PM</td>
                                <td>Saif Karim</td>
                                <td><span class="badge badge-pending">Pending</span></td>
                            </tr>
                            <tr>
                                <td><strong>BKG54109</strong></td>
                                <td>Green Field</td>
                                <td>27 Oct 2026</td>
                                <td>5:00 PM - 6:00 PM</td>
                                <td>Arif Rahman</td>
                                <td><span class="badge badge-confirmed">Confirmed</span></td>
                            </tr>
                            <tr>
                                <td><strong>BKG43012</strong></td>
                                <td>Play Arena</td>
                                <td>25 Oct 2026</td>
                                <td>9:00 PM - 10:00 PM</td>
                                <td>Mahmudul Hasan</td>
                                <td><span class="badge badge-cancelled">Cancelled</span></td>
                            </tr>
                        </tbody>
                    </table>
                    <p><a href="../controllers/BookingsIndexController.php">View all bookings &raquo;</a></p>
                </section>

                <section class="card">
                    <h3 class="card-title">Quick Admin Actions</h3>
                    <ul>
                        <li><a href="../controllers/TurfPricingIndexController.php">+ Add or Manage Turf Grounds</a></li>
                        <li><a href="../controllers/PoolIndexController.php">+ Add or Manage Swimming Pools</a></li>
                        <li><a href="../controllers/StaffUsersIndexController.php">+ Create Turf Manager or Staff Account</a></li>
                        <li><a href="../controllers/PaymentsIndexController.php">View Revenue &amp; Payment Status</a></li>
                        <li><a href="../controllers/ReportsIndexController.php">Generate Monthly Summary Report</a></li>
                    </ul>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (MVC).</footer>
            </main>
        </div>
    </div>
</body>
</html>
