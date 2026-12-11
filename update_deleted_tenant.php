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
  // Invalid request, tenant_code parameter is missing
  http_response_code(400);
  exit();
}

$deleted_username = $_POST['tenant_code'];

// Perform the update in the database
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Prepare and execute the update query
$stmt = $conn->prepare("UPDATE rent_system SET deleted = 1 WHERE tenant_code = ?");
$stmt->bind_param("s", $deleted_username);
$stmt->execute();
$stmt->close();

// Close the database connection
$conn->close();

// Return a success response
http_response_code(200);
?>
