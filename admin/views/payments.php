<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payments Overview - TurfGo Admin</title>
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
                <a href="../controllers/PaymentsIndexController.php" class="active">Payments</a>
                <a href="../controllers/ReportsIndexController.php">Reports</a>
                <a href="../controllers/SettingsIndexController.php">Settings</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Payments Overview</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Financial Overview &amp; Payment Records</h1>
                </div>

                <section>
                    <h3 class="card-title">Revenue Collection Summary</h3>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="label">Total Collected (Paid)</div>
                            <div class="value">৳45,600.00</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Pending Collection (Unchecked)</div>
                            <div class="value">৳6,800.00</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Paid Bookings</div>
                            <div class="value">35</div>
                        </div>
                        <div class="stat-card">
                            <div class="label">Unpaid / Pending</div>
                            <div class="value">7</div>
                        </div>
                    </div>
                </section>

                <section class="card">
                    <div class="tab-bar">
                        <a href="../controllers/PaymentsIndexController.php?status=all" class="active">All Records</a>
                        <a href="../controllers/PaymentsIndexController.php?status=paid">Paid / Settled</a>
                        <a href="../controllers/PaymentsIndexController.php?status=unpaid">Unpaid (Awaiting Check-in)</a>
                        <a href="../controllers/PaymentsIndexController.php?status=cancelled">Cancelled / Refunded</a>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>Booking ID</th>
                                <th>Customer / Payer</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Payment Status</th>
                                <th>Paid / Checked-in At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>BKG87231</strong></td>
                                <td>Tanvir Ahmed</td>
                                <td>৳1,000.00</td>
                                <td>Cash</td>
                                <td><span class="badge badge-paid">Paid</span></td>
                                <td>26 Oct 2026, 06:55 PM</td>
                            </tr>
                            <tr>
                                <td><strong>BKG76150</strong></td>
                                <td>Mahmudul Hasan</td>
                                <td>৳1,500.00</td>
                                <td>Mobile Banking (bKash)</td>
                                <td><span class="badge badge-paid">Paid</span></td>
                                <td>26 Oct 2026, 07:50 PM</td>
                            </tr>
                            <tr>
                                <td><strong>BKG98214</strong></td>
                                <td>Rifat Hasan</td>
                                <td>৳1,200.00</td>
                                <td>Cash</td>
                                <td><span class="badge badge-unpaid">Unpaid</span></td>
                                <td><em>Pending Match Arrival</em></td>
                            </tr>
                            <tr>
                                <td><strong>BKG54109</strong></td>
                                <td>Arif Rahman</td>
                                <td>৳1,200.00</td>
                                <td>Cash</td>
                                <td><span class="badge badge-unpaid">Unpaid</span></td>
                                <td><em>Pending Match Arrival</em></td>
                            </tr>
                            <tr>
                                <td><strong>BKG65190</strong></td>
                                <td>Saif Karim</td>
                                <td>৳1,500.00</td>
                                <td>Cash</td>
                                <td><span class="badge badge-unpaid">Unpaid</span></td>
                                <td><em>Pending Approval</em></td>
                            </tr>
                            <tr>
                                <td><strong>BKG43012</strong></td>
                                <td>Mahmudul Hasan</td>
                                <td>৳1,500.00</td>
                                <td>Card</td>
                                <td><span class="badge badge-cancelled">Cancelled</span></td>
                                <td>—</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (Basic HTML Version).</footer>
            </main>
        </div>
    </div>
</body>
</html>
