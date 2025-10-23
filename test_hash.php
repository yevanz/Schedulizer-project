<?php
$password = "123456"; // Your real password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
echo "New Hash: " . $hashed_password;
?>

