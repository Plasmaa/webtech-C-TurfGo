<?php
require_once(__DIR__ . "/../models/Turf.php");

session_start();
$_SESSION['adminMsg'] = "";
$_SESSION['adminErr'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $location = isset($_POST['location']) ? trim($_POST['location']) : "";
    $price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : "active";

    if (strlen($name) < 3) {
        $_SESSION['adminErr'] = "Turf name must be at least 3 characters.";
    } else if (empty($location)) {
        $_SESSION['adminErr'] = "Please enter the turf location.";
    } else if ($price < 100) {
        $_SESSION['adminErr'] = "Hourly rate must be at least 100 BDT.";
    } else if ($status !== "active" && $status !== "inactive") {
        $_SESSION['adminErr'] = "Invalid turf status.";
    } else {
        if (insertTurf($name, $location, $price, $status)) {
            $_SESSION['adminMsg'] = "Turf added successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to add turf.";
        }
    }
} else if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === "toggle") {
        if (toggleTurfStatus($id)) {
            $_SESSION['adminMsg'] = "Turf status updated!";
        } else {
            $_SESSION['adminErr'] = "Failed to update turf status.";
        }
    } else if ($action === "delete") {
        if (deleteTurf($id)) {
            $_SESSION['adminMsg'] = "Turf deleted successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to delete turf.";
        }
    }
}

header("Location: TurfPricingIndexController.php");
exit();
?>
