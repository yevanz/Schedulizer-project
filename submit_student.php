<?php
include 'db_connect.php'; // Ensure the database connection file is included

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get data from the POST request
    $studentName = $_POST['studentName'];
    $studentEmail = $_POST['studentEmail'];
    $studentCourse = $_POST['studentCourse'];

    // Prepare SQL query to insert data into the database
    $sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);

    // Bind parameters to the query
    $stmt->bind_param("sss", $studentName, $studentEmail, $studentCourse);

    // Execute the query
    if ($stmt->execute()) {
        echo "Student registered successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
