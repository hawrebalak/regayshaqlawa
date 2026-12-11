<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];

$username = $_POST['username'];
$check_query = "SELECT username FROM credentials WHERE username = '$username' AND deleted = 0";
$result = mysqli_query($conn, $check_query);

if (mysqli_num_rows($result) > 0) {
  // Username already exists
  echo"<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='admin_add_employee.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['username_duplicate_error']."</p>";
  exit(); // Ensure the current script stops executing after the redirect
} else {
    
$branch = $_POST['branch'];
$name = $_POST['name'];
$phone_number = $_POST['phone_number'];
$salary = $_POST['salary'];
$gross_bonus = $_POST['gross_bonus'];
$net_bonus = $_POST['net_bonus'];
$self_bonus = $_POST['self_bonus'];
$username = $_POST['username'];
$house_number = $_POST['house_number'];
$location = $_POST['location'];
$contractor_national_id_number = $_POST['contractor_national_id_number'];
$password = $_POST['password'];
$hashedPassword = password_hash($password, PASSWORD_ARGON2ID);
$self_income_select = $_POST['self_income_select'];

if($self_income_select = 'yes'){
    $self_income = $_POST['self_income'];
    $self_bonus_add = $_POST['self_bonus_add'];
} else {
    $self_income = '';
    $self_bonus_add = '';
}


$gross_bonus = str_replace('%', '', $gross_bonus);
$net_bonus = str_replace('%', '', $net_bonus);
$self_bonus = str_replace('%', '', $self_bonus);

$contract_add = $_POST['contract_add'];
$contract_edit = $_POST['contract_edit'];
$police_add = $_POST['police_add'];
$ask_publish_add = $_POST['ask_publish_add'];
$rent_system_add = $_POST['rent_system_add'];
$tenant_renew = $_POST['tenant_renew'];
$vault = $_POST['vault'];
$expenses_add = $_POST['expenses_add'];
$receipt_add = $_POST['receipt_add'];
$realestates_add = $_POST['realestates_add'];
$realestates_delete = $_POST['realestates_delete'];
$projects_add = $_POST['projects_add'];
$projects_delete = $_POST['projects_delete'];
$realestates_sms = $_POST['realestates_sms'];
$rent_system_delete = $_POST['rent_system_delete'];

$tmp_name = $_FILES['photo']['tmp_name'];
$file_name = $username . '.pdf';

$upload_dir = 'employee_id/';
move_uploaded_file($tmp_name, $upload_dir . $file_name);

// Prepare and execute the SQL query
$query = "INSERT INTO credentials (branch, username_kurdish, contractor_phone_number, salary, gross_bonus, net_bonus, self_bonus, username, house_number, location, contractor_national_id_number, password, contract_add, contract_edit, police_add, ask_publish_add, rent_system_add, tenant_renew, vault, expenses_add, receipt_add, realestates_add, realestates_delete, projects_add, projects_delete, realestates_sms, rent_system_delete, self_income, self_bonus_add) 
                           VALUES ('$branch', '$name', '$phone_number', '$salary', '$gross_bonus', '$net_bonus', '$self_bonus', '$username', '$house_number', '$location', '$contractor_national_id_number', '$hashedPassword', '$contract_add', '$contract_edit', '$police_add', '$ask_publish_add', '$rent_system_add', '$tenant_renew', '$vault', '$expenses_add', '$receipt_add', '$realestates_add', '$realestates_delete', '$projects_add', '$projects_delete', '$realestates_sms', '$rent_system_delete', '$self_income', '$self_bonus_add')";

// Execute the SQL query
if (mysqli_query($conn, $query)) {
  // Redirect to admin_database.php
  header("Location: admin_database.php");
  exit();
} else {
  echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
}
// Close the database connection
mysqli_close($conn);
?>
