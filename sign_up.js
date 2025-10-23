document.getElementById("signup-form").addEventListener("submit", async function(event) {
    event.preventDefault();

    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return;
    }

    let formData = {
        username: username,
        email: email,
        password: password
    };

    try {
        let response = await fetch("http://localhost/schedulizer/signup.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(formData)
        });

        let result = await response.json();

        if (result.success) {
            alert("Account created successfully! Please check your email to verify your account.");
            window.location.href = "logging.html";
        } else {
            alert("Error: " + result.message);
        }
    } catch (error) {
        console.error("Signup Error:", error);
        alert("An error occurred. Please try again.");
    }
});

