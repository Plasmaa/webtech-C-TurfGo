<?php
include "db.php"; // connection

// edit link theke id ashe
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0; // (int) diye number banai, ulta-palta data jeno na ashe
if (isset($_POST["id"])) {
    $id = (int) $_POST["id"];
}

// age old data load kori, WHERE id diye sudhu ei player
$sql = "SELECT * FROM players WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$player = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$player) {
    echo "Player not found. <a href='view-players.php'>Back to player list</a><br><br>&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA";
    exit();
}

$name = $player["name"];
$email = $player["email"];
$phone = $player["phone"];
$sport = $player["sport"];

$errors = array();
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $sport = $_POST["sport"];

    // validation gula registration er motoi rakhsi
    if ($name == "" || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        $errors[] = "Name must contain only letters and spaces.";
    }

    if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
        $errors[] = "Please enter a valid email address (name@domain.com).";
    }

    if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
        $errors[] = "Phone must be 11 digits starting with 01.";
    }

    $sports = array("Football", "Cricket", "Badminton");
    if (!in_array($sport, $sports)) {
        $errors[] = "Please select your preferred sport.";
    }

    if (count($errors) == 0) {
        // update query, password ekhan theke change hobe na
        // WHERE id na dile sob row change hoye jabe
        $sql = "UPDATE players SET name = ?, email = ?, phone = ?, sport = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $sport, $id);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
        } else if (mysqli_errno($conn) == 1062) {
            // email ta onno keu use kore felse
            $errors[] = "This email is already registered. Please use another email.";
        } else {
            $errors[] = "Update failed. Please try again.";
        }
        mysqli_stmt_close($stmt);
    }
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Player - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <h1>Edit Player</h1>

        <?php if ($success) { ?>
            <div class="alert alert-success">Player updated successfully.</div>
            <p><a href="view-players.php" class="btn">Back to Player List</a></p>
        <?php } else { ?>
            <?php if (count($errors) > 0) { ?>
                <div class="alert alert-error">
                    <b>Please fix these errors:</b>
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <section class="card">
                <!-- value te old data bosano ache -->
                <form action="edit-player.php" method="POST">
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
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
