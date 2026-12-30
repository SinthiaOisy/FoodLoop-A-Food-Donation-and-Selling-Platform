
// Login Page JavaScript

function validateForm(event) {

    const email = document.getElementById("email").value.trim();
    const password = document.getElementById("pass").value;

    let ok = true;

    if (email === "") {
        alert("Please enter your email.");
        ok = false;
    }

    if (password === "") {
        alert("Please enter your password.");
        ok = false;
    }

    if (!ok) {
        event.preventDefault();
        return false;
    }

    // Allow form submission to PHP
    return true;
}
