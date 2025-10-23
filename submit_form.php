<?php
// Include the DB connection
include('db_connect.php');

// Get form data from AJAX POST request
$data = $_POST;

$response = [];

// Check if the form data is valid
if (!empty($data['name']) && !empty($data['email'])) {
    // Example of inserting data into the `users` table
    $name = mysqli_real_escape_string($conn, $data['name']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $role = mysqli_real_escape_string($conn, $data['role']);

    // Insert into database (you can insert into the relevant table based on the form type)
    $query = "INSERT INTO users (name, email, role) VALUES ('$name', '$email', '$role')";
    if (mysqli_query($conn, $query)) {
        $response['success'] = true;
        $response['message'] = 'Form submitted successfully!';
    } else {
        $response['success'] = false;
        $response['message'] = 'Error: ' . mysqli_error($conn);
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Invalid form data!';
}

// Return the response as JSON
echo json_encode($response);

// Close the DB connection
mysqli_close($conn);
?>
