<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['receipt_add'] !== 1) {
  header("Location: user_database.php");
  exit();
}

if ($_SESSION['username'] === 'admin') {
    header("Location: admin_database.php");
    exit();
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

$tenant_code = mysqli_real_escape_string($conn, $_GET['tenant_code']);

$security_deposit_query = "SELECT security_deposit FROM rent_system WHERE tenant_code = '$tenant_code'";
$security_deposit_result = mysqli_query($conn, $security_deposit_query);

while ($row = mysqli_fetch_assoc($security_deposit_result)){
    $security_deposit = $row['security_deposit'];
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
    <title><?php echo $translations['give_receipt']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/receipt_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['give_receipt']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <?php if(isset($_GET['from_give_receipt'])) { ?>
    <li><a href="rent_system_search.php"><?php echo $translations['back']; ?></a></li>
    <?php } else { ?>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <?php } ?>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['print']; ?> | <?php echo $translations['permanent']; ?></a></li>
</ul> 



<form class="receipt_form" id="receipt_form" action="give_receipt_save.php" method="POST">
    <table class="give_receipt_table">
        <tbody>
            <tr>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange(); handleChange(this);">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" id="amount" name="amount" placeholder="<?php echo $translations['money_amount']; ?>" oninput="formatAmount(this)" hidden></td>
                <td><input type="text" id="name" name="name" placeholder="<?php echo $translations['receipt_receiver_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" hidden></td>
                <td>
                    <select id="type" name="type" onchange="updateSpanText(); handleChange(this); <?php if(isset($_GET['from_give_receipt'])) echo 'fetchTenantInfo(tenant_code.value); handleTypeChange(this);'; ?>">
                        <option value="" disabled selected hidden><?php echo $translations['receipt_type']; ?></option>
                        <option value="sell" <?php if(isset($_GET['from_give_receipt'])) echo 'hidden'; ?>><?php echo $translations['sell_receipt']; ?></option>
                        <option value="rent" <?php if(!isset($_GET['from_give_receipt'])) echo 'hidden'; ?>><?php echo $translations['rent_receipt']; ?></option>
                        
                        <?php if ($security_deposit > 0): ?>
                        <option value="security_deposit" <?php if(!isset($_GET['from_give_receipt'])) echo 'hidden'; ?>>
                            <?php echo $translations['security_deposit_receipt']; ?>
                            </option>
                            <?php else: ?>
                            <!-- Additional code for the 'else' case if needed -->
                            <?php endif; ?>
                            
                            
                        <?php if ($_SESSION['expenses_add'] === 1) { ?>
                            <option value="expenses" <?php if(isset($_GET['from_give_receipt'])) echo 'hidden'; ?>><?php echo $translations['expenses']; ?></option>
                        <?php } ?>
                        <option value="other" <?php if(isset($_GET['from_give_receipt'])) echo 'hidden'; ?>><?php echo $translations['other_receipt']; ?></option>
                    </select>
                </td>
            </tr>
            <tr>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['usd_price']; ?> (<?php echo $translations['today']; ?>)" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substr(0, 4);"></td>
                <td><span class = 'span_input_title' id="custom_date_title" style="display: none;"><?php echo $translations['expenses_date']; ?></span><br><input type="date" id="custom_date" name="date" style="display: none;"></td>
                <td></td>
                <td></td>
            </tr>
            <tr>
                <td></td>
                <td></td>
                <td id="result_pay_frequency" style="display: none; unicode-bidi: embed; direction: rtl; color: green;"></td>
                <td><input type="text" name="tenant_code" id="tenant_code" style="display: none;" value="<?php echo $_GET['tenant_code']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9R]/g, '')" hidden></td>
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
        <td class="r_receipt_number" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_number']; ?>: </td>
        <td class="r_type" colspan = "2"><?php echo $translations['receipt_type']; ?>: <?php echo $translations['give']; ?> (<span id="r_type"></span>)</td>
    </tr>
    <tr class = 'dashed_line'>
        <td class="r_date" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['date']; ?>: <span><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></span></td>
        <td class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span><?php echo ($_SESSION['branch']);?></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['given_to']; ?> : <span id="r_name_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_amount']; ?>: (<span class="span_number" id="r_amount_value_1"></span>)  <span  id="r_money_type_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_cause']; ?>: <span id="r_cause_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['note']; ?>: <span id="r_note_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['receipt_employee']; ?>: <span><?php echo ($_SESSION['username_kurdish']);?></span></td>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['receipt_receiver_name_one']; ?>: <span id="r_name_value_2"></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>

<table class="expenses_show_table">
<tbody>
    <tr>
        <td colspan = '2' style = "height: 120px;"></td>
    </tr>
    <tr>
        <td class="r_receipt_number" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_number']; ?>: </td>
        <td class="r_type" colspan = "2"><?php echo $translations['receipt_type']; ?>: <?php echo $translations['give']; ?> (<span><?php echo $translations['expenses']; ?></span>)</td>
    </tr>
    <tr class = 'dashed_line'>
        <td class="r_date" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['date']; ?>: <span id="r_date_value"></span></td>
        <td class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <span><?php echo ($_SESSION['branch']);?></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_name" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['name']; ?> <?php echo $translations['or']; ?> <?php echo $translations['expenses_receipt_number']; ?>: <span id="r_name_value_3" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_amount" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['expenses_amount']; ?>: (<span class="span_number" id="r_amount_value_2"></span>)  <span  id="r_money_type_value_2" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_cause" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_cause']; ?>: <span id="r_cause_value_2" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan="2" class="r_note" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['note']; ?>: <span id="r_note_value_2" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 30px;"></td>
    </tr>
    <tr>
        <td colspan = "2" class="r_giver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['receipt_employee']; ?>: <span><?php echo ($_SESSION['username_kurdish']);?></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 100px;"></td>
    </tr>
  </tbody>
</table>



<script>

window.onload = handleCurrencyChange; updateSpanText();

document.addEventListener('DOMContentLoaded', function() {
    function bindInputValues(inputId, outputId) {
        const inputElement = document.getElementById(inputId);
        const outputElement = document.getElementById(outputId);

        inputElement.addEventListener('input', function() {
            outputElement.textContent = inputElement.value;
        });
    }

    bindInputValues('name', 'r_name_value_1');
    bindInputValues('name', 'r_name_value_2');
    bindInputValues('name', 'r_name_value_3');
    
    bindInputValues('amount', 'r_amount_value_1');
    bindInputValues('amount', 'r_amount_value_2');
    
    bindInputValues('note', 'r_note_value_1');
    bindInputValues('note', 'r_note_value_2');
    
    bindInputValues('cause', 'r_cause_value_1');
    bindInputValues('cause', 'r_cause_value_2');

    bindInputValues('custom_date', 'r_date_value');

});



function handleCurrencyChange() {
    var currencySelect = document.getElementById("usd_iqd");
    var amountInput = document.getElementById("amount");
    var money1_TypeSpan = document.getElementById("r_money_type_value_1");
    var money2_TypeSpan = document.getElementById("r_money_type_value_2");
    var selectedCurrency = currencySelect.value;
    
    amountInput.hidden = currencySelect.value === '';

    if (selectedCurrency === "usd") {
        money1_TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        money2_TypeSpan.textContent = "<?php echo $translations['usd_text']; ?>";
        amountInput.placeholder = "($) <?php echo $translations['given_amount']; ?>";
        amountInput.setAttribute("data-type", "usd");
        amountInput.value = "";
        
    } else if (selectedCurrency === "iqd") {
        money1_TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        money2_TypeSpan.textContent = "<?php echo $translations['iqd_text']; ?>";
        
        amountInput.placeholder = "<?php echo $translations['given_amount']; ?> (<?php echo $translations['iqd']; ?>)";
        amountInput.setAttribute("data-type", "iqd");
        amountInput.value = "";

    }
}


function updateSpanText() {
  var selectElement = document.getElementById("type");
  var spanElement = document.getElementById("r_type");
  spanElement.textContent = selectElement.options[selectElement.selectedIndex].text;
  
  var nameInputField = document.getElementById('name');
  var receiptShowTable = document.querySelector('.receipt_show_table').style;
  var expensesShowTable = document.querySelector('.expenses_show_table').style;
  var placeholder = '<?php echo $translations['receipt_receiver_name']; ?>';
  
  var tenantCodeInput = document.getElementById("tenant_code");
  var result_pay_frequency = document.getElementById("result_pay_frequency");
  
  if (selectElement.value === "rent" || selectElement.value === "security_deposit" ) {
            tenantCodeInput.style.display = "";
            result_pay_frequency.style.display = "";
            
        } else {
            tenantCodeInput.style.display = "none";
            result_pay_frequency.style.display = "none";
            
        }
        
  if (selectElement.value === 'expenses') {
    placeholder = '<?php echo $translations['name']; ?> <?php echo $translations['or']; ?> <?php echo $translations['expenses_receipt_number']; ?>';
    receiptShowTable.display = 'none';
    expensesShowTable.display = '';
    
  } else {
      receiptShowTable.display = '';
      expensesShowTable.display = 'none';
  }

  // Set the placeholder for the name input field
  nameInputField.placeholder = placeholder;
}


function checkInput() {
  var type = document.getElementById('type').value;
  var usd_iqd = document.getElementById('usd_iqd').value;
  var cause = document.getElementById('cause').value;
  var name = document.getElementById('name').value;
  var amount = document.getElementById('amount').value;
  var custom_text = document.getElementById('custom_text').value;
  var custom_date = document.getElementById('custom_date').value;
  var tenant_code = document.getElementById('tenant_code').value;

  var emptyInputs = [];

  if (type === '') {
    emptyInputs.push('(<?php echo $translations['receipt_type']; ?>)');
  }
  
  if (cause === '') {
    emptyInputs.push('(<?php echo $translations['receipt_amount']; ?>)');
  }
  
  if (name === '' && type != 'expenses') {
    emptyInputs.push('(<?php echo $translations['receipt_receiver_name']; ?>)');
  }
  
  if (type === 'expenses' && name === ''){
      emptyInputs.push('<?php echo $translations['name']; ?> <?php echo $translations['or']; ?> <?php echo $translations['expenses_receipt_number']; ?>');
  }
  
  if (usd_iqd === '') {
    emptyInputs.push('(<?php echo $translations['usd_iqd']; ?>)');
  }
  
  if (usd_iqd === 'iqd' && type === 'expenses' && custom_text === ''){
      emptyInputs.push('(<?php echo $translations['usd_price']; ?> (<?php echo $translations['today']; ?>)');
  }
  
  if (type === 'expenses' && custom_date === ''){
      emptyInputs.push('<?php echo $translations['expenses_date']; ?>');
  }
  
  if (amount === '') {
    emptyInputs.push('(<?php echo $translations['given_amount']; ?>)');
  }
  
  if (type === 'rent') {
    if (tenant_code === '') {
    emptyInputs.push('(<?php echo $translations['tenant_code']; ?>)');
  }
  }
  
  if (type === 'security_deposit') {
    if (tenant_code === '') {
    emptyInputs.push('(<?php echo $translations['tenant_code']; ?>)');
  }
  }
  
  if (emptyInputs.length === 0) {
      document.getElementById('usd_iqd').disabled = false;
      document.getElementById('type').disabled = false;
      document.getElementById('amount').disabled = false;
      document.getElementById('receipt_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}

function handleChange(select) {
    var selectedOption = select.options[select.selectedIndex].value;
    var customInput = document.getElementById('custom_text');
    var custom_date_Input = document.getElementById('custom_date');
    var custom_date_title = document.getElementById('custom_date_title');
    var selectedValueInput = document.getElementById('usd_iqd');
    var type = document.getElementById('type');
    
    var nameInput = document.getElementById('name');
    nameInput.hidden = select.value === '';

    if ((selectedOption === 'iqd' && type.value === 'expenses') || (selectedValueInput.value === 'iqd' && selectedOption === 'expenses')){
      customInput.style.display = 'inline-block';
      custom_date_Input.style.display = 'inline-block';
      custom_date_title.style.display = 'inline-block';
      customInput.required = true;
      custom_date_Input.required = true;
      custom_date_title.required = true;
      
    } else if ((selectedOption === 'usd' && type.value === 'expenses') || (selectedValueInput.value === 'usd' && selectedOption === 'expenses')){
      custom_date_Input.style.display = 'inline-block';
      custom_date_title.style.display = 'inline-block';
      customInput.style.display = 'none';
      customInput.required = false;
      custom_date_Input.required = true;
      custom_date_title.required = true;
      
    } else if (type.value === 'expenses'){
      custom_date_Input.style.display = 'inline-block';
      custom_date_title.style.display = 'inline-block';
      custom_date_Input.required = true;
      custom_date_title.required = true;
      
    } else {
      customInput.style.display = 'none';
      custom_date_Input.style.display = 'none';
      custom_date_title.style.display = 'none';
      customInput.required = false;
      custom_date_Input.required = false;
      custom_date_title.required = false;
      
    }
  }
  
function formatAmount(input) {
    let value = input.value.replace(/[^\d.]/g, ''); // Allow only digits and dot
    input.value = value;
}



const tenant_code = document.getElementById('tenant_code');
const result_pay_frequency = document.getElementById('result_pay_frequency'); 
const result_type = '';

function fetchTenantInfo(tenantCode) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_landlord_info.php?query=' + tenantCode, true);
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            const response = JSON.parse(xhr.responseText)
            
            if (type.value === 'rent' && response.currency === '<?php echo $translations['usd']; ?>') {
                const usdIqdSelect = document.getElementById('usd_iqd');
                
                usdIqdSelect.value = 'usd';
                usdIqdSelect.disabled = true;
                handleCurrencyChange();
                
                const name = document.getElementById('name');
                const name1SpanElement = document.getElementById('r_name_value_1');
                const name2SpanElement = document.getElementById('r_name_value_2');
                
                name.value = response.landlord_name;
                name1SpanElement.textContent = response.landlord_name;
                name2SpanElement.textContent = response.landlord_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value_1');
                
                amount.disabled = true;
                
                amount.value = response.price;
                amountElement.textContent = response.price;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value_1');
                
                cause.value = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date_landlord + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date_landlord + ' ) ';
                causeElement.textContent = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date_landlord + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date_landlord + ' ) ';

                result_pay_frequency.textContent = getPayFrequencyText(response.pay_frequency);
                result_pay_frequency.textContent = '<?php echo $translations['pay_frequency_receive']; ?>: ' + result_pay_frequency.textContent;
                
                formatAmount(amount);
                formatAmount(amountElement);
                updateSpanText();
                
            } else if (type.value === 'rent' && response.currency === '<?php echo $translations['iqd']; ?>') {
                const usdIqdSelect = document.getElementById('usd_iqd');
                
                usdIqdSelect.value = 'iqd';
                usdIqdSelect.disabled = true;
                handleCurrencyChange();
                
                const name = document.getElementById('name');
                const name1SpanElement = document.getElementById('r_name_value_1');
                const name2SpanElement = document.getElementById('r_name_value_2');
                
                name.value = response.landlord_name;
                name1SpanElement.textContent = response.landlord_name;
                name2SpanElement.textContent = response.landlord_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value_1');
                
                amount.disabled = true;
                
                amount.value = response.price;
                amountElement.textContent = response.price;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value_1');
                
                cause.value = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date_landlord + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date_landlord + ' ) ';
                causeElement.textContent = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date_landlord + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date_landlord + ' ) ';

                result_pay_frequency.textContent = getPayFrequencyText(response.pay_frequency);
                result_pay_frequency.textContent = '<?php echo $translations['pay_frequency_receive']; ?>: ' + result_pay_frequency.textContent;
                
                formatAmount(amount);
                formatAmount(amountElement);
                updateSpanText();
                
            } else if (type.value === 'security_deposit' && response.currency === '<?php echo $translations['usd']; ?>') {
                const usdIqdSelect = document.getElementById('usd_iqd');
                
                usdIqdSelect.value = 'usd';
                usdIqdSelect.disabled = true;
                handleCurrencyChange();
                
                const name = document.getElementById('name');
                const name1SpanElement = document.getElementById('r_name_value_1');
                const name2SpanElement = document.getElementById('r_name_value_2');
                
                name.value = response.tenant_name;
                name1SpanElement.textContent = response.tenant_name;
                name2SpanElement.textContent = response.tenant_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value_1');
                
                amount.disabled = true;
                
                amount.value = response.security_deposit;
                amountElement.textContent = response.security_deposit;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value_1');
                
                result_pay_frequency.textContent = '';
                
                cause.value = '<?php echo $translations['security_deposit_for']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ';
                causeElement.textContent = '<?php echo $translations['security_deposit_for']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ';

                updateSpanText();
                
                
            } else if (type.value === 'security_deposit' && response.currency === '<?php echo $translations['iqd']; ?>') {
                const usdIqdSelect = document.getElementById('usd_iqd');
                
                usdIqdSelect.value = 'iqd';
                usdIqdSelect.disabled = true;
                handleCurrencyChange();
                
                const name = document.getElementById('name');
                const name1SpanElement = document.getElementById('r_name_value_1');
                const name2SpanElement = document.getElementById('r_name_value_2');
                
                name.value = response.tenant_name;
                name1SpanElement.textContent = response.tenant_name;
                name2SpanElement.textContent = response.tenant_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value_1');
                
                amount.disabled = true;
                
                amount.value = response.security_deposit;
                amountElement.textContent = response.security_deposit;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value_1');
                
                result_pay_frequency.textContent = '';
                
                cause.value = '<?php echo $translations['security_deposit_for']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ';
                causeElement.textContent = '<?php echo $translations['security_deposit_for']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ';

                updateSpanText();
            }
            

            
            
            
                
        }
    };
    // Send the AJAX request
    xhr.send();
};

function getPayFrequencyText(pay_frequency) {
    switch (pay_frequency) {
        case 1:
            return '<?php echo $translations['rent_1_month']; ?>';
        case 2:
            return '<?php echo $translations['rent_2_month']; ?>';
        case 3:
            return '<?php echo $translations['rent_3_month']; ?>';
        case 4:
            return '<?php echo $translations['rent_4_month']; ?>';
        case 6:
            return '<?php echo $translations['rent_6_month']; ?>';
        case 12:
            return '<?php echo $translations['rent_1_year']; ?>';
        case 24:
            return '<?php echo $translations['rent_2_year']; ?>';
    }
}

function handleTypeChange(select) {
    // Call the updateSpanText function
    updateSpanText();

    // Call the handleChange function
    handleChange(select);

    // Call the fetchTenantInfo function with the initial tenant_code value
    fetchTenantInfo(tenant_code.value);

    // Disable the onchange event
    select.disabled = true;
}

</script>

