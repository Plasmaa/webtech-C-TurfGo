<?php
session_start();
$slots = isset($_SESSION['mgr_slots']) ? $_SESSION['mgr_slots'] : array();
$selTurf = isset($_SESSION['mgr_slot_turf']) ? $_SESSION['mgr_slot_turf'] : "";
$selDate = isset($_SESSION['mgr_slot_date']) ? $_SESSION['mgr_slot_date'] : "";
$msg = isset($_SESSION['mgrMsg']) ? $_SESSION['mgrMsg'] : "";
$err = isset($_SESSION['mgrErr']) ? $_SESSION['mgrErr'] : "";
unset($_SESSION['mgrMsg'], $_SESSION['mgrErr']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Slots - TurfGo Manager</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-manager">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/ManageSlotsIndexController.php" class="active">Manage Slots</a>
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
                <div class="topbar-title">Manage Slots</div>
                <div class="topbar-user">
                    <span class="role-badge">Manager</span>
                    <span>Jahid Hasan</span>
                    <div class="avatar">JH</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Hourly Slot Availability &amp; Management</h1>
                </div>

                <?php if ($msg !== "") { ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
                <?php } ?>
                <?php if ($err !== "") { ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
                <?php } ?>

                <section class="card">
                    <h3 class="card-title">Add New Slot</h3>
                    <form action="../controllers/SlotController.php" method="POST" novalidate>
                        <div class="form-group">
                            <label for="turf_name">Turf Ground:</label>
                            <select id="turf_name" name="turf_name">
                                <option value="Green Field">Green Field (Mirpur, Dhaka)</option>
                                <option value="Victory Turf">Victory Turf (Banani, Dhaka)</option>
                                <option value="Play Arena">Play Arena (Uttara, Dhaka)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="slot_date">Slot Date:</label>
                            <input type="date" id="slot_date" name="slot_date" value="2026-10-26" required>
                        </div>
                        <div class="form-group">
                            <label for="slot_hours">Slot Hours (24h):</label>
                            <input type="text" id="slot_hours" name="slot_hours" placeholder="e.g. 16:00 - 17:00" required>
                        </div>
                        <div class="form-group">
                            <label for="slot_window">Slot Window:</label>
                            <input type="text" id="slot_window" name="slot_window" placeholder="e.g. 4:00 PM - 5:00 PM" required>
                        </div>
                        <div class="form-group">
                            <label for="slot_status">Status:</label>
                            <select id="slot_status" name="status">
                                <option value="available">Available</option>
                                <option value="blocked">Blocked / Maintenance</option>
                                <option value="booked">Booked</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="remarks">Remarks (Optional):</label>
                            <input type="text" id="remarks" name="remarks" placeholder="e.g. Floodlight check">
                        </div>
                        <input type="submit" value="+ Add Slot" class="btn">
                        <input type="reset" value="Reset" class="btn btn-outline">
                    </form>
                </section>

                <form class="filter-bar" action="../controllers/ManageSlotsIndexController.php" method="GET">
                    <label for="sel_turf">Filter Turf:</label>
                    <select id="sel_turf" name="turf">
                        <option value="all">All Turfs</option>
                        <option value="Green Field" <?php if ($selTurf === 'Green Field') echo 'selected'; ?>>Green Field</option>
                        <option value="Victory Turf" <?php if ($selTurf === 'Victory Turf') echo 'selected'; ?>>Victory Turf</option>
                        <option value="Play Arena" <?php if ($selTurf === 'Play Arena') echo 'selected'; ?>>Play Arena</option>
                    </select>
                    <label for="sel_date">Date:</label>
                    <input type="date" id="sel_date" name="date" value="<?php echo htmlspecialchars($selDate); ?>">
                    <input type="submit" value="Check Slot Schedule" class="btn">
                    <a href="../controllers/ManageSlotsIndexController.php" class="btn btn-outline">Show All</a>
                </form>

                <section class="card">
                    <h3 class="card-title">Hourly Slots (Table: slots)</h3>
                    <?php if (empty($slots)) { ?>
                        <p>No slots found for the selected filter.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Turf</th>
                                    <th>Date</th>
                                    <th>Slot Hours</th>
                                    <th>Window</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($slots as $s) { ?>
                                    <tr>
                                        <td><?php echo (int)$s['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($s['turf_name']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($s['slot_date']); ?></td>
                                        <td><?php echo htmlspecialchars($s['slot_hours']); ?></td>
                                        <td><?php echo htmlspecialchars($s['slot_window']); ?></td>
                                        <td>
                                            <span class="badge <?php echo $s['status'] === 'available' ? 'badge-available' : 'badge-booked'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($s['status'])); ?>
                                            </span>
                                        </td>
                                        <td><?php echo $s['remarks'] !== '' ? htmlspecialchars($s['remarks']) : '—'; ?></td>
                                        <td>
                                            <a href="../controllers/SlotEditIndexController.php?id=<?php echo (int)$s['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="../controllers/SlotController.php?action=toggle&amp;id=<?php echo (int)$s['id']; ?>" class="btn btn-sm <?php echo $s['status'] === 'available' ? 'btn-danger' : ''; ?>">
                                                <?php echo $s['status'] === 'available' ? 'Block' : 'Open'; ?>
                                            </a>
                                            <a href="../controllers/SlotController.php?action=delete&amp;id=<?php echo (int)$s['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this slot?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo - Turf Manager Portal (MVC).</footer>
            </main>
        </div>
    </div>
</body>
</html>
