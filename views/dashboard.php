<?php
session_start();

if (!isset($_SESSION['user_name'])) {
    header("Location: ../controllers/LoginIndexController.php");
    exit();
}

$users = isset($_SESSION['users']) ? $_SESSION['users'] : array();
$feedbacks = isset($_SESSION['feedbacks']) ? $_SESSION['feedbacks'] : array();

$dashMsg = isset($_SESSION['dashMsg']) ? $_SESSION['dashMsg'] : "";
$dashErr = isset($_SESSION['dashErr']) ? $_SESSION['dashErr'] : "";
unset($_SESSION['dashMsg'], $_SESSION['dashErr']);

$userName = $_SESSION['user_name'];
$userRole = isset($_SESSION['user_role']) ? $_SESSION['user_role'] : "player";
$portalLink = "../player/dashboard.html";
if ($userRole === "manager") {
    $portalLink = "../manager/dashboard.html";
} else if ($userRole === "admin") {
    $portalLink = "../admin/dashboard.html";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>MVC Dashboard (CRUD) - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="app">
        <aside class="sidebar">
            <div class="sidebar-logo">⚽ TurfGo</div>
            <nav>
                <a href="../controllers/HomeIndexController.php">Home</a>
                <a href="../controllers/DashboardIndexController.php" class="active">Dashboard (CRUD)</a>
                <a href="../controllers/RegisterIndexController.php">Add User</a>
                <a href="<?php echo $portalLink; ?>">Open <?php echo ucfirst($userRole); ?> Portal</a>
                <a href="../controllers/LogoutController.php">Logout</a>
            </nav>
        </aside>
        <div class="main">
            <header class="topbar">
                <div class="topbar-title">⚽ TurfGo - Account &amp; Feedback CRUD Dashboard</div>
                <div class="topbar-user">
                    <span class="role-badge"><?php echo htmlspecialchars(ucfirst($userRole)); ?></span>
                    <span><?php echo htmlspecialchars($userName); ?></span>
                    <div class="avatar">SZ</div>
                </div>
            </header>
            <main class="content">
                <div class="page-header">
                    <h1>Welcome, <?php echo htmlspecialchars($userName); ?></h1>
                    <a href="<?php echo $portalLink; ?>" class="btn">Go to <?php echo ucfirst($userRole); ?> Portal &rarr;</a>
                </div>

                <?php if ($dashMsg !== "") { ?>
                    <div class="alert alert-success"><?php echo htmlspecialchars($dashMsg); ?></div>
                <?php } ?>
                <?php if ($dashErr !== "") { ?>
                    <div class="alert alert-error"><?php echo htmlspecialchars($dashErr); ?></div>
                <?php } ?>

                <section class="card">
                    <div class="page-header">
                        <h3 class="card-title">Registered Users (Table 1: users)</h3>
                        <a href="../controllers/RegisterIndexController.php" class="btn btn-sm">+ Add New User</a>
                    </div>
                    <?php if (empty($users)) { ?>
                        <p>No users registered yet.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Sport</th>
                                    <th>Role</th>
                                    <th>Team</th>
                                    <th>Promo</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $u) { ?>
                                    <tr>
                                        <td><?php echo (int)$u['id']; ?></td>
                                        <td><?php echo htmlspecialchars($u['name']); ?></td>
                                        <td><?php echo htmlspecialchars($u['email']); ?></td>
                                        <td><?php echo htmlspecialchars($u['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($u['sport']); ?></td>
                                        <td><?php echo htmlspecialchars($u['role']); ?></td>
                                        <td><?php echo htmlspecialchars($u['team_name']); ?></td>
                                        <td><?php echo htmlspecialchars($u['promo_code']); ?></td>
                                        <td>
                                            <a href="../controllers/UserEditIndexController.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="../controllers/UserDeleteController.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </section>

                <section class="card">
                    <div class="page-header">
                        <h3 class="card-title">Session Feedbacks (Table 2: feedbacks)</h3>
                        <a href="../controllers/LogoutIndexController.php" class="btn btn-sm">+ Add Feedback</a>
                    </div>
                    <?php if (empty($feedbacks)) { ?>
                        <p>No feedback records found yet.</p>
                    <?php } else { ?>
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>User</th>
                                    <th>Rating</th>
                                    <th>Comment</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($feedbacks as $fb) { ?>
                                    <tr>
                                        <td><?php echo (int)$fb['id']; ?></td>
                                        <td><?php echo htmlspecialchars($fb['user_name']); ?></td>
                                        <td><?php echo htmlspecialchars($fb['rating']); ?></td>
                                        <td><?php echo htmlspecialchars($fb['comment']); ?></td>
                                        <td><?php echo htmlspecialchars($fb['created_at']); ?></td>
                                        <td>
                                            <a href="../controllers/FeedbackEditIndexController.php?id=<?php echo (int)$fb['id']; ?>" class="btn btn-sm">Edit</a>
                                            <a href="../controllers/FeedbackDeleteController.php?id=<?php echo (int)$fb['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this feedback?');">Delete</a>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    <?php } ?>
                </section>

                <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
            </main>
        </div>
    </div>
</body>

</html>
