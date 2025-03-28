document.getElementById("signup-form").addEventListener("submit", function(event) {
    event.preventDefault(); // Prevent page reload

    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let confirmPassword = document.getElementById("confirm-password").value;

    if (password !== confirmPassword) {
        alert("Passwords do not match!");
        return;
    }

    let userData = {
        username: username,
        email: email,
        password: password
    };

    fetch("signup.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(userData)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert("Thank you for creating a profile! Check your email.");
            setTimeout(() => {
                window.location.href = "login.html"; // Redirect after 3 seconds
            }, 3000);
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(error => console.error("Error:", error));
});
