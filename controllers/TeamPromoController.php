<?php
session_start();
$_SESSION['teamErrMsg'] = "";
$_SESSION['teamSuccess'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $teamName = isset($_POST['team_name']) ? trim($_POST['team_name']) : "";
    $teamSize = isset($_POST['team_size']) ? trim($_POST['team_size']) : "";
    $promoCode = isset($_POST['promo_code']) ? strtoupper(trim($_POST['promo_code'])) : "";

    $allowedSizes = array("5-a-side", "7-a-side", "11-a-side");
    $validPromos = array("TURF10", "NEWPLAYER", "CAPTAIN20");

    if (empty($teamName) && empty($promoCode)) {
        $_SESSION['teamErrMsg'] = "Enter a team name or a promo/referral code.";
    } else if (!empty($teamName) && !preg_match("/^[A-Za-z0-9\s-]{3,30}$/", $teamName)) {
        $_SESSION['teamErrMsg'] = "Team name must be 3 to 30 letters, numbers, spaces, or hyphens.";
    } else if (!empty($teamName) && !in_array($teamSize, $allowedSizes)) {
        $_SESSION['teamErrMsg'] = "Please select a valid squad size.";
    } else if (!empty($promoCode) && !in_array($promoCode, $validPromos) && !preg_match("/^REF-[A-Z0-9]{4,8}$/", $promoCode)) {
        $_SESSION['teamErrMsg'] = "Use TURF10, NEWPLAYER, CAPTAIN20, or REF-XXXX.";
    } else {
        $_SESSION['applied_team_name'] = $teamName;
        $_SESSION['applied_team_size'] = !empty($teamName) ? $teamSize : "";
        $_SESSION['applied_promo_code'] = $promoCode;
        $_SESSION['teamSuccess'] = "Team / promo applied! Now complete Step 1 to save your account.";
    }
} else {
    $_SESSION['teamErrMsg'] = "Invalid request method.";
}

header("Location: RegisterIndexController.php");
exit();
?>
