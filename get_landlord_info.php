<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

$tenantCode = $_GET['query'];

// Replace with your database connection details
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];

// Perform the database query to fetch tenant_name, currency, and price
$sql = "SELECT tenant_name, landlord_name, security_deposit, currency, paid_landlord, pay_frequency, location, `condition`, realestate_number, from_date, to_date, from_date_landlord, to_date_landlord, type FROM rent_system WHERE tenant_code = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $tenantCode);
$stmt->execute();
$stmt->bind_result($tenantName, $landlord_name, $security_deposit, $currency, $price, $pay_frequency, $location, $condition, $realestate_number,$from_date,$to_date,$from_date_landlord, $to_date_landlord, $type);

if ($stmt->fetch()) {

    if ($currency === 'iqd'){
        $currency = $translations['iqd'];
    }else{
        $currency = $translations['usd'];
    }
    
    header('Content-Type: application/json');
    echo json_encode(['tenant_name' => $tenantName, 'landlord_name' => $landlord_name, 'security_deposit' => $security_deposit, 'currency' => $currency, 'price' => $price, 'location' => $location, 'realestate_number' => $realestate_number, 'pay_frequency' => $pay_frequency, 'condition' => $condition,'from_date' => $from_date, 'from_date_landlord' => $from_date_landlord, 'to_date' => $to_date, 'to_date_landlord' => $to_date_landlord, 'type' => $type]);
} else {
    // Return an error message if no result found
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Tenant not found']);
}

// Close the database connection
$stmt->close();
$conn->close();
?>
