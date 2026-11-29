// manager-validation.js
// Form validation for the TurfGo Manager portal.
// Linked at the bottom of: profile.html, check-in.html, manage-slots.html, schedule.html

const DIGITS = "0123456789";
const LETTERS = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
const NAME_CHARS = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ .'-";
const SEARCH_BAD_CHARS = "<>{}[]\\;";

// ---------- Helper functions ----------

// Show a red error message in the span with the given id
function showError(id, message) {
  let box = document.getElementById(id);
  box.innerHTML = message;
  box.style.color = "red";
  box.style.display = "block";
  box.style.fontSize = "13px";
}

// Hide the error message in the span with the given id
function clearError(id) {
  let box = document.getElementById(id);
  box.innerHTML = "";
  box.style.display = "none";
}

// Clear every error span in a list of ids
function clearAll(ids) {
  for (let i = 0; i < ids.length; i++) {
    clearError(ids[i]);
  }
}

// true if the text is empty or only spaces
function isBlank(text) {
  for (let i = 0; i < text.length; i++) {
    if (text.slice(i, i + 1) !== " ") {
      return false;
    }
  }
  return true;
}

// true if every character of text is found in the allowed string
function onlyHas(text, allowed) {
  for (let i = 0; i < text.length; i++) {
    if (allowed.indexOf(text.slice(i, i + 1)) === -1) {
      return false;
    }
  }
  return true;
}

// true if any character of text is found in the bad string
function hasAny(text, bad) {
  for (let i = 0; i < text.length; i++) {
    if (bad.indexOf(text.slice(i, i + 1)) !== -1) {
      return true;
    }
  }
  return false;
}

// true if text contains at least one digit
function hasDigit(text) {
  return hasAny(text, DIGITS);
}

// true if text contains at least one letter
function hasLetter(text) {
  return hasAny(text, LETTERS);
}

// ---------- profile.html : Manager Profile Details form ----------

const profileErrorIds = ["mgr_name_err", "mgr_phone_err", "mgr_address_err"];

function validateProfile() {
  let name = document.getElementById("mgr_name").value;
  let phone = document.getElementById("mgr_phone").value;
  let address = document.getElementById("mgr_address").value;
  let valid = true;

  clearAll(profileErrorIds);

  // Full name: required, 3+ characters, letters and common name symbols only
  if (isBlank(name)) {
    showError("mgr_name_err", "Full name must be filled out.");
    valid = false;
  } else if (name.length < 3) {
    showError("mgr_name_err", "Full name must be at least 3 characters.");
    valid = false;
  } else if (!onlyHas(name, NAME_CHARS)) {
    showError("mgr_name_err", "Full name can contain only letters, spaces, . ' and -");
    valid = false;
  }

  // Phone: optional, but if given it must be an 11-digit Bangladeshi number (01XXXXXXXXX)
  if (!isBlank(phone)) {
    if (!onlyHas(phone, DIGITS)) {
      showError("mgr_phone_err", "Phone number must contain digits only.");
      valid = false;
    } else if (phone.length !== 11) {
      showError("mgr_phone_err", "Phone number must be exactly 11 digits.");
      valid = false;
    } else if (phone.slice(0, 2) !== "01") {
      showError("mgr_phone_err", "Phone number must start with 01.");
      valid = false;
    }
  }

  // Address: optional, but if given it must be at least 5 characters
  if (!isBlank(address) && address.length < 5) {
    showError("mgr_address_err", "Address must be at least 5 characters.");
    valid = false;
  }

  return valid;
}

function resetProfileErrors() {
  clearAll(profileErrorIds);
}

// ---------- profile.html : Change Password form ----------

const passwordErrorIds = ["curr_pass_err", "new_pass_err", "conf_pass_err"];

function validatePassword() {
  let current = document.getElementById("curr_pass").value;
  let newPass = document.getElementById("new_pass").value;
  let confirmPass = document.getElementById("conf_pass").value;
  let valid = true;

  clearAll(passwordErrorIds);

  // Current password: required
  if (current === "") {
    showError("curr_pass_err", "Current password must be filled out.");
    valid = false;
  }

  // New password: required, 6+ characters, no spaces, has a letter and a digit, differs from current
  if (newPass === "") {
    showError("new_pass_err", "New password must be filled out.");
    valid = false;
  } else if (newPass.length < 6) {
    showError("new_pass_err", "New password must be at least 6 characters.");
    valid = false;
  } else if (newPass.indexOf(" ") !== -1) {
    showError("new_pass_err", "New password must not contain spaces.");
    valid = false;
  } else if (!hasLetter(newPass) || !hasDigit(newPass)) {
    showError("new_pass_err", "New password must contain at least one letter and one digit.");
    valid = false;
  } else if (newPass === current) {
    showError("new_pass_err", "New password must be different from the current password.");
    valid = false;
  }

  // Confirm password: required and must match the new password
  if (confirmPass === "") {
    showError("conf_pass_err", "Please confirm the new password.");
    valid = false;
  } else if (confirmPass !== newPass) {
    showError("conf_pass_err", "Password and Confirm Password must match.");
    valid = false;
  }

  return valid;
}

// ---------- check-in.html : Search form ----------

function validateSearch() {
  let query = document.getElementById("search_query").value;

  clearError("search_query_err");

  if (isBlank(query)) {
    showError("search_query_err", "Enter a Booking ID, customer name, or phone number to search.");
    return false;
  }
  if (query.length < 2) {
    showError("search_query_err", "Search text must be at least 2 characters.");
    return false;
  }
  if (query.length > 50) {
    showError("search_query_err", "Search text must be 50 characters or fewer.");
    return false;
  }
  if (hasAny(query, SEARCH_BAD_CHARS)) {
    showError("search_query_err", "Search text contains characters that are not allowed.");
    return false;
  }
  return true;
}

// ---------- manage-slots.html : Turf + date form ----------

function validateSlotFilter() {
  let turf = document.getElementById("sel_turf").value;
  let date = document.getElementById("sel_date").value;
  let valid = true;

  clearAll(["sel_turf_err", "sel_date_err"]);

  if (turf === "") {
    showError("sel_turf_err", "Please select a turf ground.");
    valid = false;
  }
  if (date === "") {
    showError("sel_date_err", "Please select a date.");
    valid = false;
  }
  return valid;
}

// ---------- schedule.html : Date form ----------

function validateScheduleDate() {
  let date = document.getElementById("sched_date").value;

  clearError("sched_date_err");

  if (date === "") {
    showError("sched_date_err", "Please select a date to load the schedule.");
    return false;
  }
  return true;
}