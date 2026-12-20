<?php
// this file receives data from registration.html form
include "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registration.html");
    exit();
}

$name = trim($_POST["name"]);
$email = trim($_POST["email"]);
$phone = trim($_POST["phone"]);
$password = $_POST["password"];
$confirm = $_POST["confirm_password"];
$sport = $_POST["sport"];

$errors = array();

// php validation (same rules as javascript validation)
if ($name == "" || !preg_match("/^[A-Za-z\s]+$/", $name)) {
    $errors[] = "Name must contain only letters and spaces.";
}

if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
    $errors[] = "Please enter a valid email address (name@domain.com).";
}

if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
    $errors[] = "Phone must be 11 digits starting with 01.";
}

if (!preg_match("/^(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
    $errors[] = "Password must be at least 8 characters with 1 uppercase letter and 1 number.";
}

if ($confirm == "" || $confirm != $password) {
    $errors[] = "Passwords do not match.";
}

$sports = array("Football", "Cricket", "Badminton");
if (!in_array($sport, $sports)) {
    $errors[] = "Please select your preferred sport.";
}

$success = false;
if (count($errors) == 0) {
    // hash password before saving, never save plain password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO players (name, email, phone, password, sport) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $hashed, $sport);

    if (mysqli_stmt_execute($stmt)) {
        $success = true;
    } else if (mysqli_errno($conn) == 1062) {
        // 1062 = duplicate entry, email already used
        $errors[] = "This email is already registered. Please login or use another email.";
    } else {
        $errors[] = "Registration failed. Please try again.";
    }
    mysqli_stmt_close($stmt);
}
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Player Registration - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body class="theme-player">
    <main class="content" style="max-width: 600px; margin: 40px auto;">
        <?php if ($success) { ?>
            <div class="alert alert-success">
                Registration successful! Welcome to TurfGo, <?php echo htmlspecialchars($name); ?>.
            </div>
            <p>
                <a href="dashboard.html" class="btn">Go to Dashboard</a>
                <a href="view-players.php" class="btn btn-outline">View Players</a>
            </p>
        <?php } else { ?>
            <div class="alert alert-error">
                <b>Please fix these errors:</b>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?php echo htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            </div>
            <p><a href="registration.html" class="btn">Back to Registration</a></p>
        <?php } ?>
        <footer class="empty-state">&copy; 2026 TurfGo - Player Portal | Player part by JISAN AL BANNA</footer>
    </main>
</body>

</html>
