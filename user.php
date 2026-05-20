<?php
session_start();
if (!isset($_SESSION['username'])) {
  header("Location: index.php"); // redirect if not logged in
  exit();
}
$username = $_SESSION['username'];

// Connect to DB
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

if ($conn->connect_error) die("DB connection failed");

// ✅ Always filter by the logged-in username only
$sql = "SELECT * FROM queries WHERE username = ? ORDER BY created_at DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$previousQuery = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Query Form</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .user-page-container {
      display: flex;
      gap: 30px;
      flex-wrap: wrap;
      justify-content: center;
      align-items: flex-start;
    }

    .query-status-preview {
      background: rgba(255,255,255,0.4);
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
      width: 360px;
      color: #3a005f;
      font-size: 16px;
    }

    .query-status-preview h3 {
      margin-top: 0;
      color: #3a005f;
      font-size: 22px;
      border-bottom: 2px solid #720072;
      padding-bottom: 6px;
    }

    .query-status-preview div {
      margin-bottom: 10px;
    }

    .query-status-preview strong {
      color: black;
    }

    .query-box {
      white-space: pre-wrap;
      background: rgba(255,255,255,0.3);
      padding: 10px;
      border-radius: 10px;
    }

    .reply-box {
      background: rgba(180, 255, 200, 0.2);
      padding: 10px;
      border-left: 4px solid green;
      border-radius: 8px;
    }

    @media (max-width: 900px) {
      .user-page-container {
        flex-direction: column;
        align-items: center;
      }
    }
  </style>
</head>
<body>
 <a href="home.php" class="home-button">
  <img src="logo.png" alt="Home" class="home-logo">
</a>

  <div class="container user-page-container">

    <!-- LEFT SIDE: QUERY SUBMISSION FORM -->
    <div class="box">
      <div class="username-banner">
        Welcome <?php echo htmlspecialchars($username); ?>
      </div>

      <h2>Submit Your Query</h2>
      <form method="POST" action="submit_query.php">
        <!-- ✅ username always comes from session -->
        <input type="hidden" name="username" value="<?php echo htmlspecialchars($username); ?>">

        <input name="name" type="text" placeholder="Name" required class="uppercase">
        <select name="branch" required>
          <option value="">Select Branch</option>
          <option>Computer Science</option>
          <option>Mechanical</option>
          <option>Electrical</option>
          <option>Civil</option>
        </select>
        <input name="section" type="text" placeholder="Section" required class="uppercase">
        <input name="roll" type="text" placeholder="Roll Number" required class="uppercase">
        <input name="phone" type="tel" placeholder="+91 00000 00000" required oninput="formatPhone(this)">
        <textarea name="query" placeholder="Your Query" rows="4" required></textarea>
        <button type="submit">Submit</button>
      </form>
    </div>

    <!-- RIGHT SIDE: QUERY STATUS PREVIEW (IF EXISTS) -->
    <?php if ($previousQuery): ?>
    <div class="query-status-preview">
      <h3>Your Latest Query</h3>
      <!-- ✅ Show both Username (session) and Name (form input) -->
      <div><strong>Username:</strong> <?php echo htmlspecialchars($previousQuery['username']); ?></div>
      <div><strong>Name:</strong> <?php echo htmlspecialchars($previousQuery['name']); ?></div>
      <div><strong>Roll:</strong> <?php echo htmlspecialchars($previousQuery['roll']); ?></div>
      <div><strong>Status:</strong> <?php echo htmlspecialchars($previousQuery['status']); ?></div>
      <div><strong>Query:</strong></div>
      <div class="query-box"><?php echo nl2br(htmlspecialchars($previousQuery['query'])); ?></div>

      <?php if (!empty($previousQuery['reply'])): ?>
        <div style="margin-top: 12px;"><strong>Admin Reply:</strong></div>
        <div class="reply-box"><?php echo nl2br(htmlspecialchars($previousQuery['reply'])); ?></div>
      <?php endif; ?>
    </div>
    <?php endif; ?>
  </div>

  <script>
    function formatPhone(input) {
      let digits = input.value.replace(/\D/g, '');
      if (digits.startsWith("91")) digits = digits.slice(2);
      if (digits.length > 10) digits = digits.slice(0, 10);
      if (digits.length > 5) {
        input.value = "+91 " + digits.slice(0, 5) + " " + digits.slice(5);
      } else if (digits.length > 0) {
        input.value = "+91 " + digits;
      } else {
        input.value = "+91 ";
      }
    }
  </script>
</body>
</html>
