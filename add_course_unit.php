<?php
// Database connection
$conn = new mysqli("localhost", "username", "password", "Algorithmallies");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert course data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['course_name'], $_POST['course_start_year'], $_POST['course_duration'], $_POST['completion_time'])) {
    $course_name = $_POST['course_name'];
    $course_start_year = $_POST['course_start_year'];
    $course_duration = $_POST['course_duration'];
    $completion_time = $_POST['completion_time'];

    $stmt = $conn->prepare("INSERT INTO courses (course_name, course_start_year, course_duration, completion_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("siis", $course_name, $course_start_year, $course_duration, $completion_time);
    $stmt->execute();
    $stmt->close();
}

// Insert unit data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['unit_name'], $_POST['course_id'])) {
    $unit_name = $_POST['unit_name'];
    $course_id = $_POST['course_id'];

    $stmt = $conn->prepare("INSERT INTO units (unit_name, course_id) VALUES (?, ?)");
    $stmt->bind_param("si", $unit_name, $course_id);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
?>
