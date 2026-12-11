<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}

require_once('css/css_version.php');

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];

// Retrieve the username from the URL parameter
if (!isset($_GET['username'])) {
  header("Location: user_database.php");
  exit();
}
$username = $_GET['username'];

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}


// Fetch the user's existing data
$query = "SELECT * FROM credentials WHERE username = '$username'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $branch_name = $row['branch'];
  $username_kurdish = $row['username_kurdish'];
  $location = $row['location'];
  $contractor_phone_number = $row['contractor_phone_number'];
  $house_number = $row['house_number'];
  $password = $row['password'];
  $salary = $row['salary'];
  $gross_bonus = $row['gross_bonus'];
  $net_bonus = $row['net_bonus'];
  $self_bonus = $row['self_bonus'];
  $contract_add = $row['contract_add'];
  $contract_edit = $row['contract_edit'];
  $police_add = $row['police_add'];
  $ask_publish_add = $row['ask_publish_add'];
  $rent_system_add = $row['rent_system_add'];
  $tenant_renew = $row['tenant_renew'];
  $vault = $row['vault'];
  $expenses_add = $row['expenses_add'];
  $receipt_add = $row['receipt_add'];
  $realestates_add = $row['realestates_add'];
  $realestates_delete = $row['realestates_delete'];
  $projects_add = $row['projects_add'];
  $projects_delete = $row['projects_delete'];
  $realestates_sms = $row['realestates_sms'];
  $rent_system_delete = $row['rent_system_delete'];
  $self_income = $row['self_income'];
  $self_bonus_add = $row['self_bonus_add'];
  
  $contract = $row['contract'];
  $receipt = $row['receipt'];
  $employee = $row['employee'];
  $profit_loss = $row['profit_loss'];
  $rent_system = $row['rent_system'];
  $ask_publish = $row['ask_publish'];
  $realestates = $row['realestates'];

  if($row['username'] !== 'accountant'){
      echo '
<!DOCTYPE html>
<html>
<head>
    <title>' . $translations['employee_info_edit'] . '</title>
    <link rel="stylesheet" href="/css/receipt_style.css?v=' . $css_version . '">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1>' . $translations['employee_info_edit'] . '</h1>
    
</div>
    
<ul class="navbar">
    <li><a onclick="return confirm(\'' . $translations['are_you_sure_to_leave_unsaved'] . '\')" class="back_button" id="back_button" href="admin_edit_employee.php">' . $translations['back'] . '</a></li>
    <li><a href="#" onclick="document.getElementById(\'edit_user_form\').submit();">' . $translations['employee_info_edit'] . '</a></li>
</ul> 

    
<form id="edit_user_form" action="update_user.php" method="POST">
    <table class="edit_user_table">
        <tbody>
            <tr>
                <td colspan="4" style="font-size: 30px; color: blue; direction: rtl; text-align: right; padding-right: 20px;">' . $translations['employee_name_one'] . ': ' . $username_kurdish . '</td>
            </tr>
            <tr>
                <td colspan="4"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue;">' . $translations['employee_information'] . '</span></td>
            </tr>
            <tr>
                <td><span>' . $translations['employee_house_number'] . '</span><br><input type="text" id="house_number" name="house_number" placeholder="' . $translations['employee_house_number'] . ' (' . $translations['new'] . ')" autocomplete="off" value="' . $house_number . '"></td>
                <td><span>' . $translations['employee_location'] . '</span><br><input type="text" id="location" name="location" placeholder="' . $translations['employee_location'] . ' (' . $translations['new'] . ')" autocomplete="off" value="' . $location . '"></td>
                <td><span>' . $translations['phone_number'] . '</span><br><input type="text" id="phone_number" name="phone_number" placeholder="' . $translations['phone_number'] . ' (' . $translations['new'] . ')" autocomplete="off" oninput="validatePhoneNumber(this)" value="' . $contractor_phone_number . '"></td>
                <td class="branch">
                    <span>' . $translations['branch_name'] . '</span><br>
                    <select name="branch_name">';
                    
                    foreach ($branches as $branch) {
                        $selected = ($branch == $branch_name) ? 'selected' : '';
                        echo '<option value="' . $branch . '" ' . $selected . '>' . $branch . '</option>';
                        
                    }
                    
    echo '</select>
                
                 <tr>
                <td><input type="hidden" name="username" value="' . $username . '"></td>
            </tr>
            <tr>
                <td colspan="4"><span>' . $translations['new_password'] . '</span><br><input type="text" id="password" name="password" placeholder="' . $translations['new_password'] . '" autocomplete="off" oninput="validatePassword(this)"></td>
            </tr>
            <tr>
                <td colspan="4" style="padding-top: 50px;"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue">' . $translations['employee_salary_and_bonus'] . '</span></td>
            </tr>
            <tr>
                <td><!--<span>% ' . $translations['employee_net_bonus'] . '</span><br><input type="text" id="net_bonus" name="net_bonus" placeholder="% ' . $translations['employee_net_bonus'] . '" autocomplete="off" oninput="validateBonus(this)" value="' . $net_bonus . '">--></td>
                <td><span>% ' . $translations['employee_self_bonus'] . '</span><br><input type="text" id="self_bonus" name="self_bonus" placeholder="% ' . $translations['employee_self_bonus'] . '" autocomplete="off" oninput="validateBonus(this)" value="' . $self_bonus . '"></td>
                <td><span>% ' . $translations['employee_gross_bonus'] . '</span><br><input type="text" id="gross_bonus" name="gross_bonus" placeholder="% ' . $translations['employee_gross_bonus'] . '" autocomplete="off" oninput="validateBonus(this)" value="' . $gross_bonus . '"></td>
                <td><span>$ ' . $translations['employee_basic_salary'] . '</span><br><input type="text" id="salary" name="salary" placeholder="$ ' . $translations['employee_basic_salary'] . '" autocomplete="off" value="' . $salary . '"></td>
            </tr>
            <tr>
                <td><span>% ' . $translations['self_bonus_add'] . '</span><br><input type="text" id="self_bonus_add" name="self_bonus_add" placeholder="' . $translations['self_bonus_add'] . ' %" value="' . $self_bonus_add . '" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="validateBonus(this)" onkeydown="javascript:if (event.keyCode == 13) document.getElementById(\'house_number\').focus()"></td>
                <td><span>$ ' . $translations['self_income'] . '</span><br><input type="text" id="self_income" name="self_income" placeholder="' . $translations['self_income'] . ' ($)" value="' . $self_income . '" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, \'\')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById(\'gross_bonus\').focus()"></td>
                <td colspan="2" style="padding-top: 50px;">' . $translations['self_income_increase'] . '<br><button type="button" onclick="toggleInfo()" class="information_button">' . $translations['for_more_information'] . '</button><select id="self_income_select" name="self_income_select" onchange="toggleInputs(this.value)">
                    <option value="yes"' . ($self_income > 0 ? ' selected' : '') . '>بەڵێ</option>
                    <option value="no"' . ($self_income <= 0 ? ' selected' : '') . '>نەخێر</option>
                    </select>
                    <span id="infoText" style="display: none; font-size: 18px; color: green;">' . $translations['employee_bonus_information'] . '</span>
                </td>
            </tr>
            <tr>
                <td colspan="4" style="padding-top: 50px;"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue;">' . $translations['employee_permits'] . '</span></td>
            </tr>
            <tr>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_ask_publish_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="ask_publish_add"' . ($ask_publish_add == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_police_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="police_add"' . ($police_add == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_contract_edit'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="contract_edit"' . ($contract_edit == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_contract_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="contract_add"' . ($contract_add == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
                <tr>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_expenses_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="expenses_add"' . ($expenses_add == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_tenant_delete'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="rent_system_delete"' . ($rent_system_delete == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_tenant_edit'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="tenant_renew"' . ($tenant_renew == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_tenant_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="rent_system_add"' . ($rent_system_add == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
            <tr>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_realestates_delete'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_delete"' . ($realestates_delete == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_projects_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="projects_add"' . ($projects_add == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_realestates_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_add"' . ($realestates_add == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_receipt_add'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="receipt_add"' . ($receipt_add == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_vault_search'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="vault"' . ($vault == 1 ? ' checked' : '') . '></div>
                </td>
                <td><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_realestates_send_sms'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_sms"' . ($realestates_sms == 1 ? ' checked' : '') . '></div>
                </td>
                <td><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee_projects_delete'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="projects_delete"' . ($projects_delete == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
        </tbody>
    </table>
</form>';

  } else {
      echo '
<!DOCTYPE html>
<html>
<head>
    <title>' . $translations['accountant_info_edit'] . '</title>
    <?php require_once(\'css/css_version.php\'); ?>
    <link rel="stylesheet" href="/css/receipt_style.css?v=' . $css_version . '">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1>' . $translations['accountant_info_edit'] . '</h1>
    
</div>
    
<ul class="navbar">
    <li><a onclick="return confirm(\'' . $translations['are_you_sure_to_leave_unsaved'] . '\')" class="back_button" id="back_button" href="admin_database.php">' . $translations['back'] . '</a></li>
    <li><a href="#" onclick="document.getElementById(\'edit_user_form\').submit();">' . $translations['accountant_info_edit'] . '</a></li>
</ul> 

    
<form id="edit_user_form" action="update_user.php" method="POST">
    <table class="edit_user_table">
        <tbody>
            <tr>
                <td colspan="4"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue;">' . $translations['accountant_information'] . '</span></td>
            </tr>
            <tr>
                <td><span>' . $translations['employee_house_number'] . '</span><br><input type="text" id="house_number" name="house_number" placeholder="' . $translations['employee_house_number'] . ' (' . $translations['new'] . ')" autocomplete="off" value="' . $house_number . '"></td>
                <td><span>' . $translations['employee_location'] . '</span><br><input type="text" id="location" name="location" placeholder="' . $translations['employee_location'] . ' (' . $translations['new'] . ')" autocomplete="off" value="' . $location . '"></td>
                <td><span>' . $translations['phone_number'] . '</span><br><input type="text" id="phone_number" name="phone_number" placeholder="' . $translations['phone_number'] . ' (' . $translations['new'] . ')" autocomplete="off" oninput="validatePhoneNumber(this)" value="' . $contractor_phone_number . '"></td>
                <td><span>' . $translations['accountant_name'] . '</span><br><input type="text" id="house_number" name="username_kurdish" placeholder="' . $translations['accountant_name'] . ' (' . $translations['new'] . ')" autocomplete="off" value="' . $username_kurdish . '"></td>
            <tr>
                <td><input type="hidden" name="username" value="' . $username . '"></td>
            </tr>
            <tr>
                <td colspan="4"><span>' . $translations['new_password'] . '</span><br><input type="text" id="password" name="password" placeholder="' . $translations['new_password'] . '" autocomplete="off" oninput="validatePassword(this)"></td>
            </tr>
            <tr>
                <td colspan="4" style="padding-top: 50px;"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue">' . $translations['accountant_salary'] . '</span></td>
            </tr>
            <tr>
                <td colspan = "4" ><span>$</span><br><input type="text" id="salary" name="salary" placeholder="$ ' . $translations['accountant_salary'] . '" autocomplete="off" value="' . $salary . '"></td>
            </tr>
            <tr>
                <td colspan="4" style="padding-top: 50px;"><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black; color: blue;">' . $translations['accountant_permits'] . '</span></td>
            </tr>
            <tr>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['profit_loss'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="profit_loss"' . ($profit_loss == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['employee'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="employee"' . ($employee == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['receipt'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="receipt"' . ($receipt == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['contracts'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="contract"' . ($contract == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
            <tr>
                
                
                
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['realestates'] . ' ' . $translations['and'] . ' ' . $translations['projects'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="realestates"' . ($realestates == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['ask_publish'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="ask_publish"' . ($ask_publish == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['rent_system'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="rent_system"' . ($rent_system == 1 ? ' checked' : '') . '></div>
                </td>
                <td style="border-bottom: 2px solid black;"><div class="checkbox-wrapper-14">
                    <span>' . $translations['vault'] . '</span><br><input id="s1-14" type="checkbox" class="switch" name="vault"' . ($vault == 1 ? ' checked' : '') . '></div>
                </td>
            </tr>
        </tbody>
    </table>
</form>';
  }
  
  
  
} else {
  // User not found, handle the error
  header("Location: user_database.php");
  exit();
}

// Close the database connection
$conn->close();
?>



<script>
    function validatePhoneNumber(input) {
        // Remove any non-English numbers
        input.value = input.value.replace(/[^0-9]/g, '');
    }

    function validateBonus(input) {
        // Remove any non-numeric characters
        input.value = input.value.replace(/[^0-9.]/g, '');

        // Ensure the value is within the range of 0 to 100
        var bonus = parseFloat(input.value);
        if (bonus < 0 || bonus > 100) {
            input.value = ''; // Clear the input value
            alert('<?php echo $translations['employee_bonus_note']; ?>'); // Display error message
        }
    }
    
    function validatePassword(input) {
        // Remove any non-English letters, numbers, or specific special characters (@, #, $)
        input.value = input.value.replace(/[^a-zA-Z0-9@#$-]/g, '');
    }
    
    
    var salaryInput = document.getElementById('salary');
var netBonusInput = document.getElementById('net_bonus');

salaryInput.addEventListener('input', function() {
  // Check if the "salary" input is filled
  if (salaryInput.value.trim() !== '') {
    // If filled, disable the "net_bonus" input
    netBonusInput.disabled = true;
    netBonusInput.value = '';
  } else {
    // If not filled, enable the "net_bonus" input
    netBonusInput.disabled = false;
  }
});


netBonusInput.addEventListener('input', function() {
  // Check if the "net_bonus" input is filled
  if (netBonusInput.value.trim() !== '') {
    // If filled, disable the "salary" input
    salaryInput.disabled = true;
    salaryInput.value = '';
  } else {
    // If not filled, enable the "salary" input
    salaryInput.disabled = false;
  }
});

function toggleInfo() {
    var infoText = document.getElementById('infoText');
    infoText.style.display = infoText.style.display === 'none' ? 'block' : 'none';
}

function toggleInputs(selectedValue) {
    var selfBonusInput = document.getElementById('self_bonus_add');
    var selfIncomeInput = document.getElementById('self_income');

    if (selectedValue === 'yes') {
        selfBonusInput.style.display = 'block';
        selfIncomeInput.style.display = 'block';
    } else {
        selfBonusInput.style.display = 'none';
        selfIncomeInput.style.display = 'none';
    }
}

</script>
