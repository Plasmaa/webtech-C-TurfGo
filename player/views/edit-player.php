<?php
session_start();
// old data IndexController session e dise
if (!isset($_SESSION['player'])) {
    header("Location: ../controllers/PlayerListIndexController.php");
    exit();
}
$player = $_SESSION['player'];
$id = $player["id"];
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
        <?php if (isset($_SESSION['success']) && $_SESSION['success'] != "") { ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); $_SESSION['success'] = ""; ?></div>
        <?php } ?>
        <?php if (isset($_SESSION['errors']) && count($_SESSION['errors']) > 0) { ?>
            <div class="alert alert-error"><b>Please fix these errors:</b>
                <ul><?php foreach ($_SESSION['errors'] as $error) { // vul gula session theke dekhai ?>
                    <li><?php echo htmlspecialchars($error); ?></li><?php } ?></ul>
            </div>
        <?php $_SESSION['errors'] = array(); } ?>

        <h1>Edit Player</h1>

            <section class="card">
                <!-- value te old data bosano ache -->
                <form action="../controllers/PlayerUpdateController.php" method="POST">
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
            <p><a href="../controllers/PlayerListIndexController.php">Back to Player List</a></p>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
