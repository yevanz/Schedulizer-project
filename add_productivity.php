<?php
// Insert productivity scores
$conn = new mysqli("localhost", "username", "password", "Algorithmallies");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'], $_POST['week_start'], $_POST['week_end'], $_POST['score'])) {
    $user_id = $_POST['user_id'];
    $week_start = $_POST['week_start'];
    $week_end = $_POST['week_end'];
    $score = $_POST['score'];

    $stmt = $conn->prepare("INSERT INTO productivity_scores (user_id, week_start, week_end, score) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issi", $user_id, $week_start, $week_end, $score);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
