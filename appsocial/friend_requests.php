<?php
session_start();
include 'partials/_dbconnect.php';
if (!isset($_SESSION['user_id'])) {
    die("Login required.");
}
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $request_id = $_POST['request_id'];
    $action = $_POST['action'];
    if (in_array($action, ['accept', 'reject'])) {
        $new_status = $action === 'accept' ? 'accepted' : 'rejected';
        $stmt = $conn->prepare("UPDATE friend_requests SET status=? WHERE id=? AND receiver_id=?");
        $stmt->bind_param("sii", $new_status, $request_id, $user_id);
        $stmt->execute();
    }
}

$sql = "SELECT fr.id, u.username FROM friend_requests fr
        JOIN users u ON fr.sender_id = u.id
        WHERE fr.receiver_id = ? AND fr.status = 'pending'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php require 'partials/_nav.php'; ?>
<link rel="stylesheet" href="style.css">

<div class="form-container">
  <h2>Pending Friend Requests</h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <form method="POST" class="request-row">
  <span><?= htmlspecialchars($row['username']) ?></span>
  <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
  <div class="button-group">
    <button name="action" value="accept" class="btn-accept">Accept</button>
    <button name="action" value="reject" class="btn-reject">Reject</button>
  </div>
</form>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No pending requests.</p>
  <?php endif; ?>
</div>
