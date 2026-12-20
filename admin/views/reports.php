<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reports &amp; Analytics - TurfGo Admin</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/TurfPricingIndexController.php">Turf &amp; Pricing</a>
                <a href="../controllers/PoolIndexController.php">Swimming Pool</a>
                <a href="../controllers/StaffUsersIndexController.php">Staff &amp; Users</a>
                <a href="../controllers/BookingsIndexController.php">Bookings</a>
                <a href="../controllers/PaymentsIndexController.php">Payments</a>
                <a href="../controllers/ReportsIndexController.php" class="active">Reports</a>
                <a href="../controllers/SettingsIndexController.php">Settings</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Reports &amp; Analytics</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Business Intelligence &amp; Performance Reports</h1>
                </div>

                <form class="filter-bar" action="../controllers/ReportsIndexController.php" method="GET">
                    <label for="start_date">From Date:</label>
                    <input type="date" id="start_date" name="from_date" value="2026-10-01">
                    <label for="end_date">To Date:</label>
                    <input type="date" id="end_date" name="to_date" value="2026-10-31">
                    <input type="submit" value="Generate Report" class="btn">
                </form>

                <section>
                    <h3 class="card-title">Executive KPI Summary</h3>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="label">Total Bookings</div>
                            <div class="value">42</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Total Gross Revenue</div>
                            <div class="value">৳52,400.00</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Cancelled Bookings</div>
                            <div class="value">4</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Registered Players</div>
                            <div class="value">28</div>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <h3 class="card-title">Revenue Breakdown by Turf Ground</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Turf Name</th>
                                <th>Location</th>
                                <th>Hourly Rate</th>
                                <th>Total Bookings</th>
                                <th>Total Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Green Field</strong></td>
                                <td>Mirpur, Dhaka</td>
                                <td>৳1,200.00</td>
                                <td>18</td>
                                <td>৳21,600.00</td>
                            </tr>
                            <tr>
                                <td><strong>Play Arena</strong></td>
                                <td>Uttara, Dhaka</td>
                                <td>৳1,500.00</td>
                                <td>14</td>
                                <td>৳21,000.00</td>
                            </tr>
                            <tr>
                                <td><strong>Victory Turf</strong></td>
                                <td>Banani, Dhaka</td>
                                <td>৳1,000.00</td>
                                <td>10</td>
                                <td>৳10,000.00</td>
                            </tr>
                            <tr>
                                <td><strong>Goal Point</strong></td>
                                <td>Dhanmondi, Dhaka</td>
                                <td>৳800.00</td>
                                <td>0</td>
                                <td>৳0.00</td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3">Totals:</th>
                                <th>42 Bookings</th>
                                <th>৳52,400.00</th>
                            </tr>
                        </tfoot>
                    </table>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (Basic HTML Version).</footer>
            </main>
        </div>
    </div>
    <script src="../Admin js validation.js"></script>
</body>
</html>
