<?php
require 'db_connect.php';

header('Content-Type: application/json');

// Read the incoming JSON data
$data = json_decode(file_get_contents('php://input'), true);

// Check if the data is valid
if (!$data) {
    echo json_encode(["success" => false, "message" => "Invalid input data."]);
    exit();
}

$email = $data['email'];
$password = $data['password'];  // Plain text password

// Check if the user exists with the provided email
$stmt = $conn->prepare("SELECT id, username, email, password, verified FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

// If no user is found
if ($stmt->num_rows == 0) {
    echo json_encode(["success" => false, "message" => "User not found."]);
    $stmt->close();
    exit();
}

// Bind the result to variables
$stmt->bind_result($id, $username, $email, $stored_password, $verified);
$stmt->fetch();

// Compare the input password (plain text) with the stored password
if ($password === $stored_password) {
    if ($verified == 1) {
        echo json_encode(["success" => true, "message" => "Login successful!", "redirect" => "schedulyzer.html"]);
    } else {
        echo json_encode(["success" => false, "message" => "Please verify your account first."]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Incorrect password."]);
}

$stmt->close();
$conn->close();
?>

