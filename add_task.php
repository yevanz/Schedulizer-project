<?php
// Add task and track completion
$conn = new mysqli("localhost", "username", "password", "Algorithmallies");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['user_id'], $_POST['task_name'], $_POST['due_date'])) {
    $user_id = $_POST['user_id'];
    $task_name = $_POST['task_name'];
    $due_date = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO tasks (user_id, task_name, due_date) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $task_name, $due_date);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
