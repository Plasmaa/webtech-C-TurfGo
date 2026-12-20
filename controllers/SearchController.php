<?php
session_start();
$_SESSION['searchErrMsg'] = "";
$_SESSION['searchResult'] = "";

if ($_SERVER['REQUEST_METHOD'] === "GET") {
    $location = isset($_GET['location']) ? htmlspecialchars(trim($_GET['location'])) : "";
    $sport = isset($_GET['sport']) ? htmlspecialchars(trim($_GET['sport'])) : "";
    $date = isset($_GET['date']) ? htmlspecialchars(trim($_GET['date'])) : "";
    $timeSlot = isset($_GET['time_slot']) ? htmlspecialchars(trim($_GET['time_slot'])) : "";

    $today = date("Y-m-d");
    $allowedLocations = array("all", "mirpur", "banani", "uttara");
    $allowedSports = array("football", "cricket");

    if (empty($location) || !in_array($location, $allowedLocations)) {
        $_SESSION['searchErrMsg'] = "Please select a valid location.";
    } else if (empty($sport) || !in_array($sport, $allowedSports)) {
        $_SESSION['searchErrMsg'] = "Please select a valid sport type.";
    } else if (empty($date) || $date < $today) {
        $_SESSION['searchErrMsg'] = "Please choose today or a future date.";
    } else {
        $turfNames = array(
            "mirpur" => "Green Field (Mirpur, Dhaka) - 1,200 BDT/hr",
            "banani" => "Victory Turf (Banani, Dhaka) - 1,000 BDT/hr",
            "uttara" => "Play Arena (Uttara, Dhaka) - 1,500 BDT/hr",
            "all" => "Green Field (Mirpur), Victory Turf (Banani), Play Arena (Uttara)"
        );
        $slotText = !empty($timeSlot) ? $timeSlot : "Any Time Slot";
        $_SESSION['searchResult'] = "Available (" . ucfirst($sport) . " on " . $date . ", " . $slotText . "): " . $turfNames[$location];
    }
} else {
    $_SESSION['searchErrMsg'] = "Invalid search request.";
}

header("Location: HomeIndexController.php");
exit();
?>
