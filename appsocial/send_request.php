<?php
session_start();
include 'partials/_dbconnect.php';
if (!isset($_SESSION['user_id'])) {
    die("Login required.");
}
$user_id = $_SESSION['user_id'];

// Handle request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['receiver_id'])) {
    $receiver_id = $_POST['receiver_id'];
    $stmt = $conn->prepare("INSERT INTO friend_requests (sender_id, receiver_id, status) VALUES (?, ?, 'pending')");
    $stmt->bind_param("ii", $user_id, $receiver_id);
    if ($stmt->execute()) {
        echo "<div class='message success'>Friend request sent.</div>";
    } else {
        echo "<div class='message error'>Failed to send request.</div>";
    }
}

// Fetch users (excluding current and already requested/friended)
$sql = "SELECT id, username FROM users 
        WHERE id != ? AND id NOT IN (
            SELECT receiver_id FROM friend_requests WHERE sender_id = ?
            UNION
            SELECT sender_id FROM friend_requests WHERE receiver_id = ?
        )";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iii", $user_id, $user_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php require 'partials/_nav.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-container">
  <h2>Send Friend Request</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <form method="POST" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <span><?= htmlspecialchars($row['username']) ?></span>
        <input type="hidden" name="receiver_id" value="<?= $row['id'] ?>">
        <button type="submit">Send Request</button>
      </form>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No new users to send request.</p>
  <?php endif; ?>
</div>
