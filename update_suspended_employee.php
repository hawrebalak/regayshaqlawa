<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}
?>





<?php

if (!isset($_POST['username'])) {
  // Invalid request, username parameter is missing
  http_response_code(400);
  exit();
}

$deleted_username = $_POST['username'];

// Perform the update in the database
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check the current status of 'deleted' column
$stmt = $conn->prepare("SELECT suspended FROM credentials WHERE username = ?");
$stmt->bind_param("s", $deleted_username);
$stmt->execute();
$stmt->bind_result($deleted_status);
$stmt->fetch();
$stmt->close();

// Toggle the value of 'deleted' column
$new_deleted_status = $deleted_status == 1 ? 0 : 1;

// Prepare and execute the update query
$stmt = $conn->prepare("UPDATE credentials SET suspended = ? WHERE username = ?");
$stmt->bind_param("is", $new_deleted_status, $deleted_username);
$stmt->execute();
$stmt->close();

// Close the database connection
$conn->close();

// Return a success response
http_response_code(200);
?>
