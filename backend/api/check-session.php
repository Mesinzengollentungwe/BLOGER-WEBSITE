<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: http://localhost:8000');
header('Access-Control-Allow-Credentials: true');

error_log("Session check - Session ID: " . session_id());
error_log("Session data: " . print_r($_SESSION, true));

if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])) {
    echo json_encode([
        'logged_in' => true,
        'user' => [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['user_name'],
            'email' => $_SESSION['user_email'],
            'avatar' => $_SESSION['user_avatar'],
            'role' => $_SESSION['user_role'] ?? 'writer'
        ]
    ]);
} else {
    echo json_encode(['logged_in' => false]);
}
?>