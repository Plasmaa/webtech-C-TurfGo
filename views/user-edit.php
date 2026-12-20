<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: ../controllers/LoginIndexController.php");
    exit();
}

$user = isset($_SESSION['edit_user']) ? $_SESSION['edit_user'] : null;
if (!$user) {
    die("User not found!");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit User - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/HomeIndexController.php">Home</a>
                <a href="../controllers/DashboardIndexController.php" class="active">Dashboard (CRUD)</a>
                <a href="../controllers/LogoutController.php">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">Edit User Account</div>
                <div class="topbar-user">
                    <span class="role-badge"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></span>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="avatar">SZ</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update User #<?php echo (int)$user['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/UserUpdateController.php" method="POST" novalidate>
                        <input type="hidden" name="id" value="<?php echo (int)$user['id']; ?>">

                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="address">Present Address</label>
                            <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($user['address']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <label for="sport">Sport</label>
                            <select id="sport" name="sport">
                                <option value="football" <?php if ($user['sport'] === "football") echo "selected"; ?>>Football / Futsal</option>
                                <option value="cricket" <?php if ($user['sport'] === "cricket") echo "selected"; ?>>Cricket</option>
                                <option value="both" <?php if ($user['sport'] === "both") echo "selected"; ?>>Both</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="role">Role</label>
                            <select id="role" name="role">
                                <option value="player" <?php if ($user['role'] === "player") echo "selected"; ?>>Player</option>
                                <option value="manager" <?php if ($user['role'] === "manager") echo "selected"; ?>>Turf Manager</option>
                                <option value="admin" <?php if ($user['role'] === "admin") echo "selected"; ?>>Admin</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="team_name">Team Name</label>
                            <input type="text" id="team_name" name="team_name" value="<?php echo htmlspecialchars($user['team_name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="promo_code">Promo Code</label>
                            <input type="text" id="promo_code" name="promo_code" value="<?php echo htmlspecialchars($user['promo_code']); ?>">
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Update User" class="btn btn-block">
                        </div>
                        <div class="form-group">
                            <a href="../controllers/DashboardIndexController.php" class="btn btn-block btn-outline" style="text-align:center;">Cancel</a>
                        </div>
                    </form>
                </section>
                <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
            </main>
        </div>
    </div>
</body>

</html>
