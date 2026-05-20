<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $id = $_POST['id'];
  $reply = $_POST['reply'];

 $conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $sql = "UPDATE queries SET reply = ?, status = 'Replied' WHERE id = ?";
  $stmt = $conn->prepare($sql);
  $stmt->bind_param("si", $reply, $id);
  $stmt->execute();
  $stmt->close();
  $conn->close();

  header("Location: admin.php");
  exit();
}
?>
