<?php
session_start();
$turfs = isset($_SESSION['turfs']) ? $_SESSION['turfs'] : array();
$msg = isset($_SESSION['adminMsg']) ? $_SESSION['adminMsg'] : "";
$err = isset($_SESSION['adminErr']) ? $_SESSION['adminErr'] : "";
unset($_SESSION['adminMsg'], $_SESSION['adminErr']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Turf &amp; Pricing Management - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/TurfPricingIndexController.php" class="active">Turf &amp; Pricing</a>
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
                <div class="topbar-title">Turf &amp; Pricing Management</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Turf &amp; Hourly Pricing Management</h1>
                </div>

                <?php if ($msg !== "") { ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
                <?php } ?>
                <?php if ($err !== "") { ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
                <?php } ?>

                <section class="card">
                    <h3 class="card-title">Add New Turf Ground</h3>
                    <form action="../controllers/TurfController.php" method="POST" onsubmit="return validateTurf();">
                        <div class="form-group">
                            <label for="turf_name">Turf Name:</label>
                            <input type="text" id="turf_name" name="name" required placeholder="e.g. Dream Arena">
                        </div>
                        <div class="form-group">
                            <label for="turf_location">Location:</label>
                            <input type="text" id="turf_location" name="location" required placeholder="e.g. Dhanmondi, Dhaka">
                        </div>
                        <div class="form-group">
                            <label for="turf_price">Hourly Rate (BDT):</label>
                            <input type="number" id="turf_price" name="price" required min="100" step="50" placeholder="e.g. 1200">
                        </div>
                        <div class="form-group">
                            <label for="turf_status">Initial Status:</label>
                            <select id="turf_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <input type="submit" value="+ Add Turf Ground" class="btn">
                        <input type="reset" value="Reset Fields" class="btn btn-outline">
                    </form>
                </section>

                <section class="card">
                    <h3 class="card-title">All Registered Turfs</h3>
                    <?php if (empty($turfs)) { ?>
                        <p>No turfs found. Add a turf above.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Turf ID</th>
                                    <th>Turf Name</th>
                                    <th>Location</th>
                                    <th>Hourly Rate</th>
                                    <th>Current Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($turfs as $t) { ?>
                                    <tr>
                                        <td><?php echo (int)$t['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($t['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($t['location']); ?></td>
                                        <td>৳<?php echo number_format((float)$t['price'], 2); ?></td>
                                        <td>
                                            <span class="badge <?php echo $t['status'] === 'active' ? 'badge-active' : 'badge-inactive'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($t['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="../controllers/TurfEditIndexController.php?id=<?php echo (int)$t['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="../controllers/TurfController.php?action=toggle&amp;id=<?php echo (int)$t['id']; ?>" class="btn btn-sm <?php echo $t['status'] === 'active' ? 'btn-danger' : ''; ?>">
                                                <?php echo $t['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                                            </a>
                                            <a href="../controllers/TurfController.php?action=delete&amp;id=<?php echo (int)$t['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this turf?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (MVC).</footer>
            </main>
        </div>
    </div>
    <script src="../Admin js validation.js"></script>
</body>
</html>
