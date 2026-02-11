<?php
session_start(); // Lazima iwe juu kabisa kusoma session
include '../config/db.php';
header('Content-Type: application/json');

// Angalia kama mtu amelog-in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["success" => false, "message" => "Tafadhali log-in kwanza!"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['title']) && isset($data['content'])) {
    $title = $data['title'];
    $content = $data['content'];
    // Tumepokea category hapa, kama haipo tunaweka 'General'
    $category = isset($data['category']) ? $data['category'] : 'General'; 
    $user_id = $_SESSION['user_id']; 

    // Tumeshaongeza 'category' kwenye SQL na bind_param
    // Kumbuka: Hakikisha umesha-run ile kodi ya ALTER TABLE kwenye SQL kwanza!
    $stmt = $conn->prepare("INSERT INTO posts (title, content, user_id, category) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $title, $content, $user_id, $category);

    if ($stmt->execute()) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "message" => "Imeshindwa kuhifadhi!"]);
    }
}
?>