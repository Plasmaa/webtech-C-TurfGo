<?php
session_start();
$slot = isset($_SESSION['edit_slot']) ? $_SESSION['edit_slot'] : null;
if (!$slot) {
    die("Slot not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Slot - TurfGo Manager</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-manager">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/ManageSlotsIndexController.php" class="active">Manage Slots</a>
                <a href="../controllers/CheckInIndexController.php">Check-in</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Edit Slot</div>
                <div class="topbar-user">
                    <span class="role-badge">Manager</span>
                    <span>Jahid Hasan</span>
                    <div class="avatar">JH</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update Slot #<?php echo (int)$slot['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/SlotUpdateController.php" method="POST" novalidate>
                        <input type="hidden" name="id" value="<?php echo (int)$slot['id']; ?>">
                        <div class="form-group">
                            <label for="turf_name">Turf Ground:</label>
                            <select id="turf_name" name="turf_name">
                                <option value="Green Field" <?php if ($slot['turf_name'] === 'Green Field') echo 'selected'; ?>>Green Field</option>
                                <option value="Victory Turf" <?php if ($slot['turf_name'] === 'Victory Turf') echo 'selected'; ?>>Victory Turf</option>
                                <option value="Play Arena" <?php if ($slot['turf_name'] === 'Play Arena') echo 'selected'; ?>>Play Arena</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="slot_date">Slot Date:</label>
                            <input type="date" id="slot_date" name="slot_date" value="<?php echo htmlspecialchars($slot['slot_date']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="slot_hours">Slot Hours:</label>
                            <input type="text" id="slot_hours" name="slot_hours" value="<?php echo htmlspecialchars($slot['slot_hours']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="slot_window">Slot Window:</label>
                            <input type="text" id="slot_window" name="slot_window" value="<?php echo htmlspecialchars($slot['slot_window']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status">
                                <option value="available" <?php if ($slot['status'] === 'available') echo 'selected'; ?>>Available</option>
                                <option value="blocked" <?php if ($slot['status'] === 'blocked') echo 'selected'; ?>>Blocked</option>
                                <option value="booked" <?php if ($slot['status'] === 'booked') echo 'selected'; ?>>Booked</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="remarks">Remarks:</label>
                            <input type="text" id="remarks" name="remarks" value="<?php echo htmlspecialchars($slot['remarks']); ?>">
                        </div>
                        <input type="submit" value="Update Slot" class="btn">
                        <a href="../controllers/ManageSlotsIndexController.php" class="btn btn-outline">Cancel</a>
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Turf Manager Portal (MVC).</footer>
            </main>
        </div>
    </div>
</body>
</html>
