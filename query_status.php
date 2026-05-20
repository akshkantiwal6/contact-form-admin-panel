<?php
session_start();
$username = $_SESSION['username'] ?? '';

// DB connection
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch latest query by this user
$sql = "SELECT * FROM queries WHERE username = ? ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Query Status</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .reply-popup {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%) scale(0.5);
      padding: 20px;
      background: #fff;
      border: 2px solid #3a005f;
      border-radius: 12px;
      box-shadow: 0 0 20px rgba(90, 0, 150, 0.6);
      opacity: 0;
      transition: all 0.5s ease;
    }
    .reply-popup.show {
      transform: translate(-50%, -130%) scale(1);
      opacity: 1;
    }
  </style>
</head>
<body>
  <a href="home.php" class="home-button">
  <img src="logo.png" alt="Home" class="home-logo">
</a>


  <div class="container faded query-status-box">
    <h2>Query Status</h2>
    <div class="user-details">
      <div><strong>Name:</strong> <span><?php echo $data['name'] ?? '—'; ?></span></div>
      <div><strong>Branch:</strong> <span><?php echo $data['branch'] ?? '—'; ?></span></div>
      <div><strong>Section:</strong> <span><?php echo $data['section'] ?? '—'; ?></span></div>
      <div><strong>Roll Number:</strong> <span><?php echo $data['roll'] ?? '—'; ?></span></div>
      <div><strong>Phone:</strong> <span><?php echo $data['phone'] ?? '—'; ?></span></div>
      <div><strong>Your Query:</strong></div>
      <div class="scroll-query-box"><?php echo $data['query'] ?? '—'; ?></div>
    </div>

    <div class="status-box" id="statusBox">
      <div class="status-label-text">Status:</div>
      <div class="status-label"><?php echo $data['status'] ?? 'Not Seen'; ?></div>
    </div>

    <?php if (!empty($data['reply'])): ?>
      <div class="reply-popup" id="replyPopup">
        <strong>Admin Reply:</strong><br>
        <?php echo nl2br(htmlspecialchars($data['reply'])); ?>
      </div>
    <?php endif; ?>
  </div>

  <script>
    window.onload = () => {
      const popup = document.getElementById("replyPopup");
      if (popup) {
        setTimeout(() => {
          popup.classList.add("show");
        }, 800);
      }
    };
  </script>
</body>
</html>
