<?php
// Include database connection
require_once 'db_connection.php';  // Assuming db_connection.php contains your DB connection code

// Check if the form data is set
if (isset($_POST['activity_name']) && isset($_POST['category']) && isset($_POST['time_allocated']) && isset($_POST['frequency'])) {
    // Get the form data
    $activity_name = $_POST['activity_name'];
    $category = $_POST['category'];
    $time_allocated = $_POST['time_allocated'];
    $frequency = $_POST['frequency'];

    // Prepare SQL statement to insert data
    $sql = "INSERT INTO student_activities (activity_name, category, time_allocated, frequency) 
            VALUES (?, ?, ?, ?)";

    if ($stmt = $connection->prepare($sql)) {
        // Bind parameters
        $stmt->bind_param("ssis", $activity_name, $category, $time_allocated, $frequency);

        // Execute the statement
        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Activity added successfully.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Error inserting activity.']);
        }

        // Close the statement
        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid data.']);
}
?>
