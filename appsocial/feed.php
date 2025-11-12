<?php
session_start();
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$limit = 5; // Posts per page
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Fetch paginated posts
$sql = "SELECT posts.content, posts.created_at, users.username
        FROM posts
        JOIN users ON posts.user_id = users.id
        WHERE posts.user_id = ? OR posts.user_id IN (
            SELECT CASE 
                WHEN sender_id = ? THEN receiver_id
                ELSE sender_id
            END AS friend_id
            FROM friend_requests
            WHERE (sender_id = ? OR receiver_id = ?) AND status = 'accepted'
        )
        ORDER BY posts.created_at DESC
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("iiiiii", $user_id, $user_id, $user_id, $user_id, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php require 'partials/_nav.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-container">
  <h2>Feed</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="message-list" style="margin-bottom: 1em; padding: 1em; background: #f9f9f9; border-radius: 6px;">
        <strong><?= htmlspecialchars($row['username']) ?></strong>
        <p><?= nl2br(htmlspecialchars($row['content'])) ?></p>
        <small><?= date("d M, Y h:i A", strtotime($row['created_at'])) ?></small>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No posts to show.</p>
  <?php endif; ?>

  <?php
  // Count total posts
  $count_sql = "SELECT COUNT(*) AS total FROM posts
                WHERE user_id = ? OR user_id IN (
                  SELECT CASE 
                      WHEN sender_id = ? THEN receiver_id
                      ELSE sender_id
                  END AS friend_id
                  FROM friend_requests
                  WHERE (sender_id = ? OR receiver_id = ?) AND status = 'accepted'
              )";
  $count_stmt = $conn->prepare($count_sql);
  $count_stmt->bind_param("iiii", $user_id, $user_id, $user_id, $user_id);
  $count_stmt->execute();
  $count_result = $count_stmt->get_result();
  $total = $count_result->fetch_assoc()['total'];
  $total_pages = ceil($total / $limit);
  ?>

  <?php if ($total_pages > 1): ?>
    <div style="text-align:center; margin-top:1em;">
      <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?= $i ?>" style="margin: 0 5px; <?= $i == $page ? 'font-weight:bold;' : '' ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
