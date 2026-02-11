<?php
include '../config/db.php';
header('Content-Type: application/json');

$post_id = isset($_GET['post_id']) ? (int)$_GET['post_id'] : 0;

if($post_id > 0) {
    // JOIN na users ili tupate jina la aliyetoa comment
    $sql = "SELECT comments.*, users.username FROM comments 
            JOIN users ON comments.user_id = users.user_id 
            WHERE post_id = $post_id ORDER BY created_at ASC";
    
    $result = $conn->query($sql);
    $comments = [];
    while($row = $result->fetch_assoc()) {
        $comments[] = $row;
    }
    echo json_encode($comments);
} else {
    echo json_encode([]);
}
?>