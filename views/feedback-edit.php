<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: ../controllers/LoginIndexController.php");
    exit();
}

$fb = isset($_SESSION['edit_feedback']) ? $_SESSION['edit_feedback'] : null;
if (!$fb) {
    die("Feedback not found!");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Feedback - TurfGo</title>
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
                <div class="topbar-title">Edit Session Feedback</div>
                <div class="topbar-user">
                    <span class="role-badge"><?php echo htmlspecialchars(ucfirst($_SESSION['user_role'])); ?></span>
                    <span><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                    <div class="avatar">SZ</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Update Feedback #<?php echo (int)$fb['id']; ?></h1>
                </div>
                <section class="card card-narrow">
                    <form action="../controllers/FeedbackUpdateController.php" method="POST" novalidate>
                        <input type="hidden" name="id" value="<?php echo (int)$fb['id']; ?>">

                        <div class="form-group">
                            <label for="user_name">User Name</label>
                            <input type="text" id="user_name" name="user_name" value="<?php echo htmlspecialchars($fb['user_name']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating</label>
                            <select id="rating" name="rating">
                                <option value="excellent" <?php if ($fb['rating'] === "excellent") echo "selected"; ?>>Excellent</option>
                                <option value="good" <?php if ($fb['rating'] === "good") echo "selected"; ?>>Good</option>
                                <option value="needs_improvement" <?php if ($fb['rating'] === "needs_improvement") echo "selected"; ?>>Needs Improvement</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="comment">Comment</label>
                            <textarea id="comment" name="comment" rows="3"><?php echo htmlspecialchars($fb['comment']); ?></textarea>
                        </div>
                        <div class="form-group">
                            <input type="submit" value="Update Feedback" class="btn btn-block">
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
