<?php
session_start();
include 'partials/_dbconnect.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = trim($_POST['content']);
    if (!empty($content)) {
        $stmt = $conn->prepare("INSERT INTO posts (user_id, content) VALUES (?, ?)");
        $stmt->bind_param("is", $_SESSION['user_id'], $content);
        $stmt->execute();
    }
    header("Location: feed.php");
    exit;
}
?>

<?php require 'partials/_nav.php'; ?>
<link rel="stylesheet" href="style.css">
<div class="form-container">
  <h2>Create a Post</h2>
  <form method="POST">
    <textarea name="content" rows="4" placeholder="What's on your mind?" required></textarea>
    <button type="submit">Post</button>
  </form>
</div>
