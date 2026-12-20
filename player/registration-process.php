<?php
// registration form er data ekhane ashe
include "db.php"; // connection ta ekhan theke ani

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: registration.html");
    exit();
}

// form er data $_POST diye nei
$name = trim($_POST["name"]); // trim diye age-picher faka space bad
$email = trim($_POST["email"]);
$phone = trim($_POST["phone"]);
$password = $_POST["password"];
$confirm = $_POST["confirm_password"];
$sport = $_POST["sport"];

$errors = array(); // vul gula ekhane joma hobe

// php validation, js off thakleo check hobe
// name e sudhu letter ar space
if ($name == "" || !preg_match("/^[A-Za-z\s]+$/", $name)) {
    $errors[] = "Name must contain only letters and spaces.";
}

// email format thik ache kina
if (!preg_match("/^[^\s@]+@[^\s@]+\.[^\s@]+$/", $email)) {
    $errors[] = "Please enter a valid email address (name@domain.com).";
}

// 01 diye suru, mot 11 digit
if (!preg_match("/^01[3-9]\d{8}$/", $phone)) {
    $errors[] = "Phone must be 11 digits starting with 01.";
}

// kompokkhe 8, boro hater 1ta, number 1ta
if (!preg_match("/^(?=.*[A-Z])(?=.*\d).{8,}$/", $password)) {
    $errors[] = "Password must be at least 8 characters with 1 uppercase letter and 1 number.";
}

// duita password mile kina
if ($confirm == "" || $confirm != $password) {
    $errors[] = "Passwords do not match.";
}

$sports = array("Football", "Cricket", "Badminton");
if (!in_array($sport, $sports)) { // list er baire sport hobe na
    $errors[] = "Please select your preferred sport.";
}

$success = false;
if (count($errors) == 0) { // error na thaklei save hobe
    // plain password save kori na, hash kore rakhi
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // ? diye jayga rakhi, pore value bosbe
    $sql = "INSERT INTO players (name, email, phone, password, sport) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    // bind_param e data bosai, tai injection hobe na
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $hashed, $sport);

    if (mysqli_stmt_execute($stmt)) { // ekhon query ta run hobe
        $success = true;
    } else if (mysqli_errno($conn) == 1062) {
        // 1062 mane duplicate email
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
                Registration successful! Welcome to TurfGo, <?php echo htmlspecialchars($name); // htmlspecialchars diye output safe rakhi ?>.
            </div>
            <p>
                <a href="dashboard.html" class="btn">Go to Dashboard</a>
                <a href="view-players.php" class="btn btn-outline">View Players</a>
            </p>
        <?php } else { ?>
            <div class="alert alert-error">
                <b>Please fix these errors:</b>
                <ul>
                    <?php foreach ($errors as $error) { // vul gula ekta ekta kore dekhai ?>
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
