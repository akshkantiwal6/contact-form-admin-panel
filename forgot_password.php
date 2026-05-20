<?php
session_start();

// DB connection
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

// Reset password
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $new_password = trim($_POST['new_password']);

    // Hash new password
    $hashed = password_hash($new_password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET password=? WHERE username=?");
    $stmt->bind_param("ss", $hashed, $username);

    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $message = "✅ Password reset successfully! <a href='index.php'>Login here</a>";
    } else {
        $message = "❌ Username not found!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.php" class="home-button">
  <img src="logo.png" alt="Home" class="home-logo">
</a>

<div class="container">
  <div class="box">
    <h2>Reset Password</h2>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Enter Username" required>
      <input type="password" name="new_password" placeholder="Enter New Password" required>
      <button type="submit" class="login-btn">Reset</button>
    </form>
    <?php if (!empty($message)) { echo "<p style='text-align:center; margin-top:10px;'>$message</p>"; } ?>
  </div>
</div>

</body>
</html>
