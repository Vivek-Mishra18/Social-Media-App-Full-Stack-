<?php
session_start();
include 'partials/_dbconnect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_pic'])) {
    $targetDir = "uploads/";
    if (!is_dir($targetDir)) mkdir($targetDir); // Create folder if it doesn't exist

    $filename = basename($_FILES["profile_pic"]["name"]);
    $targetFile = $targetDir . time() . "_" . $filename;

    if (move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("UPDATE users SET profile_pic=? WHERE id=?");
        $stmt->bind_param("si", $targetFile, $_SESSION['user_id']);
        $stmt->execute();
    } else {
        echo "<p>Upload failed.</p>";
    }
}

if (!isset($_GET['username'])) {
    echo "No user selected.";
    exit;
}

$username = $_GET['username'];
$stmt = $conn->prepare("SELECT id, username, dt, profile_pic FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
?>

<?php if ($user = $result->fetch_assoc()): ?>
  <div class="form-container">
    <h2>Profile of <?= htmlspecialchars($user['username']) ?></h2>
    <p>Joined on: <?= htmlspecialchars($user['dt']) ?></p>
    <img src="<?= htmlspecialchars($user['profile_pic']) ?>" width="120" height="120" style="border-radius:50%;"><br><br>

    <?php if ($_SESSION['username'] === $user['username']): ?>
      <form method="post" enctype="multipart/form-data">
        <input type="file" name="profile_pic" required>
        <button type="submit">Upload</button>
      </form>
    <?php endif; ?>
  </div>
<?php else: ?>
  <p>User not found.</p>
<?php endif; ?>
