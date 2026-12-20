<?php
include_once "../model/playerModel.php"; // view: form dekhai, data model theke ashe

// edit link theke id ashe
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // (int) diye number banai, ulta-palta data jeno na ashe

$player = getPlayerById($id);

if (!$player) {
    echo "Player not found. <a href='view-players.php'>Back to player list</a><br><br>&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA";
    exit();
}

$name = $player["name"];
$email = $player["email"];
$phone = $player["phone"];
$sport = $player["sport"];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Player - TurfGo</title>
    <link rel="stylesheet" href="../../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Edit Player</h1>

            <section class="card">
                <!-- value te old data bosano ache -->
                <form action="../controller/editPlayerController.php" method="POST">
                    <!-- hidden id, update er somoy lagbe -->
                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>">
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="tel" name="phone" value="<?php echo htmlspecialchars($phone); ?>">
                    </div>

                    <div class="form-group">
                        <label>Preferred Sport</label>
                        <select name="sport">
                            <option value="">-- Select a Sport --</option>
                            <option value="Football" <?php if ($sport == "Football") echo "selected"; ?>>Football</option>
                            <option value="Cricket" <?php if ($sport == "Cricket") echo "selected"; ?>>Cricket</option>
                            <option value="Badminton" <?php if ($sport == "Badminton") echo "selected"; ?>>Badminton</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-block">Update Player</button>
                </form>
            </section>
            <p><a href="view-players.php">Back to Player List</a></p>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
