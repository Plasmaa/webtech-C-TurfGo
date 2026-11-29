// Simple JS validation + DOM manipulation for index, login, logout, register
document.addEventListener("DOMContentLoaded", function () {
    function clearErrors() {
        document.querySelectorAll(".input-error").forEach(function (n) { n.classList.remove("input-error"); });
    }

    function showMsg(el, text, isOk) {
        if (isOk) clearErrors();
        el.className = "alert " + (isOk ? "alert-success" : "alert-error");
        el.textContent = text;
        el.hidden = false;
    }

    function markBad(el, msgBox, text) {
        clearErrors();
        if (el) { el.classList.add("input-error"); el.focus(); }
        showMsg(msgBox, text, false);
        return false;
    }

    function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()); }
    function isPhone(v) { return /^01\d{9}$/.test(v.trim()); }

    // 1. index.html - Turf Search Form
    var searchForm = document.getElementById("turfSearchForm");
    if (searchForm) {
        var sDate = document.getElementById("search_date");
        var sMsg = document.getElementById("searchMsg");
        var today = new Date().toISOString().split("T")[0];
        sDate.min = today;
        sDate.value = today;

        searchForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var loc = document.getElementById("search_location");
            if (!loc.value) return markBad(loc, sMsg, "Please select a location.");
            if (!sDate.value || sDate.value < today) return markBad(sDate, sMsg, "Choose today or a future date.");

            var sport = document.getElementById("search_sport").value;
            var slot = document.getElementById("search_time_slot").value;
            var url = "player/book-turf.html?location=" + encodeURIComponent(loc.value) + "&sport=" + encodeURIComponent(sport) + "&date=" + encodeURIComponent(sDate.value) + "&time_slot=" + encodeURIComponent(slot);
            clearErrors();
            sMsg.className = "alert alert-success";
            sMsg.innerHTML = 'Turf available in <strong>' + loc.options[loc.selectedIndex].text + '</strong> on ' + sDate.value + '. <a href="' + url + '">Book now &rarr;</a>';
            sMsg.hidden = false;
        });

        searchForm.addEventListener("reset", function () {
            setTimeout(function () { sDate.value = today; sMsg.hidden = true; }, 0);
        });
    }

    // 2. login.html - Login Form
    var loginForm = document.getElementById("loginForm");
    if (loginForm) {
        var lEmail = document.getElementById("email");
        var lPass = document.getElementById("password");
        var lRole = document.getElementById("role");
        var lMsg = document.getElementById("loginMsg");
        var toggleBtn = document.getElementById("togglePassword");
        var routes = { player: "player/dashboard.html", manager: "manager/dashboard.html", admin: "admin/dashboard.html" };

        function syncRole() {
            loginForm.action = routes[lRole.value];
        }
        syncRole();
        lRole.addEventListener("change", syncRole);

        toggleBtn.addEventListener("click", function () {
            lPass.type = lPass.type === "password" ? "text" : "password";
            toggleBtn.textContent = lPass.type === "password" ? "Show Password" : "Hide Password";
        });

        loginForm.addEventListener("submit", function (e) {
            e.preventDefault();
            if (!isEmail(lEmail.value)) return markBad(lEmail, lMsg, "Enter a valid email address.");
            if (lPass.value.length < 6) return markBad(lPass, lMsg, "Password must be at least 6 characters.");
            showMsg(lMsg, "Login valid! Opening " + routes[lRole.value] + "...", true);
            setTimeout(function () { window.location.href = routes[lRole.value]; }, 500);
        });
    }

    // 3. logout.html - Feedback Form
    var fbForm = document.getElementById("feedbackForm");
    if (fbForm) {
        var fbText = document.getElementById("feedback");
        var fbCount = document.getElementById("feedbackCount");
        var fbMsg = document.getElementById("feedbackMsg");

        fbText.addEventListener("input", function () {
            fbCount.textContent = fbText.value.length + " / 300 characters";
        });

        fbForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var rating = fbForm.querySelector('input[name="rating"]:checked');
            var text = fbText.value.trim();
            if (!rating) return showMsg(fbMsg, "Please select a rating.", false);
            if (rating.value === "needs_improvement" && text.length < 10) return markBad(fbText, fbMsg, "Please write at least 10 characters on what to improve.");
            if (text.length > 300) return markBad(fbText, fbMsg, "Feedback cannot exceed 300 characters.");

            showMsg(fbMsg, "Thanks! Feedback submitted (" + rating.value.replace("_", " ") + ").", true);
            fbForm.reset();
            fbCount.textContent = "0 / 300 characters";
        });
    }

    // 4. register.html - Team/Promo Form & Registration Form
    var teamForm = document.getElementById("teamPromoForm");
    var regForm = document.getElementById("registrationForm");
    if (teamForm && regForm) {
        var tName = document.getElementById("team_name");
        var tPromo = document.getElementById("promo_code");
        var tMsg = document.getElementById("teamMsg");
        var linkedNote = document.getElementById("linkedNote");
        var validPromos = ["TURF10", "NEWPLAYER", "CAPTAIN20"];

        teamForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var team = tName.value.trim();
            var code = tPromo.value.trim().toUpperCase();
            tPromo.value = code;

            if (!team && !code) return markBad(tName, tMsg, "Enter a team name or a promo/referral code.");
            if (team && team.length < 3) return markBad(tName, tMsg, "Team name must be at least 3 characters.");
            if (code && validPromos.indexOf(code) === -1 && !/^REF-[A-Z0-9]{4,8}$/.test(code)) {
                return markBad(tPromo, tMsg, "Use TURF10, NEWPLAYER, CAPTAIN20, or REF-XXXX.");
            }

            document.getElementById("applied_team_name").value = team;
            document.getElementById("applied_promo_code").value = code;
            linkedNote.textContent = "Attached: " + [team ? "Team " + team : "", code ? "Code " + code : ""].filter(Boolean).join(" | ");
            linkedNote.hidden = false;
            showMsg(tMsg, "Team / promo applied to your registration.", true);
        });

        var rPass = document.getElementById("password");
        var passHint = document.getElementById("passwordStrength");
        var rMsg = document.getElementById("regMsg");
        var skipResetHide = false;

        rPass.addEventListener("input", function () {
            var v = rPass.value;
            passHint.textContent = !v ? "Strength: -" : (v.length >= 8 && /\d/.test(v) ? "Strength: Strong" : v.length >= 6 ? "Strength: Medium" : "Strength: Weak");
        });

        regForm.addEventListener("submit", function (e) {
            e.preventDefault();
            var name = document.getElementById("name");
            var email = document.getElementById("email");
            var phone = document.getElementById("phone");
            var addr = document.getElementById("address");
            var conf = document.getElementById("confirm_password");
            var terms = document.getElementById("terms");

            if (name.value.trim().length < 3) return markBad(name, rMsg, "Full name must be at least 3 characters.");
            if (!isEmail(email.value)) return markBad(email, rMsg, "Enter a valid email address.");
            if (!isPhone(phone.value)) return markBad(phone, rMsg, "Phone must be 11 digits starting with 01.");
            if (addr.value.trim().length < 5) return markBad(addr, rMsg, "Address must be at least 5 characters.");
            if (rPass.value.length < 6) return markBad(rPass, rMsg, "Password must be at least 6 characters.");
            if (conf.value !== rPass.value) return markBad(conf, rMsg, "Passwords do not match.");
            if (!terms.checked) return markBad(terms, rMsg, "You must agree to the terms of service.");

            showMsg(rMsg, "Account created for " + name.value.trim() + "! You can now login.", true);
            skipResetHide = true;
            regForm.reset();
            skipResetHide = false;
            passHint.textContent = "Strength: -";
        });

        regForm.addEventListener("reset", function () {
            var shouldHide = !skipResetHide;
            setTimeout(function () {
                clearErrors();
                passHint.textContent = "Strength: -";
                if (shouldHide) rMsg.hidden = true;
            }, 0);
        });
    }
});
