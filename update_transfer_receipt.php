<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}
?>





<?php
// update_deleted.php

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Database credentials
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Update the 'deleted' column in the database
    $sql = "UPDATE receipt SET transfer = 1 WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {
        // Optional: Output a success message or any desired response
        echo "Record updated successfully";
    } else {
        // Optional: Output an error message or handle the error
        echo "Error updating record: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
}
?>
