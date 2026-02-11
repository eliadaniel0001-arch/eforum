<?php

include '../config/db.php';

header('Content-Type: application/json');



$data = json_decode(file_get_contents("php://input"), true);



if (isset($data['username']) && isset($data['password'])) {

    $u = $data['username'];

    $e = $data['email'];

    // PASSWORD HASHING (Security)

    $p = password_hash($data['password'], PASSWORD_DEFAULT);



    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

    $stmt->bind_param("sss", $u, $e, $p);



    if ($stmt->execute()) {

        echo json_encode(["success" => true]);

    } else {

        echo json_encode(["success" => false, "message" => "Jina limechukuliwa!"]);

    }

}

?>