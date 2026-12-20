<?php
session_start();
$checkins = isset($_SESSION['mgr_checkins']) ? $_SESSION['mgr_checkins'] : array();
$q = isset($_SESSION['mgr_checkin_q']) ? $_SESSION['mgr_checkin_q'] : "";
$filter = isset($_SESSION['mgr_checkin_filter']) ? $_SESSION['mgr_checkin_filter'] : "all";
$msg = isset($_SESSION['mgrMsg']) ? $_SESSION['mgrMsg'] : "";
$err = isset($_SESSION['mgrErr']) ? $_SESSION['mgrErr'] : "";
unset($_SESSION['mgrMsg'], $_SESSION['mgrErr']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Player Check-in - TurfGo Manager</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>
<body class="theme-manager">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/ManageSlotsIndexController.php">Manage Slots</a>
                <a href="../controllers/BookingsIndexController.php">Bookings</a>
                <a href="../controllers/CheckInIndexController.php" class="active">Check-in</a>
                <a href="../controllers/ScheduleIndexController.php">Schedule</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Player Check-in</div>
                <div class="topbar-user">
                    <span class="role-badge">Manager</span>
                    <span>Jahid Hasan</span>
                    <div class="avatar">JH</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Player Arrival Verification &amp; Match Check-in</h1>
                </div>

                <?php if ($msg !== "") { ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
                <?php } ?>
                <?php if ($err !== "") { ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($err); ?></div>
                <?php } ?>

                <section class="card">
                    <h3 class="card-title">Add Walk-in / New Check-in Entry</h3>
                    <form action="../controllers/CheckInController.php" method="POST" novalidate>
                        <input type="hidden" name="action" value="create">
                        <div class="form-group">
                            <label for="booking_code">Booking Code:</label>
                            <input type="text" id="booking_code" name="booking_code" placeholder="e.g. BKG99100" required>
                        </div>
                        <div class="form-group">
                            <label for="player_name">Player Name:</label>
                            <input type="text" id="player_name" name="player_name" placeholder="e.g. Karim Ahmed" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="tel" id="phone" name="phone" placeholder="017XXXXXXXX" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" placeholder="player@example.com" required>
                        </div>
                        <div class="form-group">
                            <label for="turf_name">Turf Ground:</label>
                            <select id="turf_name" name="turf_name">
                                <option value="Green Field">Green Field</option>
                                <option value="Victory Turf">Victory Turf</option>
                                <option value="Play Arena">Play Arena</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="match_date">Match Date:</label>
                            <input type="date" id="match_date" name="match_date" value="2026-10-27" required>
                        </div>
                        <div class="form-group">
                            <label for="time_slot">Time Slot:</label>
                            <input type="text" id="time_slot" name="time_slot" placeholder="e.g. 6:00 PM - 7:00 PM" required>
                        </div>
                        <div class="form-group">
                            <label for="amount">Amount (BDT):</label>
                            <input type="number" id="amount" name="amount" value="1200" min="100" required>
                        </div>
                        <input type="submit" value="+ Add Check-in Record" class="btn">
                    </form>
                </section>

                <form class="filter-bar" action="../controllers/CheckInIndexController.php" method="GET">
                    <label for="search_query">Search:</label>
                    <input type="text" id="search_query" name="q" value="<?php echo htmlspecialchars($q); ?>" placeholder="Booking ID, Name, or Phone...">
                    <input type="submit" value="Search Booking" class="btn">
                    <a href="../controllers/CheckInIndexController.php" class="btn btn-outline">Clear Search</a>
                </form>

                <div class="tab-bar">
                    <a href="../controllers/CheckInIndexController.php?filter=all" class="<?php if ($filter === 'all') echo 'active'; ?>">All</a>
                    <a href="../controllers/CheckInIndexController.php?filter=confirmed" class="<?php if ($filter === 'confirmed' || $filter === 'ready') echo 'active'; ?>">Ready (Confirmed)</a>
                    <a href="../controllers/CheckInIndexController.php?filter=completed" class="<?php if ($filter === 'completed') echo 'active'; ?>">Completed</a>
                    <a href="../controllers/CheckInIndexController.php?filter=pending" class="<?php if ($filter === 'pending') echo 'active'; ?>">Pending</a>
                    <a href="../controllers/CheckInIndexController.php?filter=cancelled" class="<?php if ($filter === 'cancelled') echo 'active'; ?>">Cancelled</a>
                </div>

                <section class="card">
                    <h3 class="card-title">Check-in Records (Table: checkins)</h3>
                    <?php if (empty($checkins)) { ?>
                        <p>No check-in records found.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>Booking ID</th>
                                    <th>Player Details</th>
                                    <th>Turf Ground</th>
                                    <th>Match Date</th>
                                    <th>Time Slot</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($checkins as $c) { ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($c['booking_code']); ?></strong></td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($c['player_name']); ?></strong><br>
                                            Phone: <?php echo htmlspecialchars($c['phone']); ?><br>
                                            Email: <?php echo htmlspecialchars($c['email']); ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($c['turf_name']); ?></td>
                                        <td><?php echo htmlspecialchars($c['match_date']); ?></td>
                                        <td><?php echo htmlspecialchars($c['time_slot']); ?></td>
                                        <td>৳<?php echo number_format((float)$c['amount'], 2); ?></td>
                                        <td>
                                            <span class="badge badge-<?php echo htmlspecialchars($c['status']); ?>">
                                                <?php echo ucfirst(htmlspecialchars($c['status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($c['status'] === 'confirmed') { ?>
                                                <form action="../controllers/CheckInController.php" method="POST" style="display:inline;">
                                                    <input type="hidden" name="action" value="confirm">
                                                    <input type="hidden" name="id" value="<?php echo (int)$c['id']; ?>">
                                                    <input type="submit" value="✔ Check-in" class="btn btn-sm">
                                                </form>
                                            <?php } ?>
                                            <a href="../controllers/CheckInEditIndexController.php?id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                            <a href="../controllers/CheckInController.php?action=delete&amp;id=<?php echo (int)$c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this record?');">Delete</a>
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
