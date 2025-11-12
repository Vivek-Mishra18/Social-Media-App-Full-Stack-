<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'partials/_dbconnect.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['friend'])) {
    header("Location: friends_list.php");
    exit;
}

$current_user_id = $_SESSION['user_id'];
$friend_username = $_GET['friend'];

// Get friend's ID
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $friend_username);
$stmt->execute();
$result = $stmt->get_result();
if (!$friend = $result->fetch_assoc()) {
    echo "User not found.";
    exit;
}
$friend_id = $friend['id'];

// Check friendship
$check = $conn->prepare("SELECT * FROM friend_requests 
                         WHERE ((sender_id=? AND receiver_id=?) OR (sender_id=? AND receiver_id=?)) 
                         AND status='accepted'");
$check->bind_param("iiii", $current_user_id, $friend_id, $friend_id, $current_user_id);
$check->execute();
if ($check->get_result()->num_rows === 0) {
    echo "Access denied. You're not friends.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Chat with <?= htmlspecialchars($friend_username) ?></title>
  <link rel="stylesheet" href="style.css">
 <style>
.chat-box {
  max-width: 700px;
  margin: 4em auto;
  background: white;
  padding: 2em;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}

.chat-box h2 {
  margin-bottom: 1em;
}

.message-list {
  max-height: 300px;
  overflow-y: auto;
  list-style: none;
  padding: 0;
  margin-bottom: 1em;
}

.message-list li {
  padding: 0.5em;
  margin-bottom: 6px;
  border-radius: 6px;
  max-width: 80%;
  word-wrap: break-word;
}

.me {
  background-color: #dcfce7;
  text-align: right;
  margin-left: auto;
}

.them {
  background-color: #e2e8f0;
  text-align: left;
  margin-right: auto;
}

#chat-form {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 1em;
}

#message {
  flex-grow: 1;
  min-width: 0;
  padding: 14px 16px;
  font-size: 18px;
  border: 1px solid #ccc;
  border-radius: 8px;
  background-color: white;
  color: #333;
  height: 50px;
  box-sizing: border-box;
}

#chat-form button {
  padding: 14px 24px;
  font-size: 16px;
  font-weight: bold;
  background-color: #6366f1;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  white-space: nowrap;
  height: 50px;
  box-sizing: border-box;
}

#chat-form button:hover {
  background-color: #4f46e5;
}

@media (max-width: 600px) {
  #chat-form {
    flex-direction: column;
  }

  #message,
  #chat-form button {
    width: 100%;
  }
}
</style>

</head>
<body>
<?php require 'partials/_nav.php'; ?>

<div class="chat-box">
  <h2>Chat with <?= htmlspecialchars($friend_username) ?></h2>
  <ul class="message-list" id="chat-messages">
    <!-- Messages will load here -->
  </ul>
  <form id="chat-form">
  <input type="text" id="message" name="message" placeholder="Type your message..." required>
  <button type="submit">Send</button>
</form>

</div>

<script>
  const friendId = <?= json_encode($friend_id) ?>;

  function loadMessages() {
    fetch('load_messages.php?friend_id=' + friendId)
      .then(res => res.json())
      .then(data => {
        const chatBox = document.getElementById('chat-messages');
        chatBox.innerHTML = '';
        data.forEach(msg => {
          const li = document.createElement('li');
          li.className = msg.from_self ? 'me' : 'them';
          li.textContent = msg.message;
          chatBox.appendChild(li);
        });
        chatBox.scrollTop = chatBox.scrollHeight;
      });
  }

  document.getElementById('chat-form').addEventListener('submit', function(e) {
    e.preventDefault();
    const msg = document.getElementById('message').value.trim();
    if (!msg) return;

    fetch('send_message.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'to_id=' + friendId + '&message=' + encodeURIComponent(msg)
    }).then(() => {
      document.getElementById('message').value = '';
      loadMessages();
    });
  });

  loadMessages();
  setInterval(loadMessages, 2000);
</script>

</body>
</html>
