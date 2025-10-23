<?php
require 'db_connect.php';

header('Content-Type: application/json');

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid input data."]);
    exit();
}

$username = $data['username'];
$email = $data['email'];
$password = $data['password'];

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    echo json_encode(["success" => false, "message" => "Email already registered."]);
    $stmt->close();
    exit();
}

// Insert new user into the database with plain text password
$stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $username, $email, $password);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Account created successfully! Please check your email to verify your account."]);
} else {
    echo json_encode(["success" => false, "message" => "Error creating account. Please try again."]);
}

$stmt->close();
$conn->close();
?>

