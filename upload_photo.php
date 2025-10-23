<?php
// Check if the image file was uploaded
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    // Get the uploaded file details
    $fileTmpPath = $_FILES['photo']['tmp_name'];
    $fileName = $_FILES['photo']['name'];
    $fileSize = $_FILES['photo']['size'];
    $fileType = $_FILES['photo']['type'];
    $fileNameCmps = explode(".", $fileName);
    $fileExtension = strtolower(end($fileNameCmps));
    
    // Set the upload directory (make sure the 'uploads/' directory exists)
    $uploadFileDir = 'uploads/';
    $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
    $dest_path = $uploadFileDir . $newFileName;
    
    // Allowed file extensions (optional)
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
    
    if (in_array($fileExtension, $allowed_extensions)) {
        // Move the file to the uploads directory
        if (move_uploaded_file($fileTmpPath, $dest_path)) {
            echo "File is successfully uploaded.";
        } else {
            echo "There was an error moving the uploaded file.";
        }
    } else {
        echo "Invalid file type. Only JPG, PNG, and GIF files are allowed.";
    }
} else {
    echo "No file uploaded or there was an upload error.";
}
?>
