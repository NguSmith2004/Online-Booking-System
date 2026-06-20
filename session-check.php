<?php
header('Content-Type: application/json');
session_start();

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'loggedIn' => true,
        'user' => [
            'id' => $_SESSION['user_id'],
            'name' => $_SESSION['fullname'] ?? 'User',
            'phone' => $_SESSION['phone'] ?? ''
        ]
    ]);
} else {
    echo json_encode(['loggedIn' => false]);
}
?>
