<?php
header('Content-Type: application/json');

// Assuming you have a database connection here
$connection = new mysqli("localhost", "username", "password", "database");

if ($connection->connect_error) {
    echo json_encode(["error" => "Failed to connect to the database."]);
    exit;
}

$sql = "SELECT * FROM schedule";
$result = $connection->query($sql);

if ($result->num_rows > 0) {
    $schedules = [];
    while ($row = $result->fetch_assoc()) {
        $schedules[] = $row;
    }
    echo json_encode($schedules);  // Return data as JSON
} else {
    echo json_encode([]);  // Return empty array if no records
}

$connection->close();
?>
