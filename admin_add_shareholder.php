<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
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

$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}

$querySum = "SELECT SUM(net_bonus) AS total_bonus FROM credentials WHERE shareholder = 1";
$resultSum = mysqli_query($conn, $querySum);
$rowSum = mysqli_fetch_assoc($resultSum);
$totalBonus = $rowSum['total_bonus'];
mysqli_free_result($resultSum);

mysqli_close($conn);
?>




<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['shareholder_add']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/receipt_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['shareholder_add']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="admin_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
</ul> 



<form class="add_employee_form" id="add_employee_form" action="admin_add_shareholder_save.php" method="POST" name="add_employee_form">
    <table class="add_employee_table">
        <tbody>
            <tr>
                <td><input type="text" id="contractor_national_id_number" name="contractor_national_id_number" placeholder="<?php echo $translations['shareholder_national_id']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()"></td>
                <td><input type="text" id="phone_number" name="phone_number" placeholder="<?php echo $translations['phone_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('contractor_national_id_number').focus()"></td>
                <td><input type="text" id="name" name="name" placeholder="<?php echo $translations['shareholder_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number').focus()"></td>
            </tr>
            <tr>
                <td><input type="text" id="net_bonus" name="net_bonus" placeholder="<?php echo $translations['shareholder_net_bonus']; ?> %" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('self_bonus').focus()" oninput = "validateBonus(this)"></td>
                <td><input type="text" id="house_number" name="house_number" placeholder="<?php echo $translations['employee_house_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" id="location" name="location" placeholder="<?php echo $translations['employee_location']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('house_number').focus()"></td>
            </tr>
        </tbody>
    </table>
</form>

<script>


    



function validateBonus(input) {
    // Remove any non-numeric characters
    input.value = input.value.replace(/[^0-9.]/g, '');

    // Ensure the value is within the range of 0 to 100
    var bonus = parseFloat(input.value);
    if (isNaN(bonus) || bonus < 0 || bonus > 100) {
        input.value = ''; // Clear the input value
        alert('<?php echo $translations['shareholder_bonus_note']; ?>'); // Display error message
    } else {
        // Check if the sum of net_bonus exceeds 100%
        if (bonus + <?php echo $totalBonus; ?> > 100) {
            input.value = ''; // Clear the input value
            alert('<?php echo $translations['shareholder_bonus_exceed_100']; ?>'); // Display error message
        }
    }
}
    
    

function checkInput() {
  var phone_number = document.getElementById('phone_number').value;
  var name = document.getElementById('name').value;
  var net_bonus = document.getElementById('net_bonus').value;
  var contractor_national_id_number = document.getElementById('contractor_national_id_number').value;
  var location = document.getElementById('location').value;
  var house_number = document.getElementById('house_number').value;
  
  var emptyInputs = [];

  if (name === '') {
    emptyInputs.push('(<?php echo $translations['shareholder_name']; ?>)');
  }
  
  if (phone_number === '') {
    emptyInputs.push('(<?php echo $translations['phone_number']; ?>)');
  }
  
  if (contractor_national_id_number === '') {
    emptyInputs.push('(<?php echo $translations['shareholder_national_id']; ?>)');
  }
  
  if (location === '') {
    emptyInputs.push('(<?php echo $translations['shareholder_location']; ?>)');
  }
  
  if (house_number === '') {
    emptyInputs.push('(<?php echo $translations['employee_house_number']; ?>)');
  }
  
  if (net_bonus === '') {
    emptyInputs.push('(<?php echo $translations['shareholder_net_bonus']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('add_employee_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}
</script>




