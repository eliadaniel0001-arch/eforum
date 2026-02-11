<?php
include '../config/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
$post_id = isset($data['post_id']) ? (int)$data['post_id'] : 0;
$user_id = 1; // Mfano wa user

if($post_id > 0) {
    // Angalia kama tayari ameshalike
    $check = $conn->query("SELECT * FROM likes WHERE post_id = $post_id AND user_id = $user_id");
    
    if($check->num_rows > 0) {
        // Akibonyeza tena, tunaondoa like (Unlike)
        $conn->query("DELETE FROM likes WHERE post_id = $post_id AND user_id = $user_id");
        echo json_encode(["success" => true, "action" => "unliked"]);
    } else {
        // Kama hajalike, tunaongeza
        $conn->query("INSERT INTO likes (post_id, user_id) VALUES ($post_id, $user_id)");
        echo json_encode(["success" => true, "action" => "liked"]);
    }
}
?