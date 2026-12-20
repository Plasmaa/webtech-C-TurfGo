<?php
// player delete korar age confirm
include_once "../model/playerModel.php";

$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // kon player ta, id diye bujhbo

$player = getPlayerById($id); // kon ta delete hobe age dekhai

$notFound = !$player;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Player - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Delete Player</h1>

        <?php if ($notFound) { ?>
            <div class="alert alert-error">Player not found. Maybe already deleted.</div>
            <p><a href="view-players.php" class="btn">Back to Player List</a></p>
        <?php } else { ?>
            <section class="card">
                <p>Are you sure you want to delete this player?</p>
                <p>
                    <b><?php echo htmlspecialchars($player["name"]); ?></b><br>
                    <?php echo htmlspecialchars($player["email"]); ?>
                </p>
                <!-- age confirm, vul kore delete jeno na hoy -->
                <form action="../controller/deletePlayerController.php" method="POST">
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
