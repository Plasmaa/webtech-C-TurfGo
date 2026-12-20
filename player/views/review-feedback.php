<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Turf Review & Feedback - TurfGo</title>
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
                <a href="../controllers/FindOpponentIndexController.php">Find Opponent</a>
                <a href="../controllers/ReviewIndexController.php" class="active">Review & Feedback</a>
                <a href="../controllers/ProfileIndexController.php">Profile</a>
                <a href="../../index.html">Main Index</a>
                <a href="../../logout.html">Logout</a>
            </nav>
        </aside>

        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Review & Feedback</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>

            <main class="content">
                <div class="page-header">
                    <h1>Rate &amp; Review a Turf</h1>
                </div>

                <div id="successBox" class="alert alert-success" style="display: none;">
                    Thank you for your feedback! Your review has been submitted.
                </div>

                <section class="card">
                    <h3 class="card-title">Turf Review &amp; Feedback Form</h3>
                    <form id="reviewForm" novalidate>
                        <div class="form-group">
                            <label for="rev_turf">Select Turf <span style="color: #dc2626;">*</span></label>
                            <select id="rev_turf" name="turf">
                                <option value="">-- Select a Turf --</option>
                                <option value="Green Field">Green Field - Mirpur, Dhaka</option>
                                <option value="Victory Turf">Victory Turf - Banani, Dhaka</option>
                                <option value="Play Arena">Play Arena - Uttara, Dhaka</option>
                            </select>
                            <small id="err-turf" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label>Rating <span style="color: #dc2626;">*</span></label>
                            <div id="starRating" style="display: flex; gap: 6px; padding: 6px 0;">
                                <span class="star" data-value="1" style="font-size: 28px; cursor: pointer; color: #d1d5db; user-select: none;">★</span>
                                <span class="star" data-value="2" style="font-size: 28px; cursor: pointer; color: #d1d5db; user-select: none;">★</span>
                                <span class="star" data-value="3" style="font-size: 28px; cursor: pointer; color: #d1d5db; user-select: none;">★</span>
                                <span class="star" data-value="4" style="font-size: 28px; cursor: pointer; color: #d1d5db; user-select: none;">★</span>
                                <span class="star" data-value="5" style="font-size: 28px; cursor: pointer; color: #d1d5db; user-select: none;">★</span>
                            </div>
                            <input type="hidden" id="rev_rating" name="rating" value="0">
                            <small id="err-rating" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="rev_title">Review Title <span style="color: #dc2626;">*</span></label>
                            <input type="text" id="rev_title" name="title" placeholder="e.g. Great ground, loved the floodlights!" maxlength="60">
                            <div id="titleCount" style="font-size: 11px; color: #64748b; text-align: right; margin-top: 4px;">0/60 characters</div>
                            <small id="err-title" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label for="rev_comment">Detailed Comment <span style="color: #dc2626;">*</span></label>
                            <textarea id="rev_comment" name="comment" placeholder="Write your detailed review here (20-300 characters)..." maxlength="300" style="width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; font-family: inherit; resize: vertical; min-height: 100px;"></textarea>
                            <div id="commentCount" style="font-size: 11px; color: #64748b; text-align: right; margin-top: 4px;">0/300 characters (min 20)</div>
                            <small id="err-comment" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <div class="form-group">
                            <label>Would you play here again? <span style="color: #dc2626;">*</span></label>
                            <div style="display: flex; gap: 18px; padding: 6px 0;">
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="play_again" value="Yes"> Yes, definitely!
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="play_again" value="Maybe"> Maybe
                                </label>
                                <label style="font-weight: 400; font-size: 14px; display: flex; align-items: center; gap: 4px;">
                                    <input type="radio" name="play_again" value="No"> No
                                </label>
                            </div>
                            <small id="err-again" style="color: #b91c1c; display: none; margin-top: 4px;"></small>
                        </div>

                        <button type="submit" class="btn btn-block">Submit Review</button>
                    </form>
                </section>

                <section class="card">
                    <h3 class="card-title">Recent Reviews</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Turf</th>
                                <th>Rating</th>
                                <th>Title</th>
                                <th>Reviewer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Green Field</td>
                                <td>⭐⭐⭐⭐⭐</td>
                                <td>Perfect pitch condition!</td>
                                <td>Tanvir Ahmed</td>
                            </tr>
                            <tr>
                                <td>Victory Turf</td>
                                <td>⭐⭐⭐⭐</td>
                                <td>Good turf, needs better lighting</td>
                                <td>Saif Karim</td>
                            </tr>
                            <tr>
                                <td>Play Arena</td>
                                <td>⭐⭐⭐</td>
                                <td>Average experience overall</td>
                                <td>Arif Rahman</td>
                            </tr>
                        </tbody>
                    </table>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>

    <script>
        const reviewForm = document.getElementById("reviewForm");
        const successBox = document.getElementById("successBox");
        const stars = document.querySelectorAll("#starRating .star");
        const ratingInput = document.getElementById("rev_rating");
        const titleInput = document.getElementById("rev_title");
        const commentInput = document.getElementById("rev_comment");
        const titleCount = document.getElementById("titleCount");
        const commentCount = document.getElementById("commentCount");

        function paintStars(limit, activeColor) {
            stars.forEach(function (s) {
                const val = parseInt(s.getAttribute("data-value"), 10);
                s.style.color = val <= limit ? activeColor : "#d1d5db";
            });
        }

        stars.forEach(function (star) {
            star.addEventListener("click", function () {
                const val = parseInt(this.getAttribute("data-value"), 10);
                ratingInput.value = val;
                paintStars(val, "#f59e0b");
            });

            star.addEventListener("mouseenter", function () {
                const val = parseInt(this.getAttribute("data-value"), 10);
                paintStars(val, "#fbbf24");
            });
        });

        document.getElementById("starRating").addEventListener("mouseleave", function () {
            paintStars(parseInt(ratingInput.value, 10), "#f59e0b");
        });

        titleInput.addEventListener("input", function () {
            titleCount.textContent = this.value.length + "/60 characters";
        });

        commentInput.addEventListener("input", function () {
            commentCount.textContent = this.value.length + "/300 characters (min 20)";
        });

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

        reviewForm.addEventListener("submit", function (e) {
            e.preventDefault();
            let valid = true;

            const turfEl = document.getElementById("rev_turf");
            if (turfEl.value === "") {
                showError(turfEl, "err-turf", "Please select a turf to review.");
                valid = false;
            } else {
                showValid(turfEl, "err-turf");
            }

            const rating = parseInt(ratingInput.value, 10);
            if (rating < 1 || rating > 5) {
                showError(null, "err-rating", "Please select a rating between 1 and 5 stars.");
                valid = false;
            } else {
                showValid(null, "err-rating");
            }

            const titleVal = titleInput.value.trim();
            if (titleVal === "" || titleVal.length > 60) {
                showError(titleInput, "err-title", "Review title is required (max 60 characters).");
                valid = false;
            } else {
                showValid(titleInput, "err-title");
            }

            const commentVal = commentInput.value.trim();
            if (commentVal.length < 20 || commentVal.length > 300) {
                showError(commentInput, "err-comment", "Comment must be between 20 and 300 characters.");
                valid = false;
            } else {
                showValid(commentInput, "err-comment");
            }

            const again = document.querySelector('input[name="play_again"]:checked');
            if (!again) {
                showError(null, "err-again", "Please select an option.");
                valid = false;
            } else {
                showValid(null, "err-again");
            }

            if (valid) {
                successBox.style.display = "block";
                reviewForm.reset();
                ratingInput.value = "0";
                paintStars(0, "#f59e0b");
                titleCount.textContent = "0/60 characters";
                commentCount.textContent = "0/300 characters (min 20)";
                [turfEl, titleInput, commentInput].forEach(function (el) {
                    el.style.borderColor = "";
                });
            } else {
                successBox.style.display = "none";
            }
        });
    </script>
</body>

</html>
