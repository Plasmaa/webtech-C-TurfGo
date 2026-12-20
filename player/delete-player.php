<?php
// player delete korar age confirm
include "db.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // kon player ta, id diye bujhbo
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
}

// confirm page e dekhanor jonno data
$sql = "SELECT * FROM players WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$player = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

$success = false;
$notFound = false;

if (!$player) {
    $notFound = true;
} else if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // delete button chaple ekhane delete hobe
    // WHERE id, sudhu ei player tai
    $sql = "DELETE FROM players WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    if (mysqli_stmt_execute($stmt)) {
        $success = true;
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Player - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Delete Player</h1>

        <?php if ($notFound) { ?>
            <div class="alert alert-error">Player not found. Maybe already deleted.</div>
            <p><a href="view-players.php" class="btn">Back to Player List</a></p>
        <?php } else if ($success) { ?>
            <div class="alert alert-success">Player deleted successfully.</div>
            <p><a href="view-players.php" class="btn">Back to Player List</a></p>
        <?php } else { ?>
            <section class="card">
                <p>Are you sure you want to delete this player?</p>
                <p>
                    <b><?php echo htmlspecialchars($player["name"]); ?></b><br>
                    <?php echo htmlspecialchars($player["email"]); ?>
                </p>
                <!-- age confirm, vul kore delete jeno na hoy -->
                <form action="delete-player.php" method="POST">
                    <input type="hidden" name="id" value="<?php echo $id; ?>">
                    <button type="submit" class="btn btn-danger">Yes, Delete</button>
                    <a href="view-players.php" class="btn btn-outline">Cancel</a>
                </form>
            </section>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
