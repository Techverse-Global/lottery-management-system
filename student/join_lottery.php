<?php
session_start();
include_once '../config/database.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login');
    exit();
}

$studentId = $_SESSION['student_id'];
$lotteryId = isset($_GET['lottery_id']) ? (int) $_GET['lottery_id'] : 0;
$userId = 0;

$userStmt = $conn->prepare("SELECT user_id FROM users WHERE student_id = ?");
$userStmt->bind_param('s', $studentId);
$userStmt->execute();
$userResult = $userStmt->get_result();

if ($userResult->num_rows === 1) {
    $user = $userResult->fetch_assoc();
    $userId = (int) $user['user_id'];
}

if ($userId <= 0 || $lotteryId <= 0) {
    $_SESSION['error_message'] = 'Unable to identify the selected lottery.';
    header('Location: dashboard');
    exit();
}

$lotteryStmt = $conn->prepare("SELECT lottery_id FROM lotteries WHERE lottery_id = ? AND status = 'Open'");
$lotteryStmt->bind_param('i', $lotteryId);
$lotteryStmt->execute();
$lotteryResult = $lotteryStmt->get_result();

if ($lotteryResult->num_rows === 0) {
    $_SESSION['error_message'] = 'That lottery is no longer open for entries.';
    header('Location: dashboard');
    exit();
}

$entryStmt = $conn->prepare("SELECT entry_id FROM lottery_entries WHERE user_id = ? AND lottery_id = ?");
$entryStmt->bind_param('ii', $userId, $lotteryId);
$entryStmt->execute();
$entryResult = $entryStmt->get_result();

if ($entryResult->num_rows > 0) {
    $_SESSION['error_message'] = 'You already joined that lottery.';
    header('Location: dashboard');
    exit();
}

$insertStmt = $conn->prepare("INSERT INTO lottery_entries (user_id, lottery_id) VALUES (?, ?)");
$insertStmt->bind_param('ii', $userId, $lotteryId);
$insertStmt->execute();

$_SESSION['success_message'] = 'You have successfully joined the lottery.';
header('Location: dashboard');
exit();
