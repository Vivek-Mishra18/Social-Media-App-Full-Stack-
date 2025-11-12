<?php
session_start();
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    die("Login required.");
}

$user_id = $_SESSION['user_id'];

// Get friends (accepted only)
$sql = "SELECT u.username, fr.status, fr.block_status FROM friend_requests fr
        JOIN users u ON u.id = IF(fr.sender_id = ?, fr.receiver_id, fr.sender_id)
        WHERE (fr.sender_id = ? OR fr.receiver_id = ?) AND fr.status = 'accepted'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<link rel="stylesheet" href="style.css">
<?php require 'partials/_nav.php'; ?>

<div class="form-container">
  <h2>Your Friends</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div style="margin-bottom: 1em; padding: 1em; background-color: #f9f9f9; border-radius: 8px;">
        <strong><?= htmlspecialchars($row['username']) ?></strong><br>
        Status: <?= htmlspecialchars($row['status']) ?><br>
        <?php if ($row['block_status'] === 'blocked'): ?>
          <em>(Blocked)</em>
        <?php endif; ?><br><br>
        
        <a href='profile.php?username=<?= $row['username'] ?>'>👤 View Profile</a> |
        <a href='chat.php?friend=<?= $row['username'] ?>'>💬 Chat</a> |
        <a href='block_user.php?username=<?= $row['username'] ?>'>🚫 Block/Unblock</a> |
        <a href='unfriend.php?username=<?= $row['username'] ?>' onclick="return confirm('Unfriend this user?');">❌ Unfriend</a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>You don't have any friends yet.</p>
  <?php endif; ?>
</div>
