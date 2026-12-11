<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['tenant_renew'] !== 1) {
  header("Location: user_database.php");
  exit();
}

// Retrieve the username from the URL parameter
if (!isset($_GET['tenant_code'])) {
  header("Location: user_database.php");
  exit();
}
$tenant_code = $_GET['tenant_code'];

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch the user's existing data
$query = "SELECT * FROM rent_system WHERE (tenant_code = '$tenant_code') ";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $branch_name = $row['branch'];
  $usernamekurdish = $row['username_kurdish'];
  $tenant_name = $row['tenant_name'];
  $landlord_name = $row['landlord_name'];
  $price = $row['price'];
  $start_date = $row['start_date'];
  $end_date = $row['end_date'];
  $currency = $row['currency'];
  $tenant_phone_number = $row['tenant_phone_number'];
  
  if($currency === 'usd'){
      $currency = '(دۆلار)';
  } else {
      $currency = '(دینار)';
  }
  
  if($branch_name !== ($_SESSION['branch'])){
      header("Location: user_database.php");
      exit();
  }
  // Get other user data as needed
} else {
  // User not found, handle the error
  header("Location: user_database.php");
  exit();
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>نوێ کردنەوەی ماوەی کرێچی</title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/rent_system_add_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1>نوێ کردنەوەی ماوەی کرێچی</h1>
    
</div>
    

<ul class="navbar">
    <li><a href="logout.php">دەرچوون</a></li>
    <li><a href="rent_system_search.php">گەڕانەوە</a></li>
    <li><a href="#" onclick="document.getElementById('renew_tenant_form').submit();">نوێکردنەوەی ماوەی کرێ</a></li>
</ul> 

    
<form id="renew_tenant_form" action="renew_tenant.php" method="POST">
    <table class="renew_tenant_table">
        <tbody>
            <tr>
                <td colspan="4" style="padding: 10px;"><span class = "title">ناوی کرێچی: <?php echo $tenant_name; ?></span></td>
                <input type="hidden" name="tenant_code" value="<?php echo $tenant_code; ?>">
            </tr>
            <tr>
                <td><span>بەرواری کۆتایی کرێ</span><br><input type="date" id="end_date" name="end_date" autocomplete="off"></td>
                <td><span>بەرواری دەستپێکی کرێ</span><br><input type="date" id="start_date" name="start_date" autocomplete="off"></td>
                <td><span>کرێی یەک مانگ <?php echo $currency; ?></span><br><input type="text" id="price" name="price" placeholder="کرێی یەک مانگ" value="<?php echo $price; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                <td><span>ناوی خاوەن موڵک</span><br><input type="text" id="landlord_name" name="landlord_name" placeholder="ناوی خاوەن موڵک (نوێ)" value="<?php echo $landlord_name; ?>" autocomplete="off"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td></td>
                <td><span>ژمارە مۆبایلی کرێچی</span><br><input type="text" id="tenant_phone_number" name="tenant_phone_number" placeholder="ژمارە مۆبایلی کرێچی" value="<?php echo $tenant_phone_number; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
            </tr>
        </tbody>
    </table>
</form>


<script>

</script>
