<?php
session_start();
$regErr = isset($_SESSION['regErrMsg']) ? $_SESSION['regErrMsg'] : "";
$regOk = isset($_SESSION['regSuccess']) ? $_SESSION['regSuccess'] : "";
$teamErr = isset($_SESSION['teamErrMsg']) ? $_SESSION['teamErrMsg'] : "";
$teamOk = isset($_SESSION['teamSuccess']) ? $_SESSION['teamSuccess'] : "";

$appliedTeam = isset($_SESSION['applied_team_name']) ? $_SESSION['applied_team_name'] : "";
$appliedPromo = isset($_SESSION['applied_promo_code']) ? $_SESSION['applied_promo_code'] : "";

unset($_SESSION['regErrMsg'], $_SESSION['regSuccess'], $_SESSION['teamErrMsg'], $_SESSION['teamSuccess']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/HomeIndexController.php">Home</a>
                <a href="../controllers/LoginIndexController.php">Login</a>
                <a href="../controllers/RegisterIndexController.php" class="active">Player Registration</a>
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
                    <span class="role-badge">Public</span>
                    <span>Guest</span>
                    <div class="avatar">TG</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Create a Player Account</h1>
                </div>

                <div class="two-col-grid">
                    <section class="card">
                        <h3 class="card-title">Step 1: Player Account Details</h3>
                        <?php if ($regErr !== "") { ?>
                            <div id="regMsg" class="alert alert-error"><?php echo htmlspecialchars($regErr); ?></div>
                        <?php } else if ($regOk !== "") { ?>
                            <div id="regMsg" class="alert alert-success">
                                <?php echo htmlspecialchars($regOk); ?>
                                <a href="../controllers/LoginIndexController.php">Login here &rarr;</a>
                            </div>
                        <?php } else { ?>
                            <div id="regMsg" class="alert" hidden></div>
                        <?php } ?>

                        <form id="registrationForm" action="../controllers/RegisterController.php" method="POST" novalidate>
                            <input type="hidden" id="applied_team_name" name="applied_team_name" value="<?php echo htmlspecialchars($appliedTeam); ?>">
                            <input type="hidden" id="applied_promo_code" name="applied_promo_code" value="<?php echo htmlspecialchars($appliedPromo); ?>">

                            <?php if ($appliedTeam !== "" || $appliedPromo !== "") { ?>
                                <div id="linkedNote" class="inline-note">
                                    Attached:
                                    <?php
                                        $parts = array();
                                        if ($appliedTeam !== "") { $parts[] = "Team " . htmlspecialchars($appliedTeam); }
                                        if ($appliedPromo !== "") { $parts[] = "Code " . htmlspecialchars($appliedPromo); }
                                        echo implode(" | ", $parts);
                                    ?>
                                </div>
                            <?php } else { ?>
                                <div id="linkedNote" class="inline-note" hidden></div>
                            <?php } ?>

                            <div class="form-group">
                                <label for="name">Full Name</label>
                                <input type="text" id="name" name="name" required placeholder="e.g. Zarif">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required placeholder="you@example.com">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required placeholder="017XXXXXXXX">
                            </div>
                            <div class="form-group">
                                <label for="address">Present Address</label>
                                <textarea id="address" name="address" rows="3" cols="42"
                                    placeholder="House, Road, Area (e.g. Mirpur, Dhaka)"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Primary Sport of Interest</label>
                                <label for="sport_football">
                                    <input type="radio" id="sport_football" name="sport" value="football" checked> Football / Futsal
                                </label>
                                <label for="sport_cricket">
                                    <input type="radio" id="sport_cricket" name="sport" value="cricket"> Cricket
                                </label>
                                <label for="sport_both">
                                    <input type="radio" id="sport_both" name="sport" value="both"> Both
                                </label>
                            </div>
                            <div class="form-group">
                                <label for="password">Password <small>(Minimum 6 characters)</small></label>
                                <input type="password" id="password" name="password" required minlength="6">
                                <div class="field-hint" id="passwordStrength">Strength: -</div>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
                            </div>
                            <div class="form-group">
                                <label for="terms">
                                    <input type="checkbox" id="terms" name="terms" required> I agree to TurfGo rules, ground conduct
                                    policies, and terms of service.
                                </label>
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Complete Registration" class="btn btn-block">
                            </div>
                            <div class="form-group">
                                <input type="reset" value="Reset Form" class="btn btn-block btn-outline">
                            </div>
                        </form>
                        <div class="auth-footer">
                            <p>Already have an account? <a href="../controllers/LoginIndexController.php">Login here</a></p>
                        </div>
                    </section>

                    <section class="card">
                        <h3 class="card-title">Step 2 (Optional): Apply Promo / Referral Code or Register Team</h3>
                        <?php if ($teamErr !== "") { ?>
                            <div id="teamMsg" class="alert alert-error"><?php echo htmlspecialchars($teamErr); ?></div>
                        <?php } else if ($teamOk !== "") { ?>
                            <div id="teamMsg" class="alert alert-success"><?php echo htmlspecialchars($teamOk); ?></div>
                        <?php } else { ?>
                            <div id="teamMsg" class="alert" hidden></div>
                        <?php } ?>
                        <form id="teamPromoForm" action="../controllers/TeamPromoController.php" method="POST" novalidate>
                            <div class="form-group">
                                <label for="team_name">Team / Squad Name</label>
                                <input type="text" id="team_name" name="team_name" value="<?php echo htmlspecialchars($appliedTeam); ?>" placeholder="e.g. Dhaka Strikers">
                            </div>
                            <div class="form-group">
                                <label for="team_size">Squad Size</label>
                                <select id="team_size" name="team_size">
                                    <option value="5-a-side">5-a-side (5-7 players)</option>
                                    <option value="7-a-side">7-a-side (7-10 players)</option>
                                    <option value="11-a-side">11-a-side (11+ players)</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="promo_code">Promo / Referral Code</label>
                                <input type="text" id="promo_code" name="promo_code" value="<?php echo htmlspecialchars($appliedPromo); ?>" placeholder="e.g. TURF10, NEWPLAYER, CAPTAIN20, or REF-1234">
                            </div>
                            <div class="form-group">
                                <input type="submit" value="Apply Team / Promo Code" class="btn btn-block">
                            </div>
                        </form>
                    </section>
                </div>
                <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
            </main>
        </div>
    </div>
    <script src="../js/public-forms.js"></script>
</body>

</html>
