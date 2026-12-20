<?php
// confirm page theke Yes chaple ekhane ashe
include_once "../model/playerModel.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../view/view-players.php");
    exit();
}

$id = (int) $_POST["id"];
$player = getPlayerById($id);

$success = false;
if ($player && deletePlayer($id)) { // model diye delete
    $success = true;
}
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
        <?php if (!$player) { ?>
            <div class="alert alert-error">Player not found. Maybe already deleted.</div>
        <?php } else if ($success) { ?>
            <div class="alert alert-success">Player deleted successfully.</div>
        <?php } else { ?>
            <div class="alert alert-error">Delete failed. Please try again.</div>
        <?php } ?>
        <p><a href="../view/view-players.php" class="btn">Back to Player List</a></p>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
