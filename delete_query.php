<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
  $id = intval($_POST['id']);

$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

  if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

  $stmt = $conn->prepare("DELETE FROM queries WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  $stmt->close();
  $conn->close();
}

header("Location: admin.php");
exit();
?>
