// Function to handle login
function login() {
    const identifier = document.getElementById('loginIdentifier').value.trim();
    const password = document.getElementById('loginPassword').value.trim();

    // Basic validation (check for empty fields)
    if (!identifier || !password) {
        alert("Please enter your email/username and password.");
        return;
    }

    // Dummy validation (replace this with actual backend check)
    if ((identifier === "user@example.com" || identifier === "username123") && password === "password123") {
        alert("Logged in successfully!");

        // Redirect to the dashboard or home page
        window.location.href = "dashboard.html"; // Ensure this file exists
    } else {
        alert("Wrong email/username or password.");
    }
}

// Function to reset password
function resetPassword() {
    alert("Password reset link has been sent to your email.");
}
