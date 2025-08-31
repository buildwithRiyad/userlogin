// Signup Form Validation
function validateSignupForm() {
    let username = document.forms["signupForm"]["username"].value;
    let email = document.forms["signupForm"]["email"].value;
    let password = document.forms["signupForm"]["password"].value;
    let confirmPassword = document.forms["signupForm"]["confirm_password"].value;

    // username check
    if (username.length < 3) {
        alert("Username must be at least 3 characters long!");
        return false;
    }

    // email check
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (!email.match(emailPattern)) {
        alert("Please enter a valid Email Address!");
        return false;
    }

    // password check
    if (password.length < 6) {
        alert("Password must be at least 6 characters long!");
        return false;
    }

    // confirm password check
    if (password !== confirmPassword) {
        alert("Password and Confirm Password do not match!");
        return false;
    }

    return true;
}

// Login Form Validation
function validateLoginForm() {
    let email = document.forms["loginForm"]["email"].value;
    let password = document.forms["loginForm"]["password"].value;

    if (email === "" || password === "") {
        alert("All fields must be filled out!");
        return false;
    }

    return true;
}
