<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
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

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $company_name = $row['company_name'];
}


mysqli_close($conn);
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
  
  $query = "SELECT * FROM company_details";
  $result = mysqli_query($conn, $query);

  while ($row = mysqli_fetch_assoc($result)) {
      $company_name_short = $row['company_name_short'];
  }

  $username = $conn->real_escape_string($_SESSION['username']);
  $username_kurdish = $_SESSION['username_kurdish'];
  $branch = $conn->real_escape_string($_SESSION['branch']);
  $phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
  $date = $_SESSION['date'] = date('Y-m-d');
  $time = date('H:i:s');
  $year = date("Y");
  $name = $conn->real_escape_string($_POST['name']);
  $amount = $conn->real_escape_string($_POST['amount']);
  $amount = str_replace(',', '', $amount);
  $cause = $conn->real_escape_string($_POST['cause']);
  $note = $conn->real_escape_string($_POST['note']);
  $receipt_case = 'receive';
  $type = $conn->real_escape_string($_POST['type']);
  $transfer = '1';
  $custom_text = $conn-> real_escape_string($_POST['custom_text']);
  
  $currencyType = $_POST['usd_iqd'];
  
  if ($currencyType === 'usd'){
      $amount_iqd = '';
      $amount_usd = $amount;
  } elseif ($currencyType === 'iqd' && $type === 'commission') {
      $amount_iqd = '';
      $amount_usd = $amount / $custom_text;
      $usd_rate = $custom_text;
  } else {
      $amount_iqd = $amount;
      $amount_usd = '';
  }
  
  
  
      $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
      $lastRecordResult = $conn->query($lastRecordYearQuery);
      if ($lastRecordResult->num_rows > 0) {
          $lastRecord = $lastRecordResult->fetch_assoc();
          if ($lastRecord['year'] == $year) {
        // Increment the last contract_number by 1
        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
          } else {
        // If the year has changed, start the contract number from 1
        $newReceiptNumber = 1;
          }
      } else {
    // If no records for the current year, start with contract number 1
    $newReceiptNumber = 1;
      }
            $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, usd_rate, year, receipt_number, transfer)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$custom_text', '$year', '$newReceiptNumber', '$transfer')";
                    if ($conn->query($sql) === TRUE) {
                        header("Location: receive_receipt_print.php");
                        exit(); 
                        } else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                            
                        }
      

// Close the database connection
$conn->close();

}
?>