<?php
require_once(__DIR__ . "/../models/Pool.php");

session_start();

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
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

    if ($id <= 0 || strlen($name) < 3) {
        $_SESSION['adminErr'] = "Pool name must be at least 3 characters.";
    } else if (empty($location)) {
        $_SESSION['adminErr'] = "Please enter the pool location.";
    } else if (!in_array($poolType, $allowedTypes)) {
        $_SESSION['adminErr'] = "Invalid pool type.";
    } else if ($price < 100 || $capacity < 1 || $closeTime <= $openTime) {
        $_SESSION['adminErr'] = "Check price, capacity, and opening/closing times.";
    } else {
        if (updatePool($id, $name, $location, $poolType, $price, $capacity, $openTime, $closeTime, $lifeguard, $status)) {
            $_SESSION['adminMsg'] = "Swimming pool updated successfully!";
        } else {
            $_SESSION['adminErr'] = "Failed to update swimming pool.";
        }
    }
}

header("Location: PoolIndexController.php");
exit();
?>
