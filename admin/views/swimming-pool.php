<?php
session_start();
$pools = isset($_SESSION['pools']) ? $_SESSION['pools'] : array();
$msg = isset($_SESSION['adminMsg']) ? $_SESSION['adminMsg'] : "";
$err = isset($_SESSION['adminErr']) ? $_SESSION['adminErr'] : "";
unset($_SESSION['adminMsg'], $_SESSION['adminErr']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Swimming Pool Management - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/TurfPricingIndexController.php">Turf &amp; Pricing</a>
                <a href="../controllers/PoolIndexController.php" class="active">Swimming Pool</a>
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
                <div class="topbar-title">Swimming Pool Management</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Swimming Pool &amp; Pricing Management</h1>
                </div>

                <?php if ($msg !== "") { ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
                <?php } ?>
                <?php if ($err !== "") { ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
                <?php } ?>

                <section class="card">
                    <h3 class="card-title">Add New Swimming Pool</h3>
                    <form action="../controllers/PoolController.php" method="POST" onsubmit="return validatePool();">
                        <div class="form-group">
                            <label for="pool_name">Pool Name:</label>
                            <input type="text" id="pool_name" name="name" required placeholder="e.g. Aqua Blue Pool">
                        </div>
                        <div class="form-group">
                            <label for="pool_location">Location:</label>
                            <input type="text" id="pool_location" name="location" required placeholder="e.g. Gulshan, Dhaka">
                        </div>
                        <div class="form-group">
                            <label for="pool_type">Pool Type:</label>
                            <select id="pool_type" name="type" required>
                                <option value="indoor">Indoor Pool</option>
                                <option value="outdoor">Outdoor Pool</option>
                                <option value="olympic">Olympic Size Pool</option>
                                <option value="kids">Kids Pool</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pool_price">Hourly Rate per Person (BDT):</label>
                            <input type="number" id="pool_price" name="price" required min="100" step="50" placeholder="e.g. 500">
                        </div>
                        <div class="form-group">
                            <label for="pool_capacity">Max Capacity (Swimmers):</label>
                            <input type="number" id="pool_capacity" name="capacity" required min="1" placeholder="e.g. 25">
                        </div>
                        <div class="form-group">
                            <label for="pool_open">Opening Time:</label>
                            <input type="time" id="pool_open" name="open_time" value="06:00" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_close">Closing Time:</label>
                            <input type="time" id="pool_close" name="close_time" value="22:00" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_lifeguard">Lifeguard / Coach Available:</label>
                            <select id="pool_lifeguard" name="lifeguard">
                                <option value="yes">Yes - Included</option>
                                <option value="request">On Request</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pool_status">Initial Status:</label>
                            <select id="pool_status" name="status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <input type="submit" value="+ Add Swimming Pool" class="btn">
                        <input type="reset" value="Reset Fields" class="btn btn-outline">
                    </form>
                </section>

                <section class="card">
                    <h3 class="card-title">All Registered Swimming Pools</h3>
                    <?php if (empty($pools)) { ?>
                        <p>No swimming pools found.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Pool ID</th>
                                    <th>Pool Name</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Hourly Rate</th>
                                    <th>Capacity</th>
                                    <th>Current Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pools as $p) { ?>
                                    <tr>
                                        <td><?php echo (int)$p['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($p['name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($p['location']); ?></td>
                                        <td><?php echo ucfirst(htmlspecialchars($p['pool_type'])); ?></td>
                                        <td>৳<?php echo number_format((float)$p['price'], 2); ?></td>
                                        <td><?php echo (int)$p['capacity']; ?></td>
                                        <td>
                                            <span class="badge <?php echo $p['status'] === 'active' ? 'badge-active' : 'badge-inactive'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($p['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="../controllers/PoolEditIndexController.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="../controllers/PoolController.php?action=toggle&amp;id=<?php echo (int)$p['id']; ?>" class="btn btn-sm <?php echo $p['status'] === 'active' ? 'btn-danger' : ''; ?>">
                                                <?php echo $p['status'] === 'active' ? 'Deactivate' : 'Activate'; ?>
                                            </a>
                                            <a href="../controllers/PoolController.php?action=delete&amp;id=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this pool?');">Delete</a>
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
