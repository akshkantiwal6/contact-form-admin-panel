<?php
session_start();

// === DB connection ===
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$error = "";

// === Admin Login ===
if (isset($_POST['admin_login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === "akio" && $password === "23august") {
        $_SESSION['admin'] = $username;
        header("Location: admin.php");
        exit();
    } else {
        $error = "❌ Invalid Admin Credentials!";
    }
}

// === User Login ===
if (isset($_POST['user_login'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $row['username']; // ✅ secure
            header("Location: user.php");
            exit();
        } else {
            $error = "❌ Invalid Password!";
        }
    } else {
        $error = "❌ User not found!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Page</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<a href="index.php" class="home-button">
  <img src="logo.png" alt="Home" class="home-logo">
</a>

<div class="container">

  <!-- User Login Box -->
  <div class="box">
    <h2>User Login</h2>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Enter Username" required>
      
      <div class="password-wrapper">
        <input type="password" name="password" placeholder="Enter Password" id="user-pass" required>
        <span class="toggle-eye" onclick="togglePassword('user-pass', this)">👁</span>
      </div>

      <button type="submit" name="user_login" class="login-btn">Login</button>
    </form>

    <!-- Forgot Password Link -->
    <p>
      <a href="forgot_password.php">Forgot Password?</a>
    </p>

    <p>
      New user? <a href="register.php">Register here</a>
    </p>
  </div>

  <!-- Admin Login Box -->
  <div class="box">
    <h2>Admin Login</h2>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Enter Admin Username" required>

      <div class="password-wrapper">
        <input type="password" name="password" placeholder="Enter Admin Password" id="admin-pass" required>
        <span class="toggle-eye" onclick="togglePassword('admin-pass', this)">👁</span>
      </div>

      <button type="submit" name="admin_login" class="login-btn">Login</button>
    </form>
  </div>
</div>

<?php if (!empty($error)) { echo "<p class='error'>$error</p>"; } ?>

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
