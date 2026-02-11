<?php
session_start();
include '../config/db.php';
$data = json_decode(file_get_contents("php://input"), true);

if (isset($_SESSION['user_id'], $data['post_id'], $data['comment_text'])) {
    $stmt = $conn->prepare("INSERT INTO comments (post_id, user_id, comment_text) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $data['post_id'], $_SESSION['user_id'], $data['comment_text']);
    echo json_encode(["success" => $stmt->execute()]);
} else {
    echo json_encode(["success" => false]);
}
?>