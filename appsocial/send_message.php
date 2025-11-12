<?php
session_start();
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id'])) exit;

$from_id = $_SESSION['user_id'];
$to_id = $_POST['to_id'] ?? 0;
$message = trim($_POST['message'] ?? '');

if ($to_id && $message !== '') {
    $stmt = $conn->prepare("INSERT INTO messages (from_id, to_id, message) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $from_id, $to_id, $message);
    $stmt->execute();
}
?>
