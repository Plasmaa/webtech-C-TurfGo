<?php
require_once(__DIR__ . "/../models/Feedback.php");

session_start();
$_SESSION['feedbackErrMsg'] = "";
$_SESSION['feedbackSuccess'] = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {
    $rating = isset($_POST['rating']) ? trim($_POST['rating']) : "";
    $comment = isset($_POST['feedback']) ? trim($_POST['feedback']) : "";
    $userName = isset($_SESSION['last_user_name']) && $_SESSION['last_user_name'] !== "" ? $_SESSION['last_user_name'] : "Guest";

    $allowedRatings = array("excellent", "good", "needs_improvement");

    if (empty($rating) || !in_array($rating, $allowedRatings)) {
        $_SESSION['feedbackErrMsg'] = "Please select a valid session rating.";
    } else if ($rating === "needs_improvement" && strlen($comment) < 10) {
        $_SESSION['feedbackErrMsg'] = "Please write at least 10 characters explaining what to improve.";
    } else if (strlen($comment) > 300) {
        $_SESSION['feedbackErrMsg'] = "Feedback cannot exceed 300 characters.";
    } else {
        $saved = insertFeedback($userName, $rating, $comment);
        if ($saved) {
            $_SESSION['feedbackSuccess'] = "Thank you! Your feedback has been saved to the database.";
        } else {
            $_SESSION['feedbackErrMsg'] = "Failed to save feedback. Please try again.";
        }
    }
} else {
    $_SESSION['feedbackErrMsg'] = "Invalid request method.";
}

header("Location: LogoutIndexController.php");
exit();
?>
