<?php
// Include your reusable DB connection
require_once 'db_connect.php'; // Make sure the path is correct

// Check if the request is a POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data safely
    $activityName = $_POST['activityName'] ?? '';
    $category = $_POST['category'] ?? '';
    $time = $_POST['time'] ?? 0;
    $frequency = $_POST['frequency'] ?? '';

    // Validate data (optional: add more validation)
    if (!empty($activityName) && !empty($category) && !empty($frequency)) {
        // Prepare the SQL statement
        $sql = "INSERT INTO student_activities (activity_name, category, time_allocated, frequency)
                VALUES (?, ?, ?, ?)";
        
        // Prepare and bind
        if ($stmt = $conn->prepare($sql)) {
            $stmt->bind_param("ssis", $activityName, $category, $time, $frequency);

            if ($stmt->execute()) {
                echo "success";
            } else {
                echo "error: " . $stmt->error;  // Log the specific error
            }

            $stmt->close();
        } else {
            echo "error: " . $conn->error;  // If prepare() fails
        }
    } else {
        echo "error: Incomplete form data";
    }

    // Close the connection
    $conn->close();
} else {
    echo "error: Invalid request";
}
?>

