<?php
require 'db_connect.php';

if (!isset($_GET['email']) || !isset($_GET['token'])) {
    die("Invalid verification link.");
}

$email = $_GET['email'];
$token = $_GET['token'];

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND verification_token = ?");
$stmt->bind_param("ss", $email, $token);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    // Update user to verified
    $update = $conn->prepare("UPDATE users SET verified = 1, verification_token = NULL WHERE email = ?");
    $update->bind_param("s", $email);
    if ($update->execute()) {
        echo "Account verified! You can now login.";
    } else {
        echo "Verification failed.";
    }
    $update->close();
} else {
    echo "Invalid or expired verification link.";
}

$stmt->close();
$conn->close();
?>
