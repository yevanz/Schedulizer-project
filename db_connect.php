<?php
$servername = "localhost";
$username = "yevanz"; // Change if necessary
$password = "evansizm48"; // Change if necessary
$database = "Algorithmallies";

$conn = new mysqli($servername, $username, $password, $database);

// Stop execution if the connection fails
if ($conn->connect_error) {
    die(json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]));
}
?>

