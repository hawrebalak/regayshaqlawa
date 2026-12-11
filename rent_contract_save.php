<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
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
  $year = date("Y");
  $landlord_name = $conn->real_escape_string($_POST['landlord_name']);
  $landlord_phone_number = $conn->real_escape_string($_POST['landlord_phone_number']);
  $landlord_national_id_number = $conn->real_escape_string($_POST['landlord_national_id_number']);
  $tenant_name = $conn->real_escape_string($_POST['tenant_name']);
  $tenant_phone_number = $conn->real_escape_string($_POST['tenant_phone_number']);
  $tenant_national_id_number = $conn->real_escape_string($_POST['tenant_national_id_number']);
  $location = $conn->real_escape_string($_POST['location']);
  

  if ($_POST['type'] === 'جۆری تر') {
      $type = $conn->real_escape_string($_POST['custom_text']);
  } else {
      $type = $conn->real_escape_string($_POST['type']);
  }
  $currencyType = $_POST['usd_iqd'];
  $realestate_number = $conn->real_escape_string($_POST['realestate_number']);
  $block_number = $conn->real_escape_string($_POST['block_number']);
  $part_number = $conn->real_escape_string($_POST['part_number']);
  $area = $conn->real_escape_string($_POST['area']);
  $price = $conn->real_escape_string($_POST['price']);
  $paid = $conn->real_escape_string($_POST['paid']);
  $paid_month = $conn->real_escape_string($_POST['paid_month']);
  $late_payment_fine = $conn->real_escape_string($_POST['late_payment_fine']);
  $security_deposit = $conn->real_escape_string($_POST['security_deposit']);
  $realestate_use = $conn->real_escape_string($_POST['realestate_use']);
  $pay_frequency = $conn->real_escape_string($_POST['pay_frequency']);
  $condition = $conn->real_escape_string($_POST['condition']);
  $duration = $conn->real_escape_string($_POST['duration']);
  $start_date = $conn->real_escape_string($_POST['start_date']);
  $end_date = $conn->real_escape_string($_POST['end_date']);
  $external_contract = $conn->real_escape_string($_POST['external_contract']);
  $extra_clause = $conn->real_escape_string($_POST['extra_clause']);
  $note = $conn->real_escape_string($_POST['note']);

  $price = str_replace(['$', 'IQD' , ','], '', $price);
  $paid = str_replace(['$', 'IQD' , ','], '', $paid);
  $security_deposit = str_replace(['$', 'IQD' , ','], '', $security_deposit);
  $late_payment_fine = str_replace(['$', 'IQD' , ','], '', $late_payment_fine);

  $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(contract_number) AS last_contract_number FROM rent_contract WHERE year = '$year'";
  $lastRecordResult = $conn->query($lastRecordYearQuery);
  if ($lastRecordResult->num_rows > 0) {
      $lastRecord = $lastRecordResult->fetch_assoc();
      if ($lastRecord['year'] == $year) {
        // Increment the last contract_number by 1
        $newContractNumber = $lastRecord['last_contract_number'] + 1;
      } else {
        // If the year has changed, start the contract number from 1
        $newContractNumber = 1;
      }
  } else {
    // If no records for the current year, start with contract number 1
      $newContractNumber = 1;
  }
  
  $sql = "INSERT INTO rent_contract (
    username, username_kurdish, branch, contractor_phone_number, date, landlord_name,
    landlord_phone_number, landlord_national_id_number, tenant_name, tenant_phone_number,
    tenant_national_id_number, location, type, realestate_number, area, price,
    paid, paid_month, security_deposit, late_payment_fine, currency, realestate_use,
    pay_frequency, duration, `condition`, start_date, end_date, note, time, year, contract_number,
    block_number, part_number, external_contract, extra_clause)
  VALUES (
    '$username', '$username_kurdish', '$branch', '$contractor_phone_number', '$date',
    '$landlord_name', '$landlord_phone_number', '$landlord_national_id_number',
    '$tenant_name', '$tenant_phone_number', '$tenant_national_id_number', '$location',
    '$type', '$realestate_number', '$area', '$price', '$paid', '$paid_month',
    '$security_deposit', '$late_payment_fine', '$currencyType', '$realestate_use', '$pay_frequency',
    '$duration', '$condition', '$start_date', '$end_date', '$note', '$time', '$year', 
    '$newContractNumber', '$block_number', '$part_number', '$external_contract', '$extra_clause')";

echo "Error: " . $sql . "<br>" . $conn->error;

 if ($conn->query($sql) === TRUE) {
  // Redirect to another PHP file
  header("Location: rent_contract_print.php");
  exit(); // Ensure the current script stops executing after the redirect
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the database connection
$conn->close();

}
?>
