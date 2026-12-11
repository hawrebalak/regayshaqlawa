<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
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

  // Escape user input for security
  $username = $conn->real_escape_string($_SESSION['username']);
  $username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
  $branch = $conn->real_escape_string($_SESSION['branch']);
  $contractor_phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
  $date = $_SESSION['date'] = date('Y-m-d');
  $time = date('H:i:s');
  $buyer_name = $conn->real_escape_string($_POST['buyer_name']);
  $buyer_phone_number = $conn->real_escape_string($_POST['buyer_phone_number']);
  $location = $conn->real_escape_string($_POST['location']);
  $exact_location = $conn->real_escape_string($_POST['exact_location']);
  $case = 'sell_ask';
  $condition = $conn->real_escape_string($_POST['condition']);

  if ($_POST['type'] === $translations['other']) {
      $type = $conn->real_escape_string($_POST['custom_text']);
  } else {
      $type = $conn->real_escape_string($_POST['type']);
  }
  
  if ($_POST['type'] === $translations['apartment']) {
      $apartment_type = $conn->real_escape_string($_POST['apartment_type']);;
  } else {
      $apartment_type = '';
  }

  $area = $conn->real_escape_string($_POST['area']);
  $price = $conn->real_escape_string($_POST['price']);
  $note = $conn->real_escape_string($_POST['note']);

  // Insert the value into the database
  $sql = "INSERT INTO ask_publish (username, username_kurdish, branch, contractor_phone_number, date, time, name, phone_number, location, exact_location, `condition`, `case`, type, apartment_type, area, price, note)
  VALUES ('$username', '$username_kurdish', '$branch', '$contractor_phone_number', '$date', '$time', '$buyer_name', '$buyer_phone_number', '$location', '$exact_location', '$condition', '$case', '$type', '$apartment_type', '$area', '$price', '$note')";
 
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
              <li><a href='sell_ask.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['added_successfully']."</p>";
  exit();
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();

}
?>
