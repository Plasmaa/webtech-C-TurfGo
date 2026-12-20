<?php
session_start();
$logoutMsg = isset($_SESSION['logoutMsg']) ? $_SESSION['logoutMsg'] : "You have been safely logged out of your TurfGo session.";
$fbErr = isset($_SESSION['feedbackErrMsg']) ? $_SESSION['feedbackErrMsg'] : "";
$fbOk = isset($_SESSION['feedbackSuccess']) ? $_SESSION['feedbackSuccess'] : "";
unset($_SESSION['feedbackErrMsg'], $_SESSION['feedbackSuccess']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Logout - TurfGo</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-box">
            <div class="auth-logo">⚽ TurfGo</div>
            <div class="auth-sub">Book your turf, hassle free.</div>
            <div class="alert alert-success">
                <strong>Logged Out Successfully</strong>
                <p><?php echo htmlspecialchars($logoutMsg); ?></p>
            </div>
            <?php if ($fbErr !== "") { ?>
                <div id="feedbackMsg" class="alert alert-error"><?php echo htmlspecialchars($fbErr); ?></div>
            <?php } else if ($fbOk !== "") { ?>
                <div id="feedbackMsg" class="alert alert-success"><?php echo htmlspecialchars($fbOk); ?></div>
            <?php } else { ?>
                <div id="feedbackMsg" class="alert" hidden></div>
            <?php } ?>
            <form id="feedbackForm" action="../controllers/FeedbackController.php" method="POST" novalidate>
                <div class="form-group">
                    <label>How was your TurfGo session?</label>
                    <label for="rating_excellent">
                        <input type="radio" id="rating_excellent" name="rating" value="excellent" checked> Excellent
                    </label>
                    <label for="rating_good">
                        <input type="radio" id="rating_good" name="rating" value="good"> Good
                    </label>
                    <label for="rating_improve">
                        <input type="radio" id="rating_improve" name="rating" value="needs_improvement"> Needs
                        Improvement
                    </label>
                </div>
                <div class="form-group">
                    <label for="feedback">Feedback or Suggestions</label>
                    <textarea id="feedback" name="feedback" rows="3" cols="36"
                        placeholder="Share your booking or turf experience (optional)..."></textarea>
                    <div class="field-hint" id="feedbackCount">0 / 300 characters</div>
                </div>
                <div class="form-group">
                    <input type="submit" value="Submit Feedback" class="btn btn-block">
                </div>
            </form>
            <div class="auth-footer">
                <p><a href="../controllers/LoginIndexController.php">Click here to Login again</a></p>
                <p><a href="../controllers/HomeIndexController.php">Return to Homepage</a></p>
                <p><a href="../controllers/RegisterIndexController.php">Register</a></p>
            </div>
            <footer class="empty-state">&copy; 2026 TurfGo | Developed by Shaikh Zarif Shahriar</footer>
        </div>
    </div>
    <script src="../js/public-forms.js"></script>
</body>

</html>
