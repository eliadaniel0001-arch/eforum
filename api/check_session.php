<?php
session_start();
header('Content-Type: application/json');

// Tunakagua kama session ya username ipo
if (isset($_SESSION['username'])) {
    echo json_encode([
        "logged_in" => true,
        "username"  => $_SESSION['username'],
        "user_id"   => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
        "role"      => isset($_SESSION['role']) ? $_SESSION['role'] : 'user'
    ]);
} else {
    echo json_encode(["logged_in" => false]);
}
?>