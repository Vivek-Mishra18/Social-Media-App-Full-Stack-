<?php
session_start();
if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] != true){
    header("location: login.php");
    exit;
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Welcome - <?php echo $_SESSION['username'] ?></title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php require 'partials/_nav.php'; ?>

<div class="dashboard-container">
  <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 👋</h2>

  <div class="dashboard-cards">
    <a href="send_request.php" class="dashboard-card">📤 Send Friend Request</a>
    <a href="friend_requests.php" class="dashboard-card">📨 Friend Requests</a>
    <a href="friends_list.php" class="dashboard-card">👥 My Friends</a>
  </div>
</div>
</body>
</html>
