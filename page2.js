function login() {
    const email = document.getElementById('loginIdentifier').value;
    const password = document.getElementById('loginPassword').value;

    const data = {
        email: email,
        password: password
    };

    fetch('login.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    })
    .then(response => response.json())
    .then(result => {
        console.log(result); // Log the response from the server
        if (result.success) {
            alert(result.message);

            let completeButton = document.getElementById("continue-to-dashboard");
            if (completeButton) {
                completeButton.style.display = "block"; // Show button
            }

            // Redirect after 2 seconds to schedulyzer.html
            setTimeout(() => {
                window.location.href = "schedulyzer.html"; // Redirect to the next page
            }, 2000);
        } else {
            const errorMessageElement = document.getElementById('error-message');
            errorMessageElement.textContent = result.message;
            errorMessageElement.style.display = "block"; // Show the error message
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

