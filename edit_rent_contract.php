<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['contract_edit'] !== 1) {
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

// Retrieve the username from the URL parameter
if (!isset($_GET['id'])) {
  header("Location: user_database.php");
  exit();
}
$id = $_GET['id'];

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch the user's existing data
$query = "SELECT * FROM rent_contract WHERE (id = '$id' AND (deleted = '0' OR deleted IS NULL)) ";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $branch_name = $row['branch'];
  $contract_number = $row['contract_number'];
  $usernamekurdish = $row['username_kurdish'];
  $deleted = $row['deleted'];
  $landlord_name = $row['landlord_name'];
  $tenant_name = $row['tenant_name'];
  $area = $row['area'];
  $realestate_number = $row['realestate_number'];
  $condition = $row['condition'];
  $duration = $row['duration'];
  $realestate_use = $row['realestate_use'];
  $pay_frequency = $row['pay_frequency'];
  $paid_month = $row['paid_month'];
  $note = $row['note'];
  $currency = $row['currency'];
  $extra_clause = $row['extra_clause'];
  $price = $row['price'];
  $paid = $row['paid'];
  $security_deposit = $row['security_deposit'];
  $late_payment_fine = $row['late_payment_fine'];
  
  if($branch_name !== ($_SESSION['branch']) || $deleted == 1){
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
    <title><?php echo $translations['edit_rent']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/contract_edit_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1><?php echo $translations['edit_rent']; ?></h1>
    
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="rent_contract_search.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="document.getElementById('edit_rent_contract_form').submit();"><?php echo $translations['save_and_print']; ?></a></li>
</ul> 

    
<form id="edit_rent_contract_form" action="update_rent_contract.php" method="POST">
    <table class="edit_rent_contract_table">
        <tbody>
            <tr>
                <td colspan="4" style="padding: 10px;"><span class = "title"><?php echo $translations['contract_number']; ?>: <?php echo $contract_number; ?></span></td>
                <input type="hidden" name ="id" value="<?php echo $id; ?>">
            </tr>
            <tr>
                <td class="type"><?php echo $translations['usd_iqd']; ?><br>
                    <select name="usd_iqd">
                        <option value="usd" <?php echo ($currency === 'usd') ? 'selected' : ''; ?>><?php echo $translations['usd']; ?></option>
                        <option value="iqd" <?php echo ($currency === 'iqd') ? 'selected' : ''; ?>><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><span><?php echo $translations['area']; ?>(م٢)</span><br><input type="text" id="area" name="area" value="<?php echo $area; ?>" placeholder="<?php echo $translations['area']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off" oninput = "this.value = this.value.replace(/[^0-9.]/g, '')"></td>
                <td><span><?php echo $translations['tenant_name_one']; ?></span><br><input type="text" id="tenant_name" name="tenant_name" value="<?php echo $tenant_name; ?>" placeholder="<?php echo $translations['tenant_name_one']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off"></td>
                <td><span><?php echo $translations['landlord_name_one']; ?></span><br><input type="text" id="landlord_name" name="landlord_name" value="<?php echo $landlord_name; ?>" placeholder="<?php echo $translations['landlord_name_one']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off"></td>
            </tr>
            <tr>
                <td><span><?php echo $translations['security_deposit']; ?></span><br><input type="text" name="security_deposit" placeholder="<?php echo $translations['security_deposit']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $security_deposit; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['late_payment_fine']; ?></span><br><input type="text" name="late_payment_fine" placeholder="<?php echo $translations['late_payment_fine']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $late_payment_fine; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['paid_rent']; ?></span><br><input type="text" name="paid" placeholder="<?php echo $translations['paid_rent']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $paid; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['monthly_rent']; ?></span><br><input type="text" name="price" placeholder="<?php echo $translations['monthly_rent']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $price; ?>" autocomplete="off" oninput="validateInput()"></td>
            </tr>
            <tr>
                <td><span><?php echo $translations['pay_frequency']; ?></span><br>
                <select id="pay_frequency" name="pay_frequency">
                    <option value="<?php echo $translations['1_month']; ?>" <?php echo ($pay_frequency === $translations['1_month']) ? 'selected' : ''; ?>><?php echo $translations['rent_1_month']; ?></option>
                    <option value="<?php echo $translations['2_month']; ?>" <?php echo ($pay_frequency === $translations['2_month']) ? 'selected' : ''; ?>><?php echo $translations['rent_2_month']; ?></option>
                    <option value="<?php echo $translations['3_month']; ?>" <?php echo ($pay_frequency === $translations['3_month']) ? 'selected' : ''; ?>><?php echo $translations['rent_3_month']; ?></option>
                    <option value="<?php echo $translations['4_month']; ?>" <?php echo ($pay_frequency === $translations['4_month']) ? 'selected' : ''; ?>><?php echo $translations['rent_4_month']; ?></option>
                    <option value="<?php echo $translations['6_month']; ?>" <?php echo ($pay_frequency === $translations['6_month']) ? 'selected' : ''; ?>><?php echo $translations['rent_6_month']; ?></option>
                    <option value="<?php echo $translations['1_year']; ?>" <?php echo ($pay_frequency === $translations['1_year']) ? 'selected' : ''; ?>><?php echo $translations['rent_1_year']; ?></option>
                    <option value="<?php echo $translations['2_year']; ?>" <?php echo ($pay_frequency === $translations['2_year']) ? 'selected' : ''; ?>><?php echo $translations['rent_2_year']; ?></option>
                </select>
                <td><span><?php echo $translations['realestate_use']; ?></span><br><input type="text" id="realestate_use" name="realestate_use" value="<?php echo $realestate_use; ?>" placeholder="<?php echo $translations['realestate_use']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off"></td>
                <td><span><?php echo $translations['rent_duration']; ?></span><br><input type="text" id="duration" name="duration" value="<?php echo $duration; ?>"  placeholder="<?php echo $translations['rent_duration']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off"></td>
                <td><span><?php echo $translations['condition']; ?></span><br><input type="text" id="condition" name="condition" value="<?php echo $condition; ?>" placeholder="<?php echo $translations['condition']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off"></td>
            </tr>
            <tr>
                <td></td>
                <td><span><?php echo $translations['rent_end_date']; ?></span><br><input type="date" id="end_date" name="end_date" autocomplete="off"></td>
                <td><span><?php echo $translations['rent_start_date']; ?></span><br><input type="date" id="start_date" name="start_date" autocomplete="off"></td>
                <td><span><?php echo $translations['rent_paid_months']; ?></span><br><input type="text" id="paid_month" name="paid_month" value="<?php echo $paid_month; ?>" placeholder="<?php echo $translations['paid_rent_months']; ?>" autocomplete="off"></td>
            </tr>
            <?php
            if(!empty($extra_clause)){
                echo '<tr>
                <td colspan = "4"><span> '.$translations["extra_clause"].'</span><br><textarea style= "width: 80%;" name="extra_clause" placeholder=" '.$translations["extra_clause"]. '">'.$extra_clause.'</textarea></td>
            </tr>';
            } else {
                
            }
            ?>
            <tr>
                <td colspan = "4"><span><?php echo $translations['note']; ?></span><br><textarea style= "width: 80%;" name="note" placeholder="<?php echo $translations['note']; ?> (<?php echo $translations['new']; ?>)" ><?php echo $note; ?></textarea></td>
            </tr>
        </tbody>
    </table>
</form>


<script>
function validateInput() {
    var priceInput = document.getElementById("price");
    var paidInput = document.getElementById("paid");
    var cancelation_fineInput = document.getElementById("cancelation_fine");
    var latepaymentfineInput = document.getElementById("late_payment_fine");

    priceInput.addEventListener("input", function() {
        var inputValue = priceInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        priceInput.value = inputValue === "" ? "" : inputValue;
    });

    paidInput.addEventListener("input", function() {
        var inputValue = paidInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        paidInput.value = inputValue === "" ? "" : inputValue;
    });

    cancelation_fineInput.addEventListener("input", function() {
        var inputValue = cancelation_fineInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        cancelation_fineInput.value = inputValue === "" ? "" : inputValue;
    });

    latepaymentfineInput.addEventListener("input", function() {
        var inputValue = latepaymentfineInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        latepaymentfineInput.value = inputValue === "" ? "" : inputValue;
    });
}
</script>
