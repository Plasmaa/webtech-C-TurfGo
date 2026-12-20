<?php
// controller: edit form er data validation kore model diye update kori
include_once "../model/playerModel.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../view/view-players.php");
    exit();
}

$id = (int) $_POST["id"]; // hidden field theke id ashe
$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$phone = trim($_POST["phone"]);
$sport = $_POST["sport"];

$errors = array(); // vul gula ekhane joma hobe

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

$success = false;
if (count($errors) == 0) {
    $result = updatePlayer($id, $name, $email, $phone, $sport); // model diye update
    if ($result === true) {
        $success = true;
    } else if ($result == 1062) {
        // email ta onno keu use kore felse
        $errors[] = "This email is already registered. Please use another email.";
    } else {
        $errors[] = "Update failed. Please try again.";
    }
}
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
        <?php if ($success) { ?>
            <div class="alert alert-success">Player updated successfully.</div>
            <p><a href="../view/view-players.php" class="btn">Back to Player List</a></p>
        <?php } else { ?>
            <div class="alert alert-error">
                <b>Please fix these errors:</b>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            </div>
            <p><a href="../view/edit-player.php?id=<?php echo $id; ?>" class="btn">Back to Edit Form</a></p>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
