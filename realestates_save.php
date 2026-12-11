<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
  header("Location: user_database.php");
  exit();
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];

?>


<?php
if(!empty($_POST)) {
  require_once('special/database_connection.php');
  $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
  mysqli_set_charset($conn, "utf8");
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

$username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
$username = $conn->real_escape_string($_SESSION['username']);
$contractor_phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
$name = $conn->real_escape_string($_POST['name']);
$phone_number_1 = $conn->real_escape_string($_POST['phone_number_1']);
$phone_number_2 = $conn->real_escape_string($_POST['phone_number_2']);
$location = trim($conn->real_escape_string($_POST['location']));
$exact_location = trim($conn->real_escape_string($_POST['exact_location']));
$company = $_POST['company'];
$realestate_name = trim($conn->real_escape_string($_POST['realestate_name']));


$sql = "INSERT INTO realestates (
    username, username_kurdish, contractor_phone_number, name, realestate_name, phone_number_1, phone_number_2, location, exact_location, company)
  VALUES (
    '$username', '$username_kurdish', '$contractor_phone_number', '$name', '$realestate_name', '$phone_number_1', '$phone_number_2', '$location', '$exact_location', '$company')";
    
 if ($conn->query($sql) === TRUE) {
  echo"<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='realestates.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['added_successfully']."</p>";
  exit(); // Ensure the current script stops executing after the redirect
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();

}
?>