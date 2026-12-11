<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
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

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Retrieve the username from the form input
if (!isset($_POST['username'])) {
  header("Location: user_database.php");
  exit();
}
$username = $_POST['username'];
$branch = $_POST['branch_name'];
$location = $_POST['location'];
$phone_number = $_POST['phone_number'];
$house_number = $_POST['house_number'];
$password = $_POST['password'];
$hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
$salary = $_POST['salary'];
$gross_bonus = $_POST['gross_bonus'];
$net_bonus = $_POST['net_bonus'];
$self_bonus = $_POST['self_bonus'];

$self_income_select = $_POST['self_income_select'];

if($self_income_select === 'yes'){
    $self_income = $_POST['self_income'];
    $self_bonus_add = $_POST['self_bonus_add'];
} else {
    $self_income = 0;
    $self_bonus_add = 0;
}

if (isset($_POST['salary']) && (!empty($_POST['salary']) || $_POST['salary'] != 0)) {
        $net_bonus = 0;
    } elseif (isset($_POST['net_bonus']) && !empty($_POST['net_bonus'])) {
        $salary = 0;
        $net_bonus = $_POST['net_bonus'];
    } else {
        $net_bonus = $_POST['net_bonus'];
    }

if ($username === 'admin'){
    $contract_add = $contract_edit = $police_add = $ask_publish_add = $rent_system_add = $tenant_renew = $vault = $expenses_add
    = $receipt_add = $realestates_add = $realestates_delete = $projects_add = $projects_delete = $realestates_sms = $rent_system_delete = 
    $profit_loss = $employee = $receipt = $contract = $realestates = $ask_publish = $rent_system = 1;
} else {
    $contract_add = isset($_POST['contract_add']) ? 1 : 0;
    $contract_edit = isset($_POST['contract_edit']) ? 1 : 0;
    $police_add = isset($_POST['police_add']) ? 1 : 0;
    $ask_publish_add = isset($_POST['ask_publish_add']) ? 1 : 0;
    $rent_system_add = isset($_POST['rent_system_add']) ? 1 : 0;
    $tenant_renew = isset($_POST['tenant_renew']) ? 1 : 0;
    $vault = isset($_POST['vault']) ? 1 : 0;
    $expenses_add = isset($_POST['expenses_add']) ? 1 : 0;
    $receipt_add = isset($_POST['receipt_add']) ? 1 : 0;
    $realestates_add = isset($_POST['realestates_add']) ? 1 : 0;
    $realestates_delete = isset($_POST['realestates_delete']) ? 1 : 0;
    $projects_add = isset($_POST['projects_add']) ? 1 : 0;
    $projects_delete = isset($_POST['projects_delete']) ? 1 : 0;
    $realestates_sms = isset($_POST['realestates_sms']) ? 1 : 0;
    $rent_system_delete = isset($_POST['rent_system_delete']) ? 1 : 0;

    $profit_loss = isset($_POST['profit_loss']) ? 1 : 0;
    $employee = isset($_POST['employee']) ? 1 : 0;
    $receipt = isset($_POST['receipt']) ? 1 : 0;
    $contract = isset($_POST['contract']) ? 1 : 0;
    $realestates = isset($_POST['realestates']) ? 1 : 0;
    $ask_publish = isset($_POST['ask_publish']) ? 1 : 0;
    $rent_system = isset($_POST['rent_system']) ? 1 : 0;
}



$updateQuery = "UPDATE credentials SET";

// Check each field and add it to the update query if it's not empty
if (!empty($branch)) {
  $updateQuery .= " branch = '$branch',";
}

if (!empty($location)) {
  $updateQuery .= " location = '$location',";
}

if (isset($phone_number)) {
  $updateQuery .= " contractor_phone_number = '$phone_number',";
}

if (isset($house_number)) {
  $updateQuery .= " house_number = '$house_number',";
}

if (!empty($password)) {
  $updateQuery .= " password = '$hashedPassword',";
}

if (isset($salary)) {
  $updateQuery .= " salary = '$salary',";
}

if (isset($gross_bonus)) {
  $updateQuery .= " gross_bonus = '$gross_bonus',";
}

if (isset($net_bonus)) {
  $updateQuery .= " net_bonus = '$net_bonus',";
}

if (isset($self_bonus)) {
  $updateQuery .= " self_bonus = '$self_bonus',";
}

  $updateQuery .= " self_income = '$self_income',";

  $updateQuery .= " self_bonus_add = '$self_bonus_add',";

  $updateQuery .= " contract_add = '$contract_add',";
  $updateQuery .= " contract_edit = '$contract_edit',";
  $updateQuery .= " police_add = '$police_add',";
  $updateQuery .= " ask_publish_add = '$ask_publish_add',";
  $updateQuery .= " rent_system_add = '$rent_system_add',";
  $updateQuery .= " tenant_renew = '$tenant_renew',";
  $updateQuery .= " vault = '$vault',";
  $updateQuery .= " expenses_add = '$expenses_add',";
  $updateQuery .= " receipt_add = '$receipt_add',";
  $updateQuery .= " realestates_add = '$realestates_add',";
  $updateQuery .= " realestates_delete = '$realestates_delete',";
  $updateQuery .= " projects_add = '$projects_add',";
  $updateQuery .= " projects_delete = '$projects_delete',";
  $updateQuery .= " realestates_sms = '$realestates_sms',";
  $updateQuery .= " rent_system_delete = '$rent_system_delete',";
  $updateQuery .= " profit_loss = '$profit_loss',";
  $updateQuery .= " employee = '$employee',";
  $updateQuery .= " receipt = '$receipt',";
  $updateQuery .= " contract = '$contract',";
  $updateQuery .= " realestates = '$realestates',";
  $updateQuery .= " ask_publish = '$ask_publish',";
  $updateQuery .= " rent_system = '$rent_system',";
  
$updateQuery = rtrim($updateQuery, ",");

// Add the WHERE clause to specify the user to update
$updateQuery .= " WHERE username = '$username'";

// Execute the update query
// Execute the update query
if ($conn->query($updateQuery) === TRUE) {
    echo"<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='admin_database.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['changed_successfully']."</p>";
} else {
  // Error occurred during update, handle the error
  echo "Error updating record: " . $conn->error;
}


// Close the database connection
$conn->close();
?>
