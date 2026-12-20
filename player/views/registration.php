<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Player Registration - TurfGo</title>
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
                <a href="../controllers/RegistrationIndexController.php" class="active">Registration</a>
                <a href="../controllers/BookingIndexController.php">Slot Booking</a>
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
                <div class="topbar-title">Player Registration</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>New Player</span>
                    <div class="avatar">NP</div>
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
                    <h1>Create Your Player Account</h1>
                </div>

                <div id="successBox" class="alert alert-success" style="display: none;">
                    Registration successful! Welcome to TurfGo. <a href="../controllers/DashboardIndexController.php" style="text-decoration: underline;">Go to Dashboard</a>
                </div>

                <section class="card">
                    <h3 class="card-title">Player Registration Form</h3>
                    <!-- form er data registrationController.php te jabe, POST diye -->
                    <form id="registrationForm" action="../controllers/RegistrationController.php" method="POST" novalidate>
                        <div class="form-group">
                            <label for="reg_name">Full Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="reg_name" name="name" placeholder="e.g. JISAN AL BANNA">
                            <small id="err-name" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="reg_email">Email Address <span style="color: #dc2626;">*</span></label>
                            <input type="email" id="reg_email" name="email" placeholder="e.g. jisan@example.com">
                            <small id="err-email" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="reg_phone">Phone Number <span style="color: #dc2626;">*</span></label>
                            <input type="tel" id="reg_phone" name="phone" placeholder="e.g. 01712345678">
                            <small id="err-phone" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="reg_password">Password <span style="color: #dc2626;">*</span></label>
                            <input type="password" id="reg_password" name="password" placeholder="Min 8 chars, 1 uppercase, 1 number">
                            <small id="err-password" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="reg_confirm">Confirm Password <span style="color: #dc2626;">*</span></label>
                            <input type="password" id="reg_confirm" name="confirm_password" placeholder="Re-type your password">
                            <small id="err-confirm" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="reg_sport">Preferred Sport <span style="color: #dc2626;">*</span></label>
                            <select id="reg_sport" name="sport">
                                <option value="">-- Select a Sport --</option>
                                <option value="Football">Football</option>
                                <option value="Cricket">Cricket</option>
                                <option value="Badminton">Badminton</option>
                            </select>
                            <small id="err-sport" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <button type="submit" class="btn btn-block">Register Account</button>
                    </form>
                </section>

                <section class="card">
                    <p>Already have an account? <a href="../../login.html" style="color: var(--primary); font-weight: 600;">Login here &raquo;</a></p>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>

    <script>
        const form = document.getElementById("registrationForm");
        const successBox = document.getElementById("successBox");

        function showError(inputEl, errId, message) {
            const errEl = document.getElementById(errId);
            inputEl.style.borderColor = "#dc2626";
            errEl.textContent = message;
            errEl.style.display = "block";
        }

        function showValid(inputEl, errId) {
            const errEl = document.getElementById(errId);
            inputEl.style.borderColor = "#16a34a";
            errEl.style.display = "none";
        }

        // submit er age js diye check kori
        form.addEventListener("submit", function (e) {
            let valid = true;

            const nameEl = document.getElementById("reg_name");
            const emailEl = document.getElementById("reg_email");
            const phoneEl = document.getElementById("reg_phone");
            const passEl = document.getElementById("reg_password");
            const confirmEl = document.getElementById("reg_confirm");
            const sportEl = document.getElementById("reg_sport");

            const nameVal = nameEl.value.trim();
            if (nameVal === "" || !/^[A-Za-z\s]+$/.test(nameVal)) {
                showError(nameEl, "err-name", "Name must contain only letters and spaces.");
                valid = false;
            } else {
                showValid(nameEl, "err-name");
            }

            const emailVal = emailEl.value.trim();
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
                showError(emailEl, "err-email", "Please enter a valid email address (name@domain.com).");
                valid = false;
            } else {
                showValid(emailEl, "err-email");
            }

            const phoneVal = phoneEl.value.trim();
            if (!/^01[3-9]\d{8}$/.test(phoneVal)) {
                showError(phoneEl, "err-phone", "Phone must be 11 digits starting with 01.");
                valid = false;
            } else {
                showValid(phoneEl, "err-phone");
            }

            const passVal = passEl.value;
            if (!/^(?=.*[A-Z])(?=.*\d).{8,}$/.test(passVal)) {
                showError(passEl, "err-password", "Password must be at least 8 characters with 1 uppercase letter and 1 number.");
                valid = false;
            } else {
                showValid(passEl, "err-password");
            }

            if (confirmEl.value === "" || confirmEl.value !== passVal) {
                showError(confirmEl, "err-confirm", "Passwords do not match.");
                valid = false;
            } else {
                showValid(confirmEl, "err-confirm");
            }

            if (sportEl.value === "") {
                showError(sportEl, "err-sport", "Please select your preferred sport.");
                valid = false;
            } else {
                showValid(sportEl, "err-sport");
            }

            if (!valid) {
                // vul thakle submit hobe na, thik thakle php te jabe
                e.preventDefault();
                successBox.style.display = "none";
            }
        });
    </script>
</body>

</html>
