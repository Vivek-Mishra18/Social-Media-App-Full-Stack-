<?php
session_start();
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$request_id = $_POST['request_id'];
$action = $_POST['action'];

if ($action === 'block') {
    $stmt = $conn->prepare("UPDATE friend_requests SET block_status = 1 WHERE id = ?");
    $stmt->bind_param("i", $request_id);
} elseif ($action === 'unblock') {
    $stmt = $conn->prepare("UPDATE friend_requests SET block_status = 0 WHERE id = ?");
    $stmt->bind_param("i", $request_id);
} elseif ($action === 'unfriend') {
    $stmt = $conn->prepare("DELETE FROM friend_requests WHERE id = ?");
    $stmt->bind_param("i", $request_id);
}
if (isset($stmt)) {
    $stmt->execute();
}
header("Location: friends_list.php");
exit;
