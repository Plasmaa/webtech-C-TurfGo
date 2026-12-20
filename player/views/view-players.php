<?php
session_start();
// data IndexController session e rekhe dise, view sudhu dekhai
if (!isset($_SESSION['players'])) {
    header("Location: ../controllers/PlayerListIndexController.php");
    exit();
}
$rows = $_SESSION['players'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>All Players - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 900px; margin: 40px auto;">
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

        <h1>All Players</h1>
        <p>
            <a href="../controllers/RegistrationIndexController.php" class="btn">Add New Player</a>
            <a href="../controllers/DashboardIndexController.php" class="btn btn-outline">Back to Dashboard</a>
        </p>

        <section class="card">
            <?php if (count($rows) == 0) { ?>
                <p>No players found. Register a player first.</p>
            <?php } else { ?>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Sport</th>
                            <th>Registered At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row) { // ekta ekta row print kori ?>
                            <tr>
                                <td><?php echo $row["id"]; ?></td>
                                <td><?php echo htmlspecialchars($row["name"]); ?></td>
                                <td><?php echo htmlspecialchars($row["email"]); ?></td>
                                <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                                <td><?php echo htmlspecialchars($row["sport"]); ?></td>
                                <td><?php echo $row["created_at"]; ?></td>
                                <td>
                                    <!-- edit/delete e id pathai, oi row tai khulbe -->
                                    <a href="../controllers/PlayerEditIndexController.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm">Edit</a>
                                    <a href="../controllers/PlayerDeleteIndexController.php?id=<?php echo $row["id"]; ?>" class="btn btn-sm btn-danger">Delete</a>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </section>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
