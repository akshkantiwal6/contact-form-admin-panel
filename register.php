<?php
session_start();

// === DB connection ===
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$msg = "";
$error = "";

// === Handle Register Form ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // check if user already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $stmt->bind_param("ss", $username, $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error = "⚠️ Username or Email already taken!";
    } else {
        $stmt->close();

        // insert new user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            $msg = "✅ Registered successfully! You can now <a href='index.php'>Login</a>";
        } else {
            $error = "❌ Registration failed. Try again.";
        }
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>User Registration</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .success { color: green; text-align: center; margin-top: 10px; }
    .error { color: red; text-align: center; margin-top: 10px; }
  </style>
</head>
<body>

<!-- 🏠 Home button with logo -->
<a href="index.php" class="home-button">
  <img src="logo.png" alt="Home" class="home-logo">
</a>

<div class="container">
  <div class="box">
    <h2>Register</h2>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Choose Username" required>
      <input type="email" name="email" placeholder="Enter Email" required>

      <div class="password-wrapper">
        <input type="password" name="password" placeholder="Choose Password" id="reg-pass" required>
        <span class="toggle-eye" onclick="togglePassword('reg-pass', this)">👁</span>
      </div>

      <button type="submit" name="register" class="login-btn">Register</button>
    </form>
    <p style="text-align:center; margin-top:10px;">
      Already have an account? <a href="index.php">Login</a>
    </p>

    <?php 
      if (!empty($msg)) echo "<p class='success'>$msg</p>"; 
      if (!empty($error)) echo "<p class='error'>$error</p>"; 
    ?>
  </div>
</div>

<script>
function togglePassword(id, el) {
  const pass = document.getElementById(id);
  if (pass.type === "password") {
    pass.type = "text";
    el.textContent = "🙈";
  } else {
    pass.type = "password";
    el.textContent = "👁";
  }
}
</script>

</body>
</html>
