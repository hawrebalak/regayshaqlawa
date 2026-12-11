<?php
// Include the database connection code or any other required configuration

// Perform a database query to get the row count
require_once('database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

$count_sql = "SELECT COUNT(*) AS row_count FROM rent_system WHERE deleted = 0";
$result = $conn->query($count_sql);
$row = $result->fetch_assoc();
$rowCount = $row['row_count'];

$row_limit = 50;

$row_remaining = $row_limit - $rowCount;
echo $row_remaining;
?>
