<?php
session_start(); // Muhimu kwa Sessions
include '../config/db.php';
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);

if (isset($data['username'])) {
    $u = $data['username'];
    $p = $data['password'];

    // 1. Tumeongeza 'role' kwenye SELECT hapa chini
    $stmt = $conn->prepare("SELECT user_id, username, password, role FROM users WHERE username = ?");
    $stmt->bind_param("s", $u);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // HAKIKI PASSWORD
        if (password_verify($p, $row['password'])) {
            $_SESSION['user_id'] = $row['user_id'];
            $_SESSION['username'] = $row['username'];
            
            // 2. TUNAHIFADHI ROLE KWENYE SESSION
            $_SESSION['role'] = $row['role']; 
            
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Neno la Siri limekosewa!"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "Mtumiaji hajapatikana!"]);
    }
}
?>