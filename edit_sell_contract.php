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
$branch = $_SESSION['branch'];

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Fetch the user's existing data
$query = "SELECT * FROM sell_contract WHERE id = '$id' AND (deleted = '0' OR deleted IS NULL)";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $id = $row['id'];
  $contract_number = $row['contract_number'];
  $branch_name = $row['branch'];
  $usernamekurdish = $row['username_kurdish'];
  $deleted = $row['deleted'];
  
  $seller_name = $row['seller_name'];
  $buyer_name = $row['buyer_name'];
  $area = $row['area'];
  $realestate_number = $row['realestate_number'];
  $price = $row['price'];
  $paid = $row['paid'];
  $cancelation_fine = $row['cancelation_fine'];
  $late_payment_fine = $row['late_payment_fine'];
  $lawyer_name = $row['lawyer_name'];
  $note = $row['note'];
  $currency = $row['currency'];
  $extra_clause = $row['extra_clause'];
  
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
    <title><?php echo $translations['edit_sell']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/contract_edit_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1><?php echo $translations['edit_sell']; ?></h1>
    
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="sell_contract_search.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="document.getElementById('edit_sell_contract_form').submit();"><?php echo $translations['save_and_print']; ?></a></li>
</ul> 

    
<form id="edit_sell_contract_form" action="update_sell_contract.php" method="POST">
    <table class="edit_sell_contract_table">
        <tbody>
            <tr>
                <td colspan="4" style="padding: 10px;"><span class = "title"><?php echo $translations['contract_number']; ?>: <?php echo $contract_number; ?></span></td>
                <input type="hidden" name="id" value="<?php echo $id; ?>">
            </tr>
            <tr>
                <td class="type"><?php echo $translations['usd_iqd']; ?><br>
                    <select name="usd_iqd">
                        <option value="usd" <?php echo ($currency === 'usd') ? 'selected' : ''; ?>><?php echo $translations['usd']; ?></option>
                        <option value="iqd" <?php echo ($currency === 'iqd') ? 'selected' : ''; ?>><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><span><?php echo $translations['area']; ?>(م٢)</span><br><input type="text" name="area" placeholder="<?php echo $translations['area']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $area; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9.]/g, '')"></td>
                <td><span><?php echo $translations['buyer_name']; ?></span><br><input type="text" name="buyer_name" placeholder="<?php echo $translations['buyer_name']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $buyer_name; ?>" autocomplete="off"></td>
                <td><span><?php echo $translations['seller_name']; ?></span><br><input type="text" name="seller_name" placeholder="<?php echo $translations['seller_name']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $seller_name; ?>" autocomplete="off"></td>
            </tr>
            <tr>
                <td><span><?php echo $translations['cancelation_fine']; ?></span><br><input type="text" name="cancelation_fine" placeholder="<?php echo $translations['cancelation_fine']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $cancelation_fine; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['late_payment_fine']; ?></span><br><input type="text" name="late_payment_fine" placeholder="<?php echo $translations['late_payment_fine']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $late_payment_fine; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['sell_paid']; ?></span><br><input type="text" name="paid" placeholder="<?php echo $translations['sell_paid']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $paid; ?>" autocomplete="off" oninput="validateInput()"></td>
                <td><span><?php echo $translations['sell_price']; ?></span><br><input type="text" name="price" placeholder="<?php echo $translations['sell_price']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $price; ?>" autocomplete="off" oninput="validateInput()"></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td><span><?php echo $translations['providing_date']; ?></span><br><input type="date" id="providing_date" name="providing_date" autocomplete="off"></td>
                <td><span><?php echo $translations['lawyer_name']; ?></span><br><input type="text" id="lawyer_name" name="lawyer_name" placeholder="<?php echo $translations['lawyer_name']; ?> (<?php echo $translations['new']; ?>)" value="<?php echo $lawyer_name; ?>" autocomplete="off"></td>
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
