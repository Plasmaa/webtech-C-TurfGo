<?php
session_start();
$searchErr = isset($_SESSION['searchErrMsg']) ? $_SESSION['searchErrMsg'] : "";
$searchRes = isset($_SESSION['searchResult']) ? $_SESSION['searchResult'] : "";
unset($_SESSION['searchErrMsg'], $_SESSION['searchResult']);

$loggedUser = isset($_SESSION['user_name']) ? $_SESSION['user_name'] : "Guest";
$loggedRole = isset($_SESSION['user_role']) ? ucfirst($_SESSION['user_role']) : "Public";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>TurfGo - Online Turf Booking System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/HomeIndexController.php" class="active">Home</a>
                <a href="../controllers/LoginIndexController.php">Login</a>
                <a href="../controllers/RegisterIndexController.php">Player Registration</a>
                <a href="../controllers/DashboardIndexController.php">Dashboard (CRUD)</a>
                <a href="../admin/dashboard.html">Admin Portal</a>
                <a href="../manager/dashboard.html">Manager Portal</a>
                <a href="../player/dashboard.html">Player Portal</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">⚽ TurfGo - Online Turf Booking System</div>
                <div class="topbar-user">
                    <span class="role-badge"><?php echo htmlspecialchars($loggedRole); ?></span>
                    <span><?php echo htmlspecialchars($loggedUser); ?></span>
                    <div class="avatar">TG</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Welcome to TurfGo</h1>
                </div>
                <section class="card">
                    <h3 class="card-title">System Overview</h3>
                    <p>
                        TurfGo is a web-based sports arena and turf management platform designed to automate turf
                        booking,
                        slot scheduling, player check-in verification, and revenue management.
                    </p>
                </section>
                <section class="card">
                    <h3 class="card-title">Quick Turf Availability Search</h3>
                    <form id="turfSearchForm" action="../controllers/SearchController.php" method="GET" class="filter-bar" novalidate>
                        <select name="location" id="search_location" aria-label="Location">
                            <option value="">-- Select Location --</option>
                            <option value="all">All Locations (Dhaka)</option>
                            <option value="mirpur">Mirpur, Dhaka</option>
                            <option value="banani">Banani, Dhaka</option>
                            <option value="uttara">Uttara, Dhaka</option>
                        </select>
                        <select name="sport" id="search_sport" aria-label="Sport Type">
                            <option value="football">Football / Futsal</option>
                            <option value="cricket">Cricket</option>
                        </select>
                        <input type="date" id="search_date" name="date" required>
                        <select name="time_slot" id="search_time_slot" aria-label="Preferred Time">
                            <option value="">Any Time Slot</option>
                            <option value="morning">Morning (6:00 AM - 12:00 PM)</option>
                            <option value="afternoon">Afternoon (12:00 PM - 5:00 PM)</option>
                            <option value="evening">Evening (5:00 PM - 8:00 PM)</option>
                            <option value="night">Night (8:00 PM - 11:00 PM)</option>
                        </select>
                        <input type="submit" value="Check Availability" class="btn">
                        <input type="reset" value="Reset" class="btn btn-outline">
                    </form>
                    <?php if ($searchErr !== "") { ?>
                        <div id="searchMsg" class="alert alert-error"><?php echo htmlspecialchars($searchErr); ?></div>
                    <?php } else if ($searchRes !== "") { ?>
                        <div id="searchMsg" class="alert alert-success">
                            <?php echo htmlspecialchars($searchRes); ?>
                            <a href="../player/controllers/BookTurfIndexController.php">Book now &rarr;</a>
                        </div>
                    <?php } else { ?>
                        <div id="searchMsg" class="alert" hidden></div>
                    <?php } ?>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
            </main>
        </div>
    </div>
    <script src="../js/public-forms.js"></script>
</body>

</html>
