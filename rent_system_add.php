<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['rent_system_add'] !== 1) {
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

?>


<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['rent_system_add']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/rent_system_add_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['rent_system_add']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
</ul> 



<form class="rent_system_form" action="rent_system_save.php" method="POST" name="rent_system_form" id="rent_system_form">
    <table class="rent_system_table">
        <tbody>
            <tr>
                <td colspan = '3' style="color: darkred;"><span id="row-count"></span></td>
            </tr>
            <tr>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange()">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" id="location" name="location" placeholder="<?php echo $translations['location']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('type').focus()"></td>
                <td><input type="text" id="landlord_name" name="landlord_name" placeholder="<?php echo $translations['landlord_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_phone_number').focus()"></td>
            </tr>
            
            <tr>
                <td><input type="text" name="price" placeholder="" id="price" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '');" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('paid').focus()"></td>
                <td><input type="text" id="type" name="type" placeholder="<?php echo $translations['type']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('area').focus()"></td>
                <td><input type="text" id="landlord_phone_number" name="landlord_phone_number" placeholder="<?php echo $translations['landlord_phone_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_name').focus()"></td>
            </tr>
                <td class="pay_frequency"><select id="pay_frequency" name="pay_frequency">
                        <option value="" disabled selected hidden><?php echo $translations['pay_frequency']; ?></option>
                        <option value="1"><?php echo $translations['rent_1_month']; ?></option>
                        <option value="2"><?php echo $translations['rent_2_month']; ?></option>
                        <option value="3"><?php echo $translations['rent_3_month']; ?></option>
                        <option value="4"><?php echo $translations['rent_4_month']; ?></option>
                        <option value="6"><?php echo $translations['rent_6_month']; ?></option>
                        <option value="12"><?php echo $translations['rent_1_year']; ?></option>
                        <option value="24"><?php echo $translations['rent_2_year']; ?></option>
                    </select>
                </td>
                <!--<td><input type="text" class="paid" name="paid" placeholder="جۆری دراو هەڵبژێرە" id="paid" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>-->
                <td><input type="text" id="area" name="area" placeholder="<?php echo $translations['area']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('condition').focus()"></td>
                <td><input type="text" id="tenant_name" name="tenant_name" placeholder="<?php echo $translations['tenant_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_phone_number').focus()"></td>
            <tr>
                <td></td>
                <td><input type="text" id="condition" name="condition" placeholder="<?php echo $translations['condition']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_number').focus()"></td>
                <td><input type="text" id="tenant_phone_number" name="tenant_phone_number" placeholder="<?php echo $translations['tenant_phone_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()"></td>
            </tr>
            <tr>
                <td class="sms"><span><?php echo $translations['is_tenant_sms_required']; ?></span><br><select id="sms" name="sms">
                        <option value="1"><?php echo $translations['yes']; ?></option>
                        <option value="0" selected><?php echo $translations['no']; ?></option>
                    </select>
                </td>
                <td><input type="text" id="realestate_number" name="realestate_number" placeholder="<?php echo $translations['realestate_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('price').focus()"></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td><span><?php echo $translations['rent_end_date']; ?></span><br><input type="date" id="end_date" name="end_date" autocomplete="off"></td>
                <td><span><?php echo $translations['rent_start_date']; ?></span><br><input type="date" id="start_date" name="start_date" autocomplete="off"></td>
            </tr>
        </tbody>
    </table>
</form>

<script>

function handleCurrencyChange() {
    
    var currencySelect = document.getElementById("usd_iqd");
    var priceInput = document.getElementById("price");
    //var paidInput = document.getElementById("paid");
    
    var selectedCurrency = currencySelect.value;

    if (selectedCurrency === "usd") {
        
        priceInput.placeholder = "($) <?php echo $translations['monthly_rent']; ?>";
        priceInput.setAttribute("data-type", "usd");
        priceInput.value = "";

        //paidInput.placeholder = "($) کرێی پێشەکی";
        //paidInput.setAttribute("data-type", "usd");
        //paidInput.value = "";//
        
    } else if (selectedCurrency === "iqd") {

        priceInput.placeholder = "<?php echo $translations['monthly_rent']; ?> (<?php echo $translations['iqd']; ?>)";
        priceInput.setAttribute("data-type", "iqd");
        priceInput.value = "";

        //paidInput.placeholder = "کرێی پێشەکی (دینار)";
        //paidInput.setAttribute("data-type", "iqd");
        //paidInput.value = "";

    }
}



