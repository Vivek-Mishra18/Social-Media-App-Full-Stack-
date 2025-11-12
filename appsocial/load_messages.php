<?php
session_start();
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['friend_id'])) exit;

$from_id = $_SESSION['user_id'];
$to_id = $_GET['friend_id'];

$stmt = $conn->prepare("SELECT from_id, message FROM messages 
                        WHERE (from_id = ? AND to_id = ?) OR (from_id = ? AND to_id = ?)
                        ORDER BY sent_at ASC");
$stmt->bind_param("iiii", $from_id, $to_id, $to_id, $from_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'message' => $row['message'],
        'from_self' => $row['from_id'] == $from_id
    ];
}
header('Content-Type: application/json');
echo json_encode($messages);
?>
