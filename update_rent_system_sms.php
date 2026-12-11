<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: user_database.php");
  exit();
}
?>

<?php

if (!isset($_POST['tenant_code'])) {
  // Invalid request, username parameter is missing
  http_response_code(400);
  exit();
}

$stopped_sms = $_POST['tenant_code'];

// Perform the update in the database
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check the current status of 'deleted' column
$stmt = $conn->prepare("SELECT sms FROM rent_system WHERE tenant_code = ?");
$stmt->bind_param("s", $stopped_sms);
$stmt->execute();
$stmt->bind_result($sms_status);
$stmt->fetch();
$stmt->close();

// Toggle the value of 'deleted' column
$new_sms_status = $sms_status == '1' ? '0' : '1';

// Prepare and execute the update query
$stmt = $conn->prepare("UPDATE rent_system SET sms = ? WHERE tenant_code = ?");
$stmt->bind_param("is", $new_sms_status, $stopped_sms);
$stmt->execute();
$stmt->close();

// Close the database connection
$conn->close();

// Return a success response
http_response_code(200);
?>