function checkInput() {
  var landlord_name = document.getElementById('landlord_name').value;
  var tenant_name = document.getElementById('tenant_name').value;
  var landlord_phone_number = document.getElementById('landlord_phone_number').value;
  var tenant_phone_number = document.getElementById('tenant_phone_number').value;
  var condition = document.getElementById('condition').value;
  var location = document.getElementById('location').value;
  var type = document.getElementById('type').value;
  var area = document.getElementById('area').value;
  var price = document.getElementById('price').value;
  //var paid = document.getElementById('paid').value;
  var start_date = document.getElementById('start_date').value;
  var end_date = document.getElementById('end_date').value;
  var pay_frequency = document.getElementById('pay_frequency').value;
  var realestate_number = document.getElementById('realestate_number').value;
  var rowCount = parseInt(document.getElementById('row-count').innerText);
  

  var emptyInputs = [];

  if (landlord_name === '') {
    emptyInputs.push('(<?php echo $translations['landlord_name']; ?>)');
  }

  if (tenant_name === '') {
    emptyInputs.push('(<?php echo $translations['tenant_name']; ?>)');
  }

  if (landlord_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['landlord_phone_number']; ?>)');
  }

  if (tenant_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['tenant_phone_number']; ?>)');
  }
  
  if (location === '') {
    emptyInputs.push('(<?php echo $translations['location']; ?>)');
  }

  if (condition === '') {
    emptyInputs.push('(<?php echo $translations['condition']; ?>)');
  }
  
  if (realestate_number === '') {
    emptyInputs.push('(<?php echo $translations['realestate_number']; ?>)');
  }

  if (type === '') {
    emptyInputs.push('(<?php echo $translations['type']; ?>)');
  }
  
  if (area === '') {
    emptyInputs.push('(<?php echo $translations['area']; ?>)');
  }
  
  if (price === '') {
    emptyInputs.push('(<?php echo $translations['monthly_rent']; ?>)');
  }
  
  //if (paid === '') {
    //emptyInputs.push('(کرێی پێشەکی)');
  //}
  
  if (start_date === '') {
    emptyInputs.push('(<?php echo $translations['rent_start_date']; ?>)');
  }
  
  if (end_date === '') {
    emptyInputs.push('(<?php echo $translations['rent_end_date']; ?>)');
  }
  
  if (pay_frequency === '') {
    emptyInputs.push('(<?php echo $translations['pay_frequency']; ?>)');
  }
  
  if (rowCount <= 0) {
      emptyInputs.push('(<?php echo $translations['rent_system_tenant_limit']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('rent_system_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}


function updateRowCount() {
    var rowCountDisplay = document.getElementById('row-count');
    
    // Make an AJAX request to get_tenant_limit.php
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'special/get_tenant_limit.php', true);
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            rowCountDisplay.textContent = '<?php echo $translations['you_can_until']; ?> ' + xhr.responseText + ' <?php echo $translations['add_tenant_limit']; ?>';
        }
    };
    
    xhr.send();
}

// Update the row count every second
setInterval(updateRowCount, 1000);

// Initial update of the row count
updateRowCount();



function formatAmount(input) {
    // Remove non-numeric characters and leading zeros
    let value = input.value.replace(/[^0-9]/g, '').replace(/^0+/, '');

    // Format the value with commas
    value = Number(value).toLocaleString('en-US');

    // Update the input field with the formatted value
    input.value = value;
}

</script>