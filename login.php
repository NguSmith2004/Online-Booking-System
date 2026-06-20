<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

$identity = trim($_POST['loginIdentity'] ?? '');
$password = $_POST['loginPassword'] ?? '';

if ($identity === '' || $password === '') {
    echo json_encode(['success' => false, 'message' => 'Please provide both email/phone and password']);
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, fullname, phone, email, password, balance FROM users WHERE email = ? OR phone = ? LIMIT 1");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit();
}

mysqli_stmt_bind_param($stmt, 'ss', $identity, $identity);
if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(['success' => false, 'message' => 'Query execution error: ' . mysqli_error($conn)]);
    exit();
}

$res = mysqli_stmt_get_result($stmt);

if ($res && mysqli_num_rows($res) > 0) {
    $user = mysqli_fetch_assoc($res);
    if (password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['phone'] = $user['phone'];
        $_SESSION['balance'] = $user['balance'];
        echo json_encode([
            'success' => true, 
            'message' => 'Login successful',
            'user' => [
                'id' => $user['id'],
                'name' => $user['fullname'],
                'phone' => $user['phone'],
                'email' => $user['email'],
                'balance' => $user['balance']
            ]
        ]);
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid credentials. Please try again.']);
exit();
?>