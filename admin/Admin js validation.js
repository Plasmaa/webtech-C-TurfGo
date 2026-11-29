/* =====================================================
   TurfGo Admin - Simple JavaScript Validation
   Each form calls one function using onsubmit.
   Function returns true  -> form is submitted
   Function returns false -> form is stopped + alert shown
   ===================================================== */

// ---------- Small helper functions (reused everywhere) ----------

// Check if a value is empty (spaces only also counts as empty)
function isEmpty(value) {
    return value.trim() === "";
}

// Check phone: 11 digits and starts with 01 (Bangladesh number)
function isValidPhone(phone) {
    return phone.length === 11 && phone.startsWith("01") && !isNaN(phone);
}

// Check email: must contain @ and a dot after it
function isValidEmail(email) {
    var at = email.indexOf("@");
    var dot = email.lastIndexOf(".");
    return at > 0 && dot > at + 1 && dot < email.length - 1;
}


// ---------- 1. turf-pricing.html : Add New Turf ----------
function validateTurf() {
    var name = document.getElementById("turf_name").value;
    var location = document.getElementById("turf_location").value;
    var price = document.getElementById("turf_price").value;

    if (isEmpty(name) || name.trim().length < 3) {
        alert("Turf name must be at least 3 characters.");
        return false;
    }
    if (isEmpty(location)) {
        alert("Please enter the location.");
        return false;
    }
    if (isEmpty(price) || Number(price) < 100) {
        alert("Hourly rate must be at least 100 BDT.");
        return false;
    }
    return true;
}


// ---------- 2. swimming-pool.html : Add New Pool ----------
function validatePool() {
    var name = document.getElementById("pool_name").value;
    var location = document.getElementById("pool_location").value;
    var price = document.getElementById("pool_price").value;
    var capacity = document.getElementById("pool_capacity").value;
    var open = document.getElementById("pool_open").value;
    var close = document.getElementById("pool_close").value;

    if (isEmpty(name) || name.trim().length < 3) {
        alert("Pool name must be at least 3 characters.");
        return false;
    }
    if (isEmpty(location)) {
        alert("Please enter the location.");
        return false;
    }
    if (isEmpty(price) || Number(price) < 100) {
        alert("Hourly rate must be at least 100 BDT.");
        return false;
    }
    if (isEmpty(capacity) || Number(capacity) < 1) {
        alert("Capacity must be at least 1 swimmer.");
        return false;
    }
    // Time strings like "06:00" and "22:00" can be compared directly
    if (close <= open) {
        alert("Closing time must be later than opening time.");
        return false;
    }
    return true;
}


// ---------- 3. staff-users.html : Create Staff Account ----------
function validateStaff() {
    var name = document.getElementById("user_name").value;
    var email = document.getElementById("user_email").value;
    var phone = document.getElementById("user_phone").value;

    if (isEmpty(name) || name.trim().length < 3) {
        alert("Full name must be at least 3 characters.");
        return false;
    }
    if (!isValidEmail(email)) {
        alert("Please enter a valid email address.");
        return false;
    }
    // Phone is optional, but if typed it must be correct
    if (!isEmpty(phone) && !isValidPhone(phone)) {
        alert("Phone must be 11 digits and start with 01.");
        return false;
    }
    return true;
}


// ---------- 4. settings.html : Update Profile ----------
function validateProfile() {
    var name = document.getElementById("admin_name").value;
    var phone = document.getElementById("admin_phone").value;

    if (isEmpty(name) || name.trim().length < 3) {
        alert("Full name must be at least 3 characters.");
        return false;
    }
    if (!isValidPhone(phone)) {
        alert("Phone must be 11 digits and start with 01.");
        return false;
    }
    return true;
}


// ---------- 5. settings.html : Change Password ----------
function validatePassword() {
    var current = document.getElementById("curr_pass").value;
    var newPass = document.getElementById("new_pass").value;
    var confirmPass = document.getElementById("conf_pass").value;

    if (isEmpty(current)) {
        alert("Please enter your current password.");
        return false;
    }
    if (newPass.length < 6) {
        alert("New password must be at least 6 characters.");
        return false;
    }
    if (newPass === current) {
        alert("New password must be different from the current password.");
        return false;
    }
    if (newPass !== confirmPass) {
        alert("New password and confirm password do not match.");
        return false;
    }
    return true;
}


// ---------- 6. reports.html : Date range ----------
function validateReport() {
    var from = document.getElementById("start_date").value;
    var to = document.getElementById("end_date").value;

    if (from === "" || to === "") {
        alert("Please select both From and To dates.");
        return false;
    }
    if (from > to) {
        alert("From date cannot be after To date.");
        return false;
    }
    return true;
}
