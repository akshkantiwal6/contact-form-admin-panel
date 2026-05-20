<?php
session_start();

// LOGIN CHECK
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['admin_id'])) {
  $username = $_POST['admin_id'] ?? '';
  $password = $_POST['admin_pass'] ?? '';

  if ($username === 'akio' && $password === '23august') {
    $_SESSION['admin_logged_in'] = true;
  } else {
    echo "<script>alert('Invalid admin credentials');window.location.href='index.php';</script>";
    exit();
  }
}

// Check session
if (!isset($_SESSION['admin']) && (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true)) {
  header("Location: index.php");
  exit();
}

// DB CONNECTION
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

if ($conn->connect_error) die("DB connection failed");

$search = $_GET['search'] ?? '';
$filter = "%$search%";

$sql = "SELECT * FROM queries WHERE name LIKE ? OR roll LIKE ? OR username LIKE ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $filter, $filter, $filter);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'header.php'; ?>
</head>
<body>
  <a href="home.php" class="home-button">
    <img src="logo.png" alt="Home" class="home-logo">
  </a>

  <div class="admin-container">
    <h2>Admin Dashboard - Student Queries</h2>

    <!-- SEARCH BAR -->
    <div class="search-bar">
      <form method="GET">
        <input type="text" name="search" placeholder="Search by Username, Name or Roll Number" value="<?php echo htmlspecialchars($search); ?>">
        <button type="submit">Search</button>
      </form>
    </div>

    <!-- QUERY TABLE -->
    <table>
      <thead>
        <tr>
          <th>Username</th>
          <th>Name</th>
          <th>Branch</th>
          <th>Section</th>
          <th>Roll</th>
          <th>Phone</th>
          <th>Query</th>
          <th>Status</th>
          <th>Reply</th>
          <th>Delete</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['username']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['branch']); ?></td>
          <td><?php echo htmlspecialchars($row['section']); ?></td>
          <td><?php echo htmlspecialchars($row['roll']); ?></td>
          <td><?php echo htmlspecialchars($row['phone']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($row['query'])); ?></td>
          <td><?php echo htmlspecialchars($row['status']); ?></td>
          <td>
            <form method="POST" action="reply.php">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <textarea name="reply" rows="3" required><?php echo htmlspecialchars($row['reply']); ?></textarea>
              <button type="submit">Send</button>
            </form>
          </td>
          <td>
            <form method="POST" action="delete_query.php" onsubmit="return confirm('Delete this query?');">
              <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
              <button class="delete-icon-btn" type="submit">🗑️</button>
            </form>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>

  <?php include 'footer.php'; ?>
</body>
</html>
