<?php
$data = json_decode(file_get_contents("php://input"), true);
$taskId = $data['id'];

$conn = new mysqli("localhost", "root", "", "schedulizer");
$conn->query("DELETE FROM schedule WHERE id=$taskId");
$conn->close();
?>
