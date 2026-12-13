// Sign-in form validation and event handling

var signinForm;
var usernameInput;
var passwordInput;
var messageDiv;

function start() {
    signinForm = document.getElementById("signinForm");
    signinBtn = document.getElementById("signinBtn");
    usernameInput = document.getElementById("signinUsername");
    passwordInput = document.getElementById("signinPassword");
    messageDiv = document.getElementById("signinMessage");

    if (signinForm) {
        signinForm.addEventListener("submit", submitForm, false);
    }
}

function validateLogin() {
    var username = usernameInput ? usernameInput.value.trim() : "";
    var password = passwordInput ? passwordInput.value : "";

    if (username === "" && password === "") {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter username and password.</p>";
        return false;
    } else if (username === "") {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter username.</p>";
        return false;
    } else if (password === "") {
        messageDiv.innerHTML = "<p style='color: red;'>Please enter password.</p>";
        return false;
    } else {
        messageDiv.innerHTML = "";

    if (signinBtn) {
        signinBtn.addEventListener("click", handleSigninClick, false);
    }
}

function validateLogin() {
    var username = usernameInput ? usernameInput.value.trim() : "";
    var password = passwordInput ? passwordInput.value : "";

    if (username === "" && password === "") {
        if (messageDiv) {
            messageDiv.innerHTML = "<p style='color: red;'>Please enter username and password.</p>";
        }
        return false;
    } else if (username === "") {
        if (messageDiv) {
            messageDiv.innerHTML = "<p style='color: red;'>Please enter username.</p>";
        }
        return false;
    } else if (password === "") {
        if (messageDiv) {
            messageDiv.innerHTML = "<p style='color: red;'>Please enter password.</p>";
        }
        return false;
    } else {
        if (messageDiv) {
            messageDiv.innerHTML = "";
        }
        return true;
    }
}

function handleSigninClick(event) {
    if (!validateLogin()) {
        if (event && event.preventDefault) {
            event.preventDefault();
        }
        return false;
    }
    return true;
}

function submitForm(event) {
    if (!validateLogin()) {
        if (event && event.preventDefault) {
            event.preventDefault();
        }
        return false;
    }
    return true;
}

window.addEventListener("load", start, false);}