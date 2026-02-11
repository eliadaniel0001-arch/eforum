<?php
session_start();
include '../config/db.php';
header('Content-Type: application/json');
$data = json_decode(file_get_contents("php://input"), true);

if (isset($_SESSION['user_id'], $data['post_id'])) {
    $stmt = $conn->prepare("DELETE FROM posts WHERE post_id = ?");
    $stmt->bind_param("i", $data['post_id']);
    echo json_encode(["success" => $stmt->execute()]);
} else {
    echo json_encode(["success" => false]);
}
?>