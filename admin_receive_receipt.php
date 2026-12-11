<?php
session_start();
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


$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $company_website = $row['company_website'];
    $company_phone_number = $row['company_phone_number'];
    $company_job_kurdish = $row['company_job_kurdish'];
    $company_job_arabic = $row['company_job_arabic'];
}


mysqli_close($conn);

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
    <title><?php echo $translations['receive_receipt']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/receipt_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">

</head>


<body>
<div class="header">
    <h1><?php echo $translations['receive_receipt']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['print']; ?></a></li>
</ul> 



<form class="receipt_form" id="receipt_form" action="admin_receive_receipt_save.php" method="POST">
    <table class="receive_receipt_table">
        <tbody>
            <tr>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange(); handleChange(this);">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" id="amount" name="amount" placeholder="<?php echo $translations['choose_currency']; ?>" autocomplete="off" oninput="formatAmount(this)"></td>
                <td><input type="text" id="name" name="name" placeholder="<?php echo $translations['receipt_giver_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></td>
                <td>
                    <select id="type" name="type">
                        <option value="" disabled selected hidden><?php echo $translations['receipt_type']; ?></option>
                        <option value="commission"><?php echo $translations['revenue']; ?></option>
                        <option value="other" <?php if(isset($_GET['from_receive_receipt'])) echo 'hidden'; ?>><?php echo $translations['other_receipt']; ?></option>
                    </select>
                </td>
            </tr> 
            <tr>
                <td id="result_price" style="display: none; unicode-bidi: embed; direction: rtl; color: green;"></td>
                <td id="result_currency" style="display: none; unicode-bidi: embed; direction: rtl; color: green;"></td>
                <td id="result_name" style="display: none; unicode-bidi: embed; direction: rtl; color: green;"></td>
                <td><input type="text" name="tenant_code" id="tenant_code" style="display: none;" placeholder="<?php echo $translations['tenant_code']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9R]/g, '')"></td>
            </tr>
            <tr>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['usd_price']; ?> (<?php echo $translations['today']; ?>)" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substr(0, 4);"></td>
                <td></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td colspan="4"><textarea  id="cause" name="cause" placeholder="<?php echo $translations['receipt_cause']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
            <tr>
                <td colspan="4"><textarea  id="note" name="note" placeholder="<?php echo $translations['note']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>


<div class="receipt_show">
<table class="receipt_show_table">
<tbody>
    <tr>
        <td colspan = '2' style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number"><?php echo $translations['receipt_number']; ?>: </td>
        <td class="r_type" colspan = "2"><?php echo $translations['receipt_type']; ?>: <?php echo $translations['receive']; ?></td>
    </tr>
    <tr class = 'dashed_line'>
        <td class="r_date" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['date']; ?>: <span><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></span></td>
        <td class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;"></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['received_from']; ?> : <span id="r_name_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_amount']; ?>: (<span class="span_number" id="r_amount_value"></span>)  <span  id="r_money_type_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_cause']; ?>: <span id="r_cause_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['note']; ?>: <span id="r_note_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['receipt_giver_name_one']; ?>: <span id="r_name_value_2"></span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['ceo']; ?>: <span><?php echo ($_SESSION['username_kurdish']);?></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>



<script>
const nameInputField = document.getElementById('name');
const name1SpanElement = document.getElementById('r_name_value_1');
const name2SpanElement = document.getElementById('r_name_value_2');

const amountInputField = document.getElementById('amount');
const amountSpanElement = document.getElementById('r_amount_value');

const noteInputField = document.getElementById('note');
const noteSpanElement = document.getElementById('r_note_value');

const causeInputField = document.getElementById('cause');
const causeSpanElement = document.getElementById('r_cause_value');

nameInputField.addEventListener('input', function() {
  name1SpanElement.textContent = nameInputField.value;
  name2SpanElement.textContent = nameInputField.value;
});


amountInputField.addEventListener('input', function() {
  amountSpanElement.textContent = amountInputField.value;
  amountSpanElement.textContent = amountInputField.value;
});

noteInputField.addEventListener('input', function() {
  noteSpanElement.textContent = noteInputField.value;
});

causeInputField.addEventListener('input', function() {
  causeSpanElement.textContent = causeInputField.value;
});

window.onload = handleCurrencyChange;

function handleCurrencyChange() {
    var currencySelect = document.getElementById("usd_iqd");
    var amountInput = document.getElementById("amount");
    var money_TypeSpan = document.getElementById("r_money_type_value");
    var selectedCurrency = currencySelect.value;
    
    amountInput.hidden = currencySelect.value === '';


    if (selectedCurrency === "usd") {
        money_TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        amountInput.placeholder = "($) <?php echo $translations['receive_amount']; ?>";
        amountInput.setAttribute("data-type", "usd");
        amountInput.value = "";
        
    } else if (selectedCurrency === "iqd") {
        money_TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        amountInput.placeholder = "<?php echo $translations['receive_amount']; ?> (<?php echo $translations['iqd']; ?>)";
        amountInput.setAttribute("data-type", "iqd");
        amountInput.value = "";

    }
}




function checkInput() {
  var usd_iqd = document.getElementById('usd_iqd').value;
  var cause = document.getElementById('cause').value;
  var name = document.getElementById('name').value;
  var amount = document.getElementById('amount').value;
  var tenant_code = document.getElementById('tenant_code').value;
  var custom_text = document.getElementById('custom_text').value;
  
  var emptyInputs = [];

  
  if (cause === '') {
    emptyInputs.push('(<?php echo $translations['receipt_cause']; ?>)');
  }
  
  if (name === '') {
    emptyInputs.push('(<?php echo $translations['receipt_giver_name']; ?>)');
  }
  
  if (usd_iqd === '') {
    emptyInputs.push('(<?php echo $translations['usd_iqd']; ?>)');
  }
  
  if (usd_iqd === 'iqd' && type === 'commission' && custom_text === ''){
      emptyInputs.push('(<?php echo $translations['usd_price']; ?> (<?php echo $translations['today']; ?>)');
  }
  
  if (amount === '') {
    emptyInputs.push('(<?php echo $translations['receive_amount']; ?>)');
  }
  
  
  if (emptyInputs.length === 0) {
    document.getElementById('receipt_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}


function handleChange(select) {
    var selectedOption = select.options[select.selectedIndex].value;
    var customInput = document.getElementById('custom_text');
    var selectedValueInput = document.getElementById('usd_iqd');
    var type = document.getElementById('type');

    if ((selectedOption === 'iqd' && type.value === 'commission') || (selectedValueInput.value === 'iqd' && selectedOption === 'commission'))  {
      customInput.style.display = 'inline-block';
      customInput.required = true;
      
    } else {
      customInput.style.display = 'none';
      customInput.required = false;
      
    }
  }
  
function formatAmount(input) {
    let value = input.value.replace(/[^\d.]/g, ''); // Allow only digits and dot
    input.value = value;
}
</script>

