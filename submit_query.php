<?php
session_start();

// ✅ Ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username']; // always from session

// Connect to DB
$conn = new mysqli("sql105.infinityfree.com", "if0_39907286", "aXRyOOPPlVcikD3", "if0_39907286_contact_form"); 

if ($conn->connect_error) die("DB connection failed: " . $conn->connect_error);

// ✅ Collect form data safely
$name     = trim($_POST['name']);
$branch   = trim($_POST['branch']);
$section  = trim($_POST['section']);
$roll     = trim($_POST['roll']);
$phone    = trim($_POST['phone']);
$queryTxt = trim($_POST['query']);

// ✅ Insert query into DB
$sql = "INSERT INTO queries (username, name, branch, section, roll, phone, query, status, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $username, $name, $branch, $section, $roll, $phone, $queryTxt);

if ($stmt->execute()) {
    // Redirect back to user.php with success
    header("Location: user.php?success=1");
    exit();
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
