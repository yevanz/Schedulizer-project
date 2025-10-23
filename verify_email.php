<?php
require 'db_connect.php';

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists in the database
    $stmt = $conn->prepare("SELECT email FROM users WHERE verification_token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Token found, update user as verified
        $stmt->bind_result($email);
        $stmt->fetch();
        $stmt->close();

        // Mark the user as verified and remove the token
        $update = $conn->prepare("UPDATE users SET verified = 1, verification_token = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        if ($update->execute()) {
            echo "<h2>Account verified successfully! You can now <a href='logging.html'>log in</a>.</h2>";
        } else {
            echo "<h2>Error verifying your account. Please try again later.</h2>";
        }
        $update->close();
    } else {
        echo "<h2>Invalid verification link.</h2>";
    }
} else {
    echo "<h2>No verification token found.</h2>";
}

$conn->close();
?>

