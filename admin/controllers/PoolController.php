<?php
require_once(__DIR__ . "/../models/Pool.php");

session_start();
$_SESSION['adminMsg'] = "";
$_SESSION['adminErr'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $name = isset($_POST['name']) ? trim($_POST['name']) : "";
    $location = isset($_POST['location']) ? trim($_POST['location']) : "";
    $poolType = isset($_POST['type']) ? trim($_POST['type']) : "";
    $price = isset($_POST['price']) ? (int)$_POST['price'] : 0;
    $capacity = isset($_POST['capacity']) ? (int)$_POST['capacity'] : 0;
    $openTime = isset($_POST['open_time']) ? trim($_POST['open_time']) : "";
    $closeTime = isset($_POST['close_time']) ? trim($_POST['close_time']) : "";
    $lifeguard = isset($_POST['lifeguard']) ? trim($_POST['lifeguard']) : "yes";
    $status = isset($_POST['status']) ? trim($_POST['status']) : "active";

    $allowedTypes = array("indoor", "outdoor", "olympic", "kids");

    if (strlen($name) < 3) {
        $_SESSION['adminErr'] = "Pool name must be at least 3 characters.";
    } else if (empty($location)) {
        $_SESSION['adminErr'] = "Please enter the pool location.";
    } else if (!in_array($poolType, $allowedTypes)) {
        $_SESSION['adminErr'] = "Invalid pool type.";
    } else if ($price < 100) {
        $_SESSION['adminErr'] = "Hourly rate must be at least 100 BDT.";
    } else if ($capacity < 1) {
        $_SESSION['adminErr'] = "Capacity must be at least 1 swimmer.";
    } else if (empty($openTime) || empty($closeTime) || $closeTime <= $openTime) {
        $_SESSION['adminErr'] = "Closing time must be later than opening time.";
    } else {
        if (insertPool($name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status)) {
            $_SESSION['adminMsg'] = "Swimming pool added successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to add swimming pool.";
        }
    }
} else if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $id = (int)$_GET['id'];

    if ($action === "toggle") {
        if (togglePoolStatus($id)) {
            $_SESSION['adminMsg'] = "Pool status updated!";
        } else {
            $_SESSION['adminErr'] = "Failed to update pool status.";
        }
    } else if ($action === "delete") {
        if (deletePool($id)) {
            $_SESSION['adminMsg'] = "Swimming pool deleted successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to delete swimming pool.";
        }
    }
}

header("Location: PoolIndexController.php");
exit();
?>
