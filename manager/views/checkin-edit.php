<?php
session_start();
$c = isset($_SESSION['edit_checkin']) ? $_SESSION['edit_checkin'] : null;
if (!$c) {
    die("Check-in record not found!");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Check-in - TurfGo Manager</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-manager">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/ManageSlotsIndexController.php">Manage Slots</a>
                <a href="../controllers/CheckInIndexController.php" class="active">Check-in</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Edit Check-in Record</div>
                <div class="topbar-user">
                    <span class="role-badge">Manager</span>
                    <span>Jahid Hasan</span>
                    <div class="avatar">JH</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update Check-in #<?php echo (int)$c['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/CheckInUpdateController.php" method="POST" novalidate>
                        <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                        <div class="form-group">
                            <label for="booking_code">Booking Code:</label>
                            <input type="text" id="booking_code" name="booking_code" value="<?php echo htmlspecialchars($c['booking_code']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="player_name">Player Name:</label>
                            <input type="text" id="player_name" name="player_name" value="<?php echo htmlspecialchars($c['player_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($c['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($c['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="turf_name">Turf Ground:</label>
                            <select id="turf_name" name="turf_name">
                                <option value="Green Field" <?php if ($c['turf_name'] === 'Green Field') echo 'selected'; ?>>Green Field</option>
                                <option value="Victory Turf" <?php if ($c['turf_name'] === 'Victory Turf') echo 'selected'; ?>>Victory Turf</option>
                                <option value="Play Arena" <?php if ($c['turf_name'] === 'Play Arena') echo 'selected'; ?>>Play Arena</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="match_date">Match Date:</label>
                            <input type="date" id="match_date" name="match_date" value="<?php echo htmlspecialchars($c['match_date']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="time_slot">Time Slot:</label>
                            <input type="text" id="time_slot" name="time_slot" value="<?php echo htmlspecialchars($c['time_slot']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="amount">Amount (BDT):</label>
                            <input type="number" id="amount" name="amount" value="<?php echo (int)$c['amount']; ?>" min="100" required>
                        </div>
                        <div class="form-group">
                            <label for="status">Status:</label>
                            <select id="status" name="status">
                                <option value="confirmed" <?php if ($c['status'] === 'confirmed') echo 'selected'; ?>>Confirmed</option>
                                <option value="pending" <?php if ($c['status'] === 'pending') echo 'selected'; ?>>Pending</option>
                                <option value="completed" <?php if ($c['status'] === 'completed') echo 'selected'; ?>>Completed</option>
                                <option value="cancelled" <?php if ($c['status'] === 'cancelled') echo 'selected'; ?>>Cancelled</option>
                            </select>
                        </div>
                        <input type="submit" value="Update Check-in" class="btn">
                        <a href="../controllers/CheckInIndexController.php" class="btn btn-outline">Cancel</a>
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Turf Manager Portal (MVC).</footer>
            </main>
        </div>
    </div>
</body>
</html>
