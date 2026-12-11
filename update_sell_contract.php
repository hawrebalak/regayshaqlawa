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
$seller_name = $_POST['seller_name'];
$buyer_name = $_POST['buyer_name'];
$area = $_POST['area'];
$price = $_POST['price'];
$paid = $_POST['paid'];
$late_payment_fine = $_POST['late_payment_fine'];
$cancelation_fine = $_POST['cancelation_fine'];
$lawyer_name = $_POST['lawyer_name'];
$providing_date = $_POST['providing_date'];
$note = $_POST['note'];
$currency = $_POST['usd_iqd'];
$extra_clause = $_POST['extra_clause'];
$updateQuery = "UPDATE sell_contract SET";

if (isset($seller_name)) {
  $updateQuery .= " seller_name = '$seller_name',";
}

if (isset($buyer_name)) {
  $updateQuery .= " buyer_name = '$buyer_name',";
}

if (isset($area)) {
  $updateQuery .= " area = '$area',";
}

$updateQuery .= " currency = '$currency',";

if (isset($price)) {
  $updateQuery .= " price = '$price',";
}

if (isset($paid)) {
  $updateQuery .= " paid = '$paid',";
}

if (isset($late_payment_fine)) {
  $updateQuery .= " late_payment_fine = '$late_payment_fine',";
}

if (isset($cancelation_fine)) {
  $updateQuery .= " cancelation_fine = '$cancelation_fine',";
}

if (isset($lawyer_name)) {
  $updateQuery .= " lawyer_name = '$lawyer_name',";
}

if (!empty($providing_date)) {
  $updateQuery .= " providing_date = '$providing_date',";
}

if (isset($extra_clause)) {
  $updateQuery .= " extra_clause = '$extra_clause',";
}

if (isset($note)) {
  $updateQuery .= " note = '$note',";
}

$updateQuery = rtrim($updateQuery, ",");

$updateQuery .= " WHERE id = '$id'";

if ($conn->query($updateQuery) === TRUE) {
    header("Location: sell_contract_print_search.php?id=$id");
    exit();
} else {
    echo "Error updating record: " . $conn->error;
}

$conn->close();
?>
