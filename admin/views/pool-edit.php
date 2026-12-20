<?php
session_start();
$pool = isset($_SESSION['edit_pool']) ? $_SESSION['edit_pool'] : null;
if (!$pool) {
    die("Swimming pool not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Swimming Pool - TurfGo Admin</title>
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
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Edit Swimming Pool</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update Pool #<?php echo (int)$pool['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/PoolUpdateController.php" method="POST" onsubmit="return validatePool();">
                        <input type="hidden" name="id" value="<?php echo (int)$pool['id']; ?>">
                        <div class="form-group">
                            <label for="pool_name">Pool Name:</label>
                            <input type="text" id="pool_name" name="name" value="<?php echo htmlspecialchars($pool['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_location">Location:</label>
                            <input type="text" id="pool_location" name="location" value="<?php echo htmlspecialchars($pool['location']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_type">Pool Type:</label>
                            <select id="pool_type" name="type">
                                <option value="indoor" <?php if ($pool['pool_type'] === 'indoor') echo 'selected'; ?>>Indoor Pool</option>
                                <option value="outdoor" <?php if ($pool['pool_type'] === 'outdoor') echo 'selected'; ?>>Outdoor Pool</option>
                                <option value="olympic" <?php if ($pool['pool_type'] === 'olympic') echo 'selected'; ?>>Olympic Size Pool</option>
                                <option value="kids" <?php if ($pool['pool_type'] === 'kids') echo 'selected'; ?>>Kids Pool</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pool_price">Hourly Rate (BDT):</label>
                            <input type="number" id="pool_price" name="price" value="<?php echo (int)$pool['price']; ?>" required min="100" step="50">
                        </div>
                        <div class="form-group">
                            <label for="pool_capacity">Max Capacity:</label>
                            <input type="number" id="pool_capacity" name="capacity" value="<?php echo (int)$pool['capacity']; ?>" required min="1">
                        </div>
                        <div class="form-group">
                            <label for="pool_open">Opening Time:</label>
                            <input type="time" id="pool_open" name="open_time" value="<?php echo htmlspecialchars($pool['open_time']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_close">Closing Time:</label>
                            <input type="time" id="pool_close" name="close_time" value="<?php echo htmlspecialchars($pool['close_time']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="pool_lifeguard">Lifeguard:</label>
                            <select id="pool_lifeguard" name="lifeguard">
                                <option value="yes" <?php if ($pool['lifeguard'] === 'yes') echo 'selected'; ?>>Yes - Included</option>
                                <option value="request" <?php if ($pool['lifeguard'] === 'request') echo 'selected'; ?>>On Request</option>
                                <option value="no" <?php if ($pool['lifeguard'] === 'no') echo 'selected'; ?>>No</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pool_status">Status:</label>
                            <select id="pool_status" name="status">
                                <option value="active" <?php if ($pool['status'] === 'active') echo 'selected'; ?>>Active</option>
                                <option value="inactive" <?php if ($pool['status'] === 'inactive') echo 'selected'; ?>>Inactive</option>
                            </select>
                        </div>
                        <input type="submit" value="Update Pool" class="btn">
                        <a href="../controllers/PoolIndexController.php" class="btn btn-outline">Cancel</a>
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (MVC).</footer>
            </main>
        </div>
    </div>
    <script src="../Admin js validation.js"></script>
</body>
</html>
