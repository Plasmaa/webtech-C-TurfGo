<?php
require_once(__DIR__ . "/../models/Turf.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $location = isset($_POST['location']) ? trim($_POST['location']) : "";
    $price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : "active";

    if ($id <= 0 || strlen($name) < 3) {
        $_SESSION['adminErr'] = "Turf name must be at least 3 characters.";
    } else if (empty($location)) {
        $_SESSION['adminErr'] = "Please enter the turf location.";
    } else if ($price < 100) {
        $_SESSION['adminErr'] = "Hourly rate must be at least 100 BDT.";
    } else if ($status !== "active" && $status !== "inactive") {
        $_SESSION['adminErr'] = "Invalid turf status.";
    } else {
        if (updateTurf($id, $name, $location, $price, $status)) {
            $_SESSION['adminMsg'] = "Turf updated successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to update turf.";
        }
    }
}

header("Location: TurfPricingIndexController.php");
exit();
?>
