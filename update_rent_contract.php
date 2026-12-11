<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: user_database.php");
  exit();
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

if (!isset($_POST['id'])) {
  header("Location: user_database.php");
  exit();
}
$id = $_POST['id'];
$landlord_name = $_POST['landlord_name'];
$tenant_name = $_POST['tenant_name'];
$area = $_POST['area'];
$realestate_number = $_POST['realestate_number'];
$condition = $_POST['condition'];
$duration = $_POST['duration'];
$realestate_use = $_POST['realestate_use'];
$pay_frequency = $_POST['pay_frequency'];
$price = $_POST['price'];
$paid = $_POST['paid'];
$late_payment_fine = $_POST['late_payment_fine'];
$security_deposit = $_POST['security_deposit'];
$currency = $_POST['usd_iqd'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$extra_clause = $row['extra_clause'];
$note = $_POST['note'];
$last_edit = $_SESSION['username_kurdish'];
$updateQuery = "UPDATE rent_contract SET";

if (isset($landlord_name)) {
  $updateQuery .= " landlord_name = '$landlord_name',";
}

if (isset($tenant_name)) {
  $updateQuery .= " tenant_name = '$tenant_name',";
}

if (isset($area)) {
  $updateQuery .= " area = '$area',";
}

$updateQuery .= " currency = '$currency',";

if (isset($realestate_number)) {
  $updateQuery .= " realestate_number = '$realestate_number',";
}

if (isset($condition)) {
  $updateQuery .= " `condition` = '$condition',";
}

if (isset($duration)) {
  $updateQuery .= " duration = '$duration',";
}

if (isset($realestate_use)) {
  $updateQuery .= " realestate_use = '$realestate_use',";
}

if (isset($pay_frequency)) {
  $updateQuery .= " pay_frequency = '$pay_frequency',";
}

if (isset($price)) {
  $updateQuery .= " price = '$price',";
}

if (isset($paid)) {
  $updateQuery .= " paid = '$paid',";
}

if (isset($late_payment_fine)) {
  $updateQuery .= " late_payment_fine = '$late_payment_fine',";
}

if (isset($security_deposit)) {
  $updateQuery .= " security_deposit = '$security_deposit',";
}

if (!empty($start_date)) {
  $updateQuery .= " start_date = '$start_date',";
}

if (!empty($end_date)) {
  $updateQuery .= " end_date = '$end_date',";
}

if (isset($extra_clause)) {
  $updateQuery .= " extra_clause = '$extra_clause',";
}

if (isset($note)) {
  $updateQuery .= " note = '$note',";
}

$updateQuery .= " last_edit = '$last_edit',";
$updateQuery = rtrim($updateQuery, ",");

$updateQuery .= " WHERE id = '$id'";

if ($conn->query($updateQuery) === TRUE) {
  header("Location: rent_contract_print_search.php?id=$id");
  exit();
} else {
  echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
