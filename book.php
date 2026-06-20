<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php?login_required=1');
    exit();
}

$user_id = $_SESSION['user_id'];
$from = trim($_POST['fromLocation'] ?? '');
$to = trim($_POST['toLocation'] ?? '');
$quarter = trim($_POST['subQuarter'] ?? '');
$date = $_POST['travelDate'] ?? null;
$time = $_POST['travelTime'] ?? null;
$fare_type = $_POST['fareType'] ?? 'regional';

if ($from === '' || $to === '' || $quarter === '' || !$date || !$time) {
    header('Location: index.php?booking=invalid');
    exit();
}

$stmt = mysqli_prepare($conn, "INSERT INTO bookings (user_id, from_location, to_location, quarter, travel_date, travel_time, fare_type, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())");
mysqli_stmt_bind_param($stmt, 'issssss', $user_id, $from, $to, $quarter, $date, $time, $fare_type);
if (mysqli_stmt_execute($stmt)) {
    header('Location: index.php?booking=success');
    exit();
} else {
    header('Location: index.php?booking=failed');
    exit();
}

?>
