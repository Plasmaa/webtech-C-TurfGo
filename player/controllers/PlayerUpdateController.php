<?php
// controller: edit form er data validation kore model diye update kori
require_once(__DIR__ . "/../models/Player.php");

session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: PlayerListIndexController.php");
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
    $result = update($id, $name, $email, $phone, $sport); // model diye update
    if ($result === true) {
        $success = true;
    } else if ($result == 1062) {
        // email ta onno keu use kore felse
        $errors[] = "This email is already registered. Please use another email.";
    } else {
        $errors[] = "Update failed. Please try again.";
    }
}
if ($success) {
    $_SESSION['success'] = "Player updated successfully.";
    $_SESSION['errors'] = array();
    header("Location: PlayerListIndexController.php");
} else {
    $_SESSION['errors'] = $errors;
    header("Location: PlayerEditIndexController.php?id=" . $id);
}
exit();
?>
