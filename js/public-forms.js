// Simple JS validation + DOM manipulation for views (submits to PHP controllers when valid)
document.addEventListener("DOMContentLoaded", function () {
    function showMsg(el, text) {
        el.className = "alert alert-error";
        el.textContent = text;
        el.hidden = false;
    }

    function clearErrors() {
        document.querySelectorAll(".input-error").forEach(function (n) { n.classList.remove("input-error"); });
    }

    function markBad(e, el, msgBox, text) {
        e.preventDefault();
        clearErrors();
        if (el) { el.classList.add("input-error"); el.focus(); }
        showMsg(msgBox, text);
        return false;
    }

    function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); }
    function isPhone(v) { return /^01[3-9]\d{8}$/.test(v.trim()); }

    // 1. views/home.php - Turf Search Form
    var searchForm = document.getElementById("turfSearchForm");
    if (searchForm) {
        var sDate = document.getElementById("search_date");
        var sMsg = document.getElementById("searchMsg");
        var today = new Date().toISOString().split("T")[0];
        sDate.min = today;
        if (!sDate.value || sDate.value < today) sDate.value = today;

        searchForm.addEventListener("submit", function (e) {
            var loc = document.getElementById("search_location");
            if (!loc.value) return markBad(e, loc, sMsg, "Please select a location.");
            if (!sDate.value || sDate.value < today) return markBad(e, sDate, sMsg, "Choose today or a future date.");
        });

        searchForm.addEventListener("reset", function () {
            setTimeout(function () { clearErrors(); sDate.value = today; sMsg.hidden = true; }, 0);
        });
    }

    // 2. views/login.php - Login Form
    var loginForm = document.getElementById("loginForm");
    if (loginForm) {
        var lEmail = document.getElementById("email");
        var lPass = document.getElementById("password");
        var lMsg = document.getElementById("loginMsg");
        var toggleBtn = document.getElementById("togglePassword");

        toggleBtn.addEventListener("click", function () {
            lPass.type = lPass.type === "password" ? "text" : "password";
            toggleBtn.textContent = lPass.type === "password" ? "Show Password" : "Hide Password";
        });

        loginForm.addEventListener("submit", function (e) {
            if (!isEmail(lEmail.value)) return markBad(e, lEmail, lMsg, "Enter a valid email address.");
            if (lPass.value.length < 6) return markBad(e, lPass, lMsg, "Password must be at least 6 characters.");
        });

        loginForm.addEventListener("reset", function () {
            setTimeout(function () { clearErrors(); lMsg.hidden = true; }, 0);
        });
    }

    // 3. views/logout.php - Feedback Form
    var fbForm = document.getElementById("feedbackForm");
    if (fbForm) {
        var fbText = document.getElementById("feedback");
        var fbCount = document.getElementById("feedbackCount");
        var fbMsg = document.getElementById("feedbackMsg");

        fbText.addEventListener("input", function () {
            fbCount.textContent = fbText.value.length + " / 300 characters";
        });

        fbForm.addEventListener("submit", function (e) {
            var rating = fbForm.querySelector('input[name="rating"]:checked');
            var text = fbText.value.trim();
            if (!rating) return markBad(e, null, fbMsg, "Please select a rating.");
            if (rating.value === "needs_improvement" && text.length < 10) return markBad(e, fbText, fbMsg, "Please write at least 10 characters on what to improve.");
            if (text.length > 300) return markBad(e, fbText, fbMsg, "Feedback cannot exceed 300 characters.");
        });
    }

    // 4. views/register.php - Team/Promo Form & Registration Form
    var teamForm = document.getElementById("teamPromoForm");
    var regForm = document.getElementById("registrationForm");
    if (teamForm && regForm) {
        var tName = document.getElementById("team_name");
        var tPromo = document.getElementById("promo_code");
        var tMsg = document.getElementById("teamMsg");
        var validPromos = ["TURF10", "NEWPLAYER", "CAPTAIN20"];

        teamForm.addEventListener("submit", function (e) {
            var team = tName.value.trim();
            var code = tPromo.value.trim().toUpperCase();
            tPromo.value = code;

            if (!team && !code) return markBad(e, tName, tMsg, "Enter a team name or a promo/referral code.");
            if (team && team.length < 3) return markBad(e, tName, tMsg, "Team name must be at least 3 characters.");
            if (code && validPromos.indexOf(code) === -1 && !/^REF-[A-Z0-9]{4,8}$/.test(code)) {
                return markBad(e, tPromo, tMsg, "Use TURF10, NEWPLAYER, CAPTAIN20, or REF-XXXX.");
            }
        });

        var rPass = document.getElementById("password");
        var passHint = document.getElementById("passwordStrength");
        var rMsg = document.getElementById("regMsg");

        rPass.addEventListener("input", function () {
            var v = rPass.value;
            passHint.textContent = !v ? "Strength: -" : (v.length >= 8 && /\d/.test(v) ? "Strength: Strong" : v.length >= 6 ? "Strength: Medium" : "Strength: Weak");
        });

        regForm.addEventListener("submit", function (e) {
            var name = document.getElementById("name");
            var email = document.getElementById("email");
            var phone = document.getElementById("phone");
            var addr = document.getElementById("address");
            var conf = document.getElementById("confirm_password");
            var terms = document.getElementById("terms");

            if (name.value.trim().length < 3) return markBad(e, name, rMsg, "Full name must be at least 3 characters.");
            if (!isEmail(email.value)) return markBad(e, email, rMsg, "Enter a valid email address.");
            if (!isPhone(phone.value)) return markBad(e, phone, rMsg, "Phone must be 11 digits starting with 01.");
            if (addr.value.trim().length < 5) return markBad(e, addr, rMsg, "Address must be at least 5 characters.");
            if (rPass.value.length < 6) return markBad(e, rPass, rMsg, "Password must be at least 6 characters.");
            if (conf.value !== rPass.value) return markBad(e, conf, rMsg, "Passwords do not match.");
            if (!terms.checked) return markBad(e, terms, rMsg, "You must agree to the terms of service.");
        });

        regForm.addEventListener("reset", function () {
            setTimeout(function () { clearErrors(); passHint.textContent = "Strength: -"; rMsg.hidden = true; }, 0);
        });
    }
});
