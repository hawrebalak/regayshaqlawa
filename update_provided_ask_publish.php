<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
    header("Location: index.php");
    exit();
}

// Check if the request is coming via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve the ID of the record to update from the AJAX request
    $id = $_POST['id'];

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    // Check the database connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Retrieve the code and username for the given ID
    $sqlSelect = "SELECT code FROM ask_publish WHERE id = '$id'";
    $resultSelect = $conn->query($sqlSelect);

    if ($resultSelect->num_rows > 0) {
        $row = $resultSelect->fetch_assoc();
        $code = $row['code'];

        // Create the SQL query to update the "provided" status by its ID
        $sqlUpdate = "UPDATE ask_publish SET provided = 1 WHERE id = '$id'";

        // Execute the SQL query to update the "provided" status
        $resultUpdate = $conn->query($sqlUpdate);

        // Delete the corresponding photo file if the record was successfully updated
        if ($resultUpdate) {
            $photoFilePath = 'ask_publish_photos/' . $code . '.jpg';
            if (file_exists($photoFilePath)) {
                unlink($photoFilePath); // Delete the photo file
            }
        }
    }

    // Close the database connection
    $conn->close();
}
?>
