<?php
session_start(); // session e success/error message thake
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Book a Turf - TurfGo Player</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/DashboardIndexController.php">Dashboard</a>
                <a href="../controllers/BookTurfIndexController.php" class="active">Book Turf</a>
                <a href="../controllers/MyBookingsIndexController.php">My Bookings</a>
                <a href="../controllers/RegistrationIndexController.php">Registration</a>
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
                <div class="topbar-title">Book Turf</div>
                <div class="topbar-user">
                    <span class="role-badge">Player</span>
                    <span>JISAN AL BANNA</span>
                    <div class="avatar">JB</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Select Ground &amp; Reserve Time Slot</h1>
                </div>
                <form action="../controllers/BookTurfIndexController.php" method="GET" class="filter-bar">
                    <label for="book_date"><strong>Date of Play:</strong></label>
                    <input type="date" id="book_date" name="date">
                    <input type="submit" value="Check Ground Availability" class="btn">
                </form>
                <div class="turf-grid">
                    <div class="turf-card">
                        <h3>1. Green Field - Mirpur, Dhaka</h3>
                        <div class="loc"><strong>Location:</strong> Section 2, Mirpur, Dhaka | <strong>Surface:</strong>
                            FIFA-grade 5-a-side artificial turf</div>
                        <div class="price">৳1,200.00 / hour</div>
                        <div class="slot-grid">
                            <div class="slot slot-available">
                                <div class="time">4:00 PM - 5:00 PM</div>
                                <!-- slot er turf ar time GET e pathai -->
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Green Field">
                                    <input type="hidden" name="start_time" value="16:00">
                                    <input type="hidden" name="end_time" value="17:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-available">
                                <div class="time">5:00 PM - 6:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Green Field">
                                    <input type="hidden" name="start_time" value="17:00">
                                    <input type="hidden" name="end_time" value="18:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-booked">
                                <div class="time">6:00 PM - 7:00 PM</div>
                                Booked
                            </div>
                            <div class="slot slot-available">
                                <div class="time">7:00 PM - 8:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Green Field">
                                    <input type="hidden" name="start_time" value="19:00">
                                    <input type="hidden" name="end_time" value="20:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-available">
                                <div class="time">8:00 PM - 9:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Green Field">
                                    <input type="hidden" name="start_time" value="20:00">
                                    <input type="hidden" name="end_time" value="21:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="turf-card">
                        <h3>2. Victory Turf - Banani, Dhaka</h3>
                        <div class="loc"><strong>Location:</strong> Road 11, Banani, Dhaka | <strong>Surface:</strong>
                            6-a-side floodlit astro turf</div>
                        <div class="price">৳1,000.00 / hour</div>
                        <div class="slot-grid">
                            <div class="slot slot-available">
                                <div class="time">5:00 PM - 6:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Victory Turf">
                                    <input type="hidden" name="start_time" value="17:00">
                                    <input type="hidden" name="end_time" value="18:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-available">
                                <div class="time">6:00 PM - 7:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Victory Turf">
                                    <input type="hidden" name="start_time" value="18:00">
                                    <input type="hidden" name="end_time" value="19:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-booked">
                                <div class="time">7:00 PM - 8:00 PM</div>
                                Booked
                            </div>
                            <div class="slot slot-available">
                                <div class="time">8:00 PM - 9:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Victory Turf">
                                    <input type="hidden" name="start_time" value="20:00">
                                    <input type="hidden" name="end_time" value="21:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="turf-card">
                        <h3>3. Play Arena - Uttara, Dhaka</h3>
                        <div class="loc"><strong>Location:</strong> Sector 7, Uttara, Dhaka | <strong>Surface:</strong>
                            Premium 7-a-side hybrid grass with dugout</div>
                        <div class="price">৳1,500.00 / hour</div>
                        <div class="slot-grid">
                            <div class="slot slot-available">
                                <div class="time">6:00 PM - 7:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Play Arena">
                                    <input type="hidden" name="start_time" value="18:00">
                                    <input type="hidden" name="end_time" value="19:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-available">
                                <div class="time">7:00 PM - 8:00 PM</div>
                                <form action="../controllers/BookingIndexController.php" method="GET" class="slot-form">
                                    <input type="hidden" name="turf" value="Play Arena">
                                    <input type="hidden" name="start_time" value="19:00">
                                    <input type="hidden" name="end_time" value="20:00">
                                    <input type="submit" value="Book This Slot" class="btn btn-sm">
                                </form>
                            </div>
                            <div class="slot slot-booked">
                                <div class="time">8:00 PM - 9:00 PM</div>
                                Booked
                            </div>
                        </div>
                    </div>
                </div>
                <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
            </main>
        </div>
    </div>

    <script>
        // date picker e ajker date bosai
        const dateBox = document.getElementById("book_date");
        const today = new Date().toISOString().split("T")[0];
        dateBox.min = today;
        dateBox.value = new URLSearchParams(window.location.search).get("date") || today;

        // slot er sathe date tao pathai
        document.querySelectorAll(".slot-form").forEach(function (form) {
            form.addEventListener("submit", function () {
                const hidden = document.createElement("input");
                hidden.type = "hidden";
                hidden.name = "date";
                hidden.value = dateBox.value;
                form.appendChild(hidden);
            });
        });
    </script>
</body>

</html>