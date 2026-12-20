<?php
session_start();
$loginErr = isset($_SESSION['loginErrMsg']) ? $_SESSION['loginErrMsg'] : "";
unset($_SESSION['loginErrMsg']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Login - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/HomeIndexController.php">Home</a>
                <a href="../controllers/LoginIndexController.php" class="active">Login</a>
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
                    <span class="role-badge">Public</span>
                    <span>Guest</span>
                    <div class="avatar">TG</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Login to TurfGo</h1>
                </div>
                <section class="card card-narrow">
                    <h3 class="card-title">Book your turf, hassle free.</h3>
                    <?php if ($loginErr !== "") { ?>
                        <div id="loginMsg" class="alert alert-error"><?php echo htmlspecialchars($loginErr); ?></div>
                    <?php } else { ?>
                        <div id="loginMsg" class="alert" hidden></div>
                    <?php } ?>
                    <form id="loginForm" action="../controllers/LoginController.php" method="POST" novalidate>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required placeholder="you@example.com">
                        </div>
                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required placeholder="••••••••">
                            <button type="button" id="togglePassword" class="btn btn-sm btn-outline" style="margin-top:6px;">Show Password</button>
                        </div>
                        <div class="form-group">
                            <label for="role">Role (Select Portal Account)</label>
                            <select id="role" name="role">
                                <option value="player">Player</option>
                                <option value="manager">Turf Manager</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="remember">
                                <input type="checkbox" id="remember" name="remember"> Remember me on this browser
                            </label>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Login to TurfGo" class="btn btn-block">
                        </div>
                        <div class="form-group">
                            <input type="reset" value="Clear Fields" class="btn btn-block btn-outline">
                        </div>
                    </form>
                    <div class="auth-footer">
                        <p>Don't have an account? <a href="../controllers/RegisterIndexController.php">Register as a Player</a></p>
                    </div>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
            </main>
        </div>
    </div>
    <script src="../js/public-forms.js"></script>
</body>

</html>
