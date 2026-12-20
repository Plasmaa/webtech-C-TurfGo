<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Turf Slot Booking - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/BookTurfIndexController.php">Book Turf</a>
                <a href="../controllers/MyBookingsIndexController.php">My Bookings</a>
                <a href="../controllers/RegistrationIndexController.php">Registration</a>
                <a href="../controllers/BookingIndexController.php" class="active">Slot Booking</a>
                <a href="../controllers/PlayerListIndexController.php">View Players</a>
                <a href="../controllers/BookingListIndexController.php">View Bookings</a>
                <a href="../controllers/FindOpponentIndexController.php">Find Opponent</a>
                <a href="../controllers/ReviewIndexController.php">Review & Feedback</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>

        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Turf Slot Booking</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>

            <main class="content">
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

                <div class="page-header">
                    <h1>Book Your Turf Slot</h1>
                </div>

                <div id="successBox" class="alert alert-success" style="display: none;">
                    Booking submitted successfully! <a href="../controllers/BookingListIndexController.php" style="text-decoration: underline;">View My Bookings</a>
                </div>

                <section class="card">
                    <h3 class="card-title">Turf Slot Booking Form</h3>
                    <!-- submit dile bookingController.php te jabe -->
                    <form id="bookingForm" action="../controllers/BookingController.php" method="POST" novalidate>
                        <div class="form-group">
                            <label for="book_turf">Turf Name <span style="color: #dc2626;">*</span></label>
                            <select id="book_turf" name="turf">
                                <option value="">-- Select a Turf --</option>
                                <option value="Green Field">Green Field - Mirpur, Dhaka</option>
                                <option value="Victory Turf">Victory Turf - Banani, Dhaka</option>
                                <option value="Play Arena">Play Arena - Uttara, Dhaka</option>
                            </select>
                            <small id="err-turf" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="book_date">Booking Date <span style="color: #dc2626;">*</span></label>
                            <input type="date" id="book_date" name="date">
                            <small id="err-date" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="book_start">Start Time <span style="color: #dc2626;">*</span></label>
                            <input type="time" id="book_start" name="start_time">
                            <small id="err-start" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="book_end">End Time <span style="color: #dc2626;">*</span></label>
                            <input type="time" id="book_end" name="end_time">
                            <small id="err-end" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="book_players">Number of Players <span style="color: #dc2626;">*</span></label>
                            <input type="number" id="book_players" name="players" placeholder="Between 10 and 22" min="10" max="22">
                            <small id="err-players" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="book_team">Team Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="book_team" name="team" placeholder="e.g. Dhaka Fighters">
                            <small id="err-team" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label>Payment Method <span style="color: #dc2626;">*</span></label>
                            <div style="display: flex; gap: 18px; padding: 6px 0;">
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="payment" value="bKash"> bKash
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="payment" value="Nagad"> Nagad
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="payment" value="Cash"> Cash at Venue
                                </label>
                            </div>
                            <small id="err-payment" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <button type="submit" class="btn btn-block">Confirm Booking</button>
                    </form>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>

    <script>
        const bookingForm = document.getElementById("bookingForm");
        const successBox = document.getElementById("successBox");
        const dateInput = document.getElementById("book_date");

        // past date select kora jabe na
        dateInput.min = new Date().toISOString().split("T")[0];

        // book-turf theke ashle value gula URL theke bosbe
        // slot er data session theke ashe, IndexController rekhe dise
        const params = new URLSearchParams(<?php echo json_encode(isset($_SESSION['slot']) ? http_build_query($_SESSION['slot']) : ""); ?>);
        if (params.get("turf")) document.getElementById("book_turf").value = params.get("turf");
        if (params.get("date")) dateInput.value = params.get("date");
        if (params.get("start_time")) document.getElementById("book_start").value = params.get("start_time");
        if (params.get("end_time")) document.getElementById("book_end").value = params.get("end_time");

        function showError(inputEl, errId, message) {
            const errEl = document.getElementById(errId);
            if (inputEl) inputEl.style.borderColor = "#dc2626";
            errEl.textContent = message;
            errEl.style.display = "block";
        }

        function showValid(inputEl, errId) {
            const errEl = document.getElementById(errId);
            if (inputEl) inputEl.style.borderColor = "#16a34a";
            errEl.style.display = "none";
        }

        function toMinutes(timeStr) {
            const parts = timeStr.split(":");
            return parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
        }

        // submit er age js validation
        bookingForm.addEventListener("submit", function (e) {
            let valid = true;

            const turfEl = document.getElementById("book_turf");
            const startEl = document.getElementById("book_start");
            const endEl = document.getElementById("book_end");
            const playersEl = document.getElementById("book_players");
            const teamEl = document.getElementById("book_team");

            if (turfEl.value === "") {
                showError(turfEl, "err-turf", "Please select a turf ground.");
                valid = false;
            } else {
                showValid(turfEl, "err-turf");
            }

            if (dateInput.value === "") {
                showError(dateInput, "err-date", "Please select a booking date.");
                valid = false;
            } else {
                const picked = new Date(dateInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (picked < today) {
                    showError(dateInput, "err-date", "Booking date cannot be in the past.");
                    valid = false;
                } else {
                    showValid(dateInput, "err-date");
                }
            }

            if (startEl.value === "") {
                showError(startEl, "err-start", "Please select a start time.");
                valid = false;
            } else {
                showValid(startEl, "err-start");
            }

            if (endEl.value === "") {
                showError(endEl, "err-end", "Please select an end time.");
                valid = false;
            } else if (startEl.value !== "") {
                const diff = toMinutes(endEl.value) - toMinutes(startEl.value);
                if (diff < 60) {
                    showError(endEl, "err-end", "End time must be at least 1 hour after start time.");
                    valid = false;
                } else {
                    showValid(endEl, "err-end");
                }
            }

            const count = parseInt(playersEl.value, 10);
            if (isNaN(count) || count < 10 || count > 22) {
                showError(playersEl, "err-players", "Number of players must be between 10 and 22.");
                valid = false;
            } else {
                showValid(playersEl, "err-players");
            }

            if (teamEl.value.trim() === "") {
                showError(teamEl, "err-team", "Team name is required.");
                valid = false;
            } else {
                showValid(teamEl, "err-team");
            }

            const payment = document.querySelector('input[name="payment"]:checked');
            if (!payment) {
                showError(null, "err-payment", "Please select a payment method.");
                valid = false;
            } else {
                showValid(null, "err-payment");
            }

            if (!valid) {
                e.preventDefault();
                successBox.style.display = "none";
            }
            // sob thik thakle php te submit hobe
        });
    </script>
</body>

</html>
