<?php
$conn = new mysqli('localhost', 'root', '', 'test');
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$name = htmlspecialchars(trim($_POST['name']));
$email = htmlspecialchars(trim($_POST['email']));
$summary = htmlspecialchars(trim($_POST['summary']));
$description = htmlspecialchars(trim($_POST['description']));
$environment = htmlspecialchars(trim($_POST['environment']));
$priority = htmlspecialchars(trim($_POST['priority']));

$stmt = $conn->prepare("INSERT INTO reportbug (name, email,  summary, description, environment, priority) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $name, $email, $summary, $description, $environment, $priority);

if ($stmt->execute()) {
  echo "<script>  window.location.href='reportsuccess.html';</script>";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
