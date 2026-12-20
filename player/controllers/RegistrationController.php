<?php
// controller: form er data nei, validation kori, model ke save korte boli
require_once(__DIR__ . "/../models/Player.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: RegistrationIndexController.php");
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
    $result = save($name, $email, $phone, $hashed, $sport); // model diye save
    if ($result === true) {
        $success = true;
    } else if ($result == 1062) {
        // 1062 mane duplicate email
        $errors[] = "This email is already registered. Please login or use another email.";
    } else {
        $errors[] = "Registration failed. Please try again.";
    }
}
// kaj sesh, message session e rekhe list page e pathai (sample er moto redirect)
if ($success) {
    $_SESSION['success'] = "Registration successful! Welcome to TurfGo, " . $name . ".";
    $_SESSION['errors'] = array();
    header("Location: PlayerListIndexController.php");
} else {
    $_SESSION['errors'] = $errors;
    header("Location: RegistrationIndexController.php");
}
exit();
?>
