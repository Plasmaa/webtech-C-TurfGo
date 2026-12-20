<?php
session_start();
$turf = isset($_SESSION['edit_turf']) ? $_SESSION['edit_turf'] : null;
if (!$turf) {
    die("Turf not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Turf - TurfGo Admin</title>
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
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Edit Turf Ground</div>
                <div class="topbar-user">
                    <span class="role-badge">Admin</span>
                    <span>Admin Owner</span>
                    <div class="avatar">AO</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update Turf #<?php echo (int)$turf['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/TurfUpdateController.php" method="POST" onsubmit="return validateTurf();">
                        <input type="hidden" name="id" value="<?php echo (int)$turf['id']; ?>">
                        <div class="form-group">
                            <label for="turf_name">Turf Name:</label>
                            <input type="text" id="turf_name" name="name" value="<?php echo htmlspecialchars($turf['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="turf_location">Location:</label>
                            <input type="text" id="turf_location" name="location" value="<?php echo htmlspecialchars($turf['location']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="turf_price">Hourly Rate (BDT):</label>
                            <input type="number" id="turf_price" name="price" value="<?php echo (int)$turf['price']; ?>" required min="100" step="50">
                        </div>
                        <div class="form-group">
                            <label for="turf_status">Status:</label>
                            <select id="turf_status" name="status">
                                <option value="active" <?php if ($turf['status'] === 'active') echo 'selected'; ?>>Active</option>
                                <option value="inactive" <?php if ($turf['status'] === 'inactive') echo 'selected'; ?>>Inactive</option>
                            </select>
                        </div>
                        <input type="submit" value="Update Turf" class="btn">
                        <a href="../controllers/TurfPricingIndexController.php" class="btn btn-outline">Cancel</a>
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Administrator Portal (MVC).</footer>
            </main>
        </div>
    </div>
    <script src="../Admin js validation.js"></script>
</body>
</html>
