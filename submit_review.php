<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?login_required=1');
    exit();
}

$user_id = $_SESSION['user_id'];
$rating = intval($_POST['rating'] ?? 0);
$message = trim($_POST['message'] ?? '');

if ($message === '') {
    header('Location: index.php?review=empty');
    exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO reviews (user_id, rating, message, created_at) VALUES (?, ?, ?, NOW())");
mysqli_stmt_bind_param($stmt, 'iis', $user_id, $rating, $message);
if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?review=submitted');
    exit();
} else {
    header('Location: index.php?review=failed');
    exit();
}
?>