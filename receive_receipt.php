<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['receipt_add'] !== 1) {
  header("Location: user_database.php");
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
    <?php if(isset($_GET['from_receive_receipt'])) { ?>
    <li><a href="rent_system_search.php"><?php echo $translations['back']; ?></a></li>
    <?php } else { ?>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <?php } ?>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['print']; ?></a></li>
</ul> 



<form class="receipt_form" id="receipt_form" action="receive_receipt_save.php" method="POST">
    <table class="receive_receipt_table">
        <tbody>
            <tr>
                <td class="money_type"><select id="usd_iqd" name="usd_iqd" onchange="handleCurrencyChange(); handleChange(this);">
                        <option value="" disabled selected hidden><?php echo $translations['choose_currency']; ?></option>
                        <option value="usd"><?php echo $translations['usd']; ?></option>
                        <option value="iqd"><?php echo $translations['iqd']; ?></option>
                    </select>
                </td>
                <td><input type="text" id="amount" name="amount" placeholder="<?php echo $translations['money_amount']; ?>" autocomplete="off" oninput="formatAmount(this)" hidden></td>
                <td><input type="text" id="name" name="name" placeholder="<?php echo $translations['receipt_giver_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" hidden></td>
                <td>
                    <select id="type" name="type" onchange="updateSpanText(); handleChange(this); <?php if(isset($_GET['from_receive_receipt'])) echo 'fetchTenantInfo(tenant_code.value); handleTypeChange(this);'; ?>">
                        <option value="" disabled selected hidden><?php echo $translations['receipt_type']; ?></option>
                        <option value="sell" <?php if(isset($_GET['from_receive_receipt'])) echo 'hidden'; ?>><?php echo $translations['sell_receipt']; ?></option>
                        <option value="rent" <?php if(!isset($_GET['from_receive_receipt'])) echo 'hidden'; ?>><?php echo $translations['rent_receipt']; ?></option>
                        <option value="security_deposit" <?php if(!isset($_GET['from_receive_receipt']) || $security_deposit > 0) echo 'hidden'; ?>><?php echo $translations['security_deposit_receipt']; ?></option>
                        <option value="commission" <?php if(isset($_GET['from_receive_receipt'])) echo 'hidden'; ?>><?php echo $translations['commission_receipt']; ?></option>
                        <option value="other" <?php if(isset($_GET['from_receive_receipt'])) echo 'hidden'; ?>><?php echo $translations['other_receipt']; ?></option>
                    </select>
                </td>
            </tr> 
            <tr>
                
                <td><input type="text" <?php if(!isset($_GET['from_receive_receipt'])) echo 'hidden'; ?> id="late_fine_amount" name="late_fine_amount" placeholder="<?php echo $translations['late_fine_amount']; ?>" autocomplete="off" oninput="formatAmount(this)"></td>
                <td></td>
                <td id="result_pay_frequency" style="display: none; unicode-bidi: embed; direction: rtl; color: green;"></td>
                <td><input type="text" name="tenant_code" id="tenant_code" style="display: none;" value="<?php echo $_GET['tenant_code']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9R]/g, '')" hidden></td>

            </tr>
            <tr>
                <td></td>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['usd_price']; ?> (<?php echo $translations['today']; ?>)" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9.]/g, ''); this.value = this.value.substr(0, 4);"></td>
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
        <td class="r_receipt_number" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_number']; ?>: </td>
        <td class="r_type" colspan = "2"><?php echo $translations['receipt_type']; ?>: <?php echo $translations['receive']; ?> (<span id="r_type"></span>)</td>
    </tr>
    <tr class = 'dashed_line'>
        <td class="r_date" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['date']; ?>: <span><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></span></td>
        <td class="r_branch" style="unicode-bidi: embed; direction: rtl; text-align: right;">ناوی لق / فرع: <?php echo ($_SESSION['branch']);?></td>
    </tr>
    <tr>
        <td colspan = '2' class="r_name" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['received_from']; ?> : <span id="r_name_value_1" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="r_amount" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_amount']; ?>: (<span class="span_number" id="r_amount_value" class = "dotted_line"></span>)  <span  id="r_money_type_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="r_cause" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['receipt_cause']; ?>: <span id="r_cause_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="r_note" style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['note']; ?>: <span id="r_note_value" class = "dotted_line"></span></td>
    </tr>
    <tr>
        <td colspan = '2' style = "height: 30px;"></td>
    </tr>
    <tr>
        <td class="r_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px; "><?php echo $translations['receipt_giver_name_one']; ?>: <span id="r_name_value_2"></span></td>
        <td class="r_receiver_name" style="unicode-bidi: embed; direction: rtl; text-align: center; min-width: 390px;"><?php echo $translations['receipt_employee']; ?>: <span><?php echo ($_SESSION['username_kurdish']);?></span></td>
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


function updateSpanText() {
  var selectElement = document.getElementById("type");
  var spanElement = document.getElementById("r_type");
  var tenantCodeInput = document.getElementById("tenant_code");
  var result_pay_frequency = document.getElementById("result_pay_frequency");
  
  spanElement.textContent = selectElement.options[selectElement.selectedIndex].text;
  
  if (selectElement.value === "rent" || selectElement.value === "security_deposit") {
            tenantCodeInput.style.display = "";
            result_pay_frequency.style.display = "";

        } else {
            tenantCodeInput.style.display = "none";
            result_pay_frequency.style.display = "none";

            
        }
}


function checkInput() {
  var type = document.getElementById('type').value;
  var usd_iqd = document.getElementById('usd_iqd').value;
  var cause = document.getElementById('cause').value;
  var name = document.getElementById('name').value;
  var amount = document.getElementById('amount').value;
  var tenant_code = document.getElementById('tenant_code').value;
  var custom_text = document.getElementById('custom_text').value;

  var emptyInputs = [];

  if (type === '') {
    emptyInputs.push('(<?php echo $translations['receipt_type']; ?>)');
  }
  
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


document.addEventListener('DOMContentLoaded', function() {
    function bindInputValues(inputId, outputId) {
        const inputElement = document.getElementById(inputId);
        const outputElement = document.getElementById(outputId);

        inputElement.addEventListener('input', function() {
            outputElement.textContent = inputElement.value;
        });
    }

    bindInputValues('amount', 'r_amount_value');
    bindInputValues('name', 'r_name_value_1');
    bindInputValues('name', 'r_name_value_2');
    bindInputValues('cause', 'r_cause_value');
    bindInputValues('note', 'r_note_value');
});



const tenant_code = document.getElementById('tenant_code');
const result_pay_frequency = document.getElementById('result_pay_frequency'); 
const result_type = '';

function fetchTenantInfo(tenantCode) {
    const xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_tenant_info.php?query=' + tenantCode, true);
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
                
                name.value = response.tenant_name;
                name1SpanElement.textContent = response.tenant_name;
                name2SpanElement.textContent = response.tenant_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value');
                
                amount.disabled = true;
                
                amount.value = response.price;
                amountElement.textContent = response.price;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value');
                
                cause.value = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date + ' ) ';
                causeElement.textContent = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date + ' ) ';

                result_pay_frequency.textContent = getPayFrequencyText(response.pay_frequency);
                result_pay_frequency.textContent = '<?php echo $translations['pay_frequency']; ?>: ' + result_pay_frequency.textContent;
                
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
                
                name.value = response.tenant_name;
                name1SpanElement.textContent = response.tenant_name;
                name2SpanElement.textContent = response.tenant_name;
                
                const amount = document.getElementById('amount');
                const amountElement = document.getElementById('r_amount_value');
                
                amount.disabled = true;

                amount.value = response.price;
                amountElement.textContent = response.price;
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value');
                
                cause.value = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date + ' ) ';
                causeElement.textContent = '<?php echo $translations['rent_of']; ?>' + ' ( ' + response.type + ' ) ' + '<?php echo $translations['in']; ?>' + ' ( ' + response.location + ' ) ' + '<?php echo $translations['realestate_number']; ?>' + ' ( ' + response.realestate_number + ' ) ' +'<?php echo $translations['from_date']; ?>' + ' ( ' + response.from_date + ' ) ' + '<?php echo $translations['to_date']; ?>' + ' ( ' + response.to_date + ' ) ';

                result_pay_frequency.textContent = getPayFrequencyText(response.pay_frequency);
                result_pay_frequency.textContent = '<?php echo $translations['pay_frequency']; ?>: ' + result_pay_frequency.textContent;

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
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value');
                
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
                
                const cause = document.getElementById('cause');
                const causeElement = document.getElementById('r_cause_value');
                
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

function handleChange(select) {
    var selectedOption = select.options[select.selectedIndex].value;
    var customInput = document.getElementById('custom_text');
    var selectedValueInput = document.getElementById('usd_iqd');
    var type = document.getElementById('type');
    
    var nameInput = document.getElementById('name');
    nameInput.hidden = select.value === '';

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

