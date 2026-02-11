<?php
include '../config/db.php';
header('Content-Type: application/json');

// SQL hii inahesabu likes (total_likes) kwa kila mada
$sql = "SELECT posts.*, users.username, 
        (SELECT COUNT(*) FROM likes WHERE likes.post_id = posts.post_id) as total_likes 
        FROM posts 
        LEFT JOIN users ON posts.user_id = users.user_id 
        ORDER BY post_id DESC";

$result = $conn->query($sql);
$posts = [];
while($row = $result->fetch_assoc()) {
    $posts[] = $row;
}
echo json_encode($posts);
?>