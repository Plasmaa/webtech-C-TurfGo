<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Find an Opponent - TurfGo</title>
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
                <a href="../controllers/BookingIndexController.php">Slot Booking</a>
                <a href="../controllers/PlayerListIndexController.php">View Players</a>
                <a href="../controllers/BookingListIndexController.php">View Bookings</a>
                <a href="../controllers/FindOpponentIndexController.php" class="active">Find Opponent</a>
                <a href="../controllers/ReviewIndexController.php">Review & Feedback</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>

        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Find an Opponent</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>

            <main class="content">
                <div class="page-header">
                    <h1>Matchmaking &amp; Challenge Request</h1>
                </div>

                <div id="successBox" class="alert alert-success" style="display: none;">
                    Matchmaking request submitted! Other teams in your area will be notified.
                </div>

                <section class="card">
                    <h3 class="card-title">Find an Opponent / Matchmaking Form</h3>
                    <form id="opponentForm" novalidate>
                        <div class="form-group">
                            <label for="opp_team">Team Name <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="opp_team" name="team" placeholder="e.g. Dhaka Warriors (min 3 characters)">
                            <small id="err-team" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="opp_format">Match Format <span style="color: #dc2626;">*</span></label>
                            <select id="opp_format" name="format">
                                <option value="">-- Select Format --</option>
                                <option value="5v5">5v5</option>
                                <option value="7v7">7v7</option>
                                <option value="11v11">11v11</option>
                            </select>
                            <small id="err-format" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="opp_area">Preferred Area / Location <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="opp_area" name="area" placeholder="e.g. Mirpur, Dhaka">
                            <small id="err-area" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="opp_date">Match Date <span style="color: #dc2626;">*</span></label>
                            <input type="date" id="opp_date" name="date">
                            <small id="err-date" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label>Skill Level <span style="color: #dc2626;">*</span></label>
                            <div style="display: flex; gap: 18px; padding: 6px 0; flex-wrap: wrap;">
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="skill" value="Casual"> Casual
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="skill" value="Intermediate"> Intermediate
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="skill" value="Competitive"> Competitive
                                </label>
                            </div>
                            <small id="err-skill" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="opp_contact">Contact Number <span style="color: #dc2626;">*</span></label>
                            <input type="tel" id="opp_contact" name="contact" placeholder="e.g. 01712345678">
                            <small id="err-contact" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <button type="submit" class="btn btn-block">Submit Match Request</button>
                    </form>
                </section>

                <section class="card">
                    <h3 class="card-title">How Matchmaking Works</h3>
                    <ul style="padding-left: 18px; line-height: 1.7; font-size: 14px;">
                        <li>Fill out the form with your team details and preferred match settings.</li>
                        <li>Other teams in your area will receive your challenge notification.</li>
                        <li>Once a team accepts, you'll receive a confirmation with the match details.</li>
                        <li>Both teams can then proceed to book a turf slot for the match.</li>
                    </ul>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>

    <script>
        const opponentForm = document.getElementById("opponentForm");
        const successBox = document.getElementById("successBox");
        const matchDateInput = document.getElementById("opp_date");

        matchDateInput.min = new Date().toISOString().split("T")[0];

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

        opponentForm.addEventListener("submit", function (e) {
            e.preventDefault();
            let valid = true;

            const teamEl = document.getElementById("opp_team");
            const formatEl = document.getElementById("opp_format");
            const areaEl = document.getElementById("opp_area");
            const contactEl = document.getElementById("opp_contact");

            if (teamEl.value.trim().length < 3) {
                showError(teamEl, "err-team", "Team name must be at least 3 characters.");
                valid = false;
            } else {
                showValid(teamEl, "err-team");
            }

            if (formatEl.value === "") {
                showError(formatEl, "err-format", "Please select a match format.");
                valid = false;
            } else {
                showValid(formatEl, "err-format");
            }

            if (areaEl.value.trim() === "") {
                showError(areaEl, "err-area", "Please enter your preferred location.");
                valid = false;
            } else {
                showValid(areaEl, "err-area");
            }

            if (matchDateInput.value === "") {
                showError(matchDateInput, "err-date", "Please select a match date.");
                valid = false;
            } else {
                const picked = new Date(matchDateInput.value);
                const today = new Date();
                today.setHours(0, 0, 0, 0);
                if (picked < today) {
                    showError(matchDateInput, "err-date", "Match date must be today or a future date.");
                    valid = false;
                } else {
                    showValid(matchDateInput, "err-date");
                }
            }

            const skill = document.querySelector('input[name="skill"]:checked');
            if (!skill) {
                showError(null, "err-skill", "Please select a skill level.");
                valid = false;
            } else {
                showValid(null, "err-skill");
            }

            if (!/^01[3-9]\d{8}$/.test(contactEl.value.trim())) {
                showError(contactEl, "err-contact", "Enter a valid 11-digit number starting with 01.");
                valid = false;
            } else {
                showValid(contactEl, "err-contact");
            }

            if (valid) {
                successBox.style.display = "block";
                opponentForm.reset();
                [teamEl, formatEl, areaEl, matchDateInput, contactEl].forEach(function (el) {
                    el.style.borderColor = "";
                });
            } else {
                successBox.style.display = "none";
            }
        });
    </script>
</body>

</html>
