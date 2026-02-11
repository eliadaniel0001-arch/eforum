<?php
session_start();
include '../config/db.php';
header('Content-Type: application/json');

// 1. Hakikisha mtumiaji ameingia (Session ipo)
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Tafadhali ingia kwanza"]);
    exit;
}

// 2. Pokea data (Post ID) kutoka kwa JavaScript
$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['post_id'])) {
    $post_id = $data['post_id'];
    $user_id = $_SESSION['user_id'];

    // 3. Angalia kama huyu user ameshalike hii mada hapo awali
    $check_query = "SELECT * FROM likes WHERE post_id = ? AND user_id = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("ii", $post_id, $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // KAMA AMESHALIKE: Tunaondoa Like (Unlike)
        $delete_query = "DELETE FROM likes WHERE post_id = ? AND user_id = ?";
        $del_stmt = $conn->prepare($delete_query);
        $del_stmt->bind_param("ii", $post_id, $user_id);
        $success = $del_stmt->execute();
        $action = "unliked";
    } else {
        // KAMA HAJALIKE: Tunaongeza Like mpya
        $insert_query = "INSERT INTO likes (post_id, user_id) VALUES (?, ?)";
        $ins_stmt = $conn->prepare($insert_query);
        $ins_stmt->bind_param("ii", $post_id, $user_id);
        $success = $ins_stmt->execute();
        $action = "liked";
    }

    echo json_encode(["success" => $success, "action" => $action]);
} else {
    echo json_encode(["success" => false, "message" => "Post ID haijapatikana"]);
}
?>