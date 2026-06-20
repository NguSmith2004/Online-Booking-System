<?php
header('Content-Type: application/json');
session_start();
include 'db.php';

$name = trim($_POST['regName'] ?? '');
$phone = trim($_POST['regPhone'] ?? '');
$email = trim($_POST['regEmail'] ?? '');
$rawPassword = $_POST['regPassword'] ?? '';

if ($name === '' || $phone === '' || strlen($rawPassword) < 6) {
    echo json_encode(['success' => false, 'message' => 'All fields required. Password must be 6+ characters']);
    exit();
}

$password = password_hash($rawPassword, PASSWORD_BCRYPT);

// Check if phone already exists
$chk = mysqli_prepare($conn, "SELECT id FROM users WHERE phone = ? LIMIT 1");
if (!$chk) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
    exit();
}
mysqli_stmt_bind_param($chk, 's', $phone);
mysqli_stmt_execute($chk);
$chk_res = mysqli_stmt_get_result($chk);
if ($chk_res && mysqli_num_rows($chk_res) > 0) {
    echo json_encode(['success' => false, 'message' => 'Phone number already registered']);
    exit();
}

// Check if email already exists (if provided)
if ($email !== '') {
    $chk_email = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
    if (!$chk_email) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
        exit();
    }
    mysqli_stmt_bind_param($chk_email, 's', $email);
    mysqli_stmt_execute($chk_email);
    $chk_email_res = mysqli_stmt_get_result($chk_email);
    if ($chk_email_res && mysqli_num_rows($chk_email_res) > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit();
    }
}

$stmt = mysqli_prepare($conn, "INSERT INTO users (fullname, phone, email, password, balance, created_at) VALUES (?, ?, ?, ?, 5000, NOW())");
if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($conn)]);
    exit();
}
mysqli_stmt_bind_param($stmt, 'ssss', $name, $phone, $email, $password);
if (mysqli_stmt_execute($stmt)) {
    $insert_id = mysqli_insert_id($conn);
    $_SESSION['user_id'] = $insert_id;
    $_SESSION['fullname'] = $name;
    $_SESSION['phone'] = $phone;
    echo json_encode([
        'success' => true,
        'message' => 'Account created successfully',
        'user' => [
            'id' => $insert_id,
            'name' => $name,
            'phone' => $phone,
            'email' => $email
        ]
    ]);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Registration failed: ' . mysqli_error($conn)]);
    exit();
}
?>