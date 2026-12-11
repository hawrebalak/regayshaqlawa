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
    require_once('special/ask_publish_code.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
  
    $sqlLatestCode = "SELECT code FROM ask_publish WHERE deleted = 0 AND provided = 0 ORDER BY code";
    $result = $conn->query($sqlLatestCode);

    $existingCodes = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $existingCodes[] = (int)preg_replace('/[^0-9]/', '', $row['code']);
        }
    }
    $newNumericPart = 1;
    
    while (in_array($newNumericPart, $existingCodes)) {
        $newNumericPart++;
    }
    
    $newCode = code . $newNumericPart;

    $username = $conn->real_escape_string($_SESSION['username']);
    $username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
    $branch = $conn->real_escape_string($_SESSION['branch']);
    $contractor_phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
    $date = $_SESSION['date'] = date('Y-m-d');
    $time = date('H:i:s');
    $landlord_name = $conn->real_escape_string($_POST['landlord_name']);
    $landlord_phone_number = $conn->real_escape_string($_POST['landlord_phone_number']);
    $location = $conn->real_escape_string($_POST['location']);
    $exact_location = $conn->real_escape_string($_POST['exact_location']);
    $case = 'rent_publish';
    $condition = $conn->real_escape_string($_POST['condition']);

    if ($_POST['type'] === $translations['other']) {
        $type = $conn->real_escape_string($_POST['custom_text']);
    } else {
        $type = $conn->real_escape_string($_POST['type']);
    }
  
    if ($_POST['type'] === $translations['apartment']) {
        $apartment_type = $conn->real_escape_string($_POST['apartment_type']);
    } else {
        $apartment_type = '';
    }

    $realestate_number = $conn->real_escape_string($_POST['realestate_number']);
    $area = $conn->real_escape_string($_POST['area']);
    $price = $conn->real_escape_string($_POST['price']);
    $note = $conn->real_escape_string($_POST['note']);
  
    $tmp_name = $_FILES['photo']['tmp_name'];
    $file_name = $newCode . '.jpg';
    $file_size = $_FILES['photo']['size'];
    $maxSize = 5 * 1024 * 1024; // 5MB
      
      if ($file_size <= $maxSize) {
          $upload_dir = 'ask_publish_photos/';
          move_uploaded_file($tmp_name, $upload_dir . $file_name);
          $sql = "INSERT INTO ask_publish (username, username_kurdish, code, branch, contractor_phone_number, date, time, name, phone_number, location, exact_location, `condition`, `case`, type, apartment_type, realestate_number, area, price, note)
  VALUES ('$username', '$username_kurdish', '$newCode', '$branch', '$contractor_phone_number', '$date', '$time', '$landlord_name', '$landlord_phone_number', '$location', '$exact_location', '$condition', '$case', '$type', '$apartment_type', '$realestate_number', '$area', '$price', '$note')";
 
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
              <li><a href='rent_publish.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['added_successfully']."<br>".$translations['code'].": $newCode </p>";
  exit();
 }
    } else {
        echo"<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='rent_publish.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['photo_size_limit']."</p>";
      exit();
    }

// Close the database connection
$conn->close();

}
?>
