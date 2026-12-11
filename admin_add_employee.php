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
mysqli_close($conn);
?>




<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['employee_add']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/receipt_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['employee_add']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="admin_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); please_wait(); return false;"><?php echo $translations['add']; ?></a></li>
</ul> 



<form class="add_employee_form" id="add_employee_form" action="admin_add_employee_save.php" method="POST" name="add_employee_form" enctype="multipart/form-data">
    <table class="add_employee_table">
        <tbody>
            <tr>
                <td colspan = '4' ><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black"><?php echo $translations['employee_information']; ?></span></td>
            </tr>
            <tr>
                <td><input type="text" id="contractor_national_id_number" name="contractor_national_id_number" placeholder="<?php echo $translations['employee_national_id']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()"></td>
                
                <td><input type="text" id="phone_number" name="phone_number" placeholder="<?php echo $translations['phone_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('contractor_national_id_number').focus()"></td>
                <td><input type="text" id="name" name="name" placeholder="<?php echo $translations['employee_name']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number').focus()"></td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch" id = "branch">
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo $branch; ?>"><?php echo $branch; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                
                <td><input type="text" id="password" name="password" placeholder="Password" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^A-Za-z0-9.@-]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('salary').focus()"></td>
                <td style="position: relative;"><span id="username_availability" style="position: absolute; z-index: 1; display: none; background-color: white; padding: 5px; border: 1px solid #ccc; top:-40px; left:40px; "></span><input type="text" id="username" name="username" placeholder="Username" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^a-z0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('password').focus()"></td>
                <td><input type="text" id="house_number" name="house_number" placeholder="<?php echo $translations['employee_house_number']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('username').focus()"></td>
                <td><input type="text" id="location" name="location" placeholder="<?php echo $translations['employee_location']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('house_number').focus()"></td>

            </tr>
            <tr>
                <td>
                    <label for="photo" class="custom-upload-btn"><span class = 'button-text'><?php echo $translations['upload_id']; ?></span><img src="/image/pdf.png" class = 'button-icon'></label>
                    <input type="file" name="photo" id="photo" accept=".pdf" onchange="displayFileInfo(this); validateFile(this);">
                    <div id="file-info" style = "direction: rtl;"></div>
                    <div id="file-error"></div>
                </td>
            </tr>
            <tr>
                <td>
                    <p id = "please_wait" style="display: none;"><?php echo $translations['please_wait']; ?></p>
                </td>
            </tr>
            <tr>
                <td colspan = '4' style = 'padding-top: 50px;'><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black;"><?php echo $translations['employee_salary_and_bonus']; ?></span></td>
            </tr>
            <tr>
                <td><!--<input type="text" id="net_bonus" name="net_bonus" placeholder="<?php echo $translations['employee_net_bonus']; ?> %" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="validateBonus(this)" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('').focus()">--></td>
                <td><input type="text" id="self_bonus" name="self_bonus" placeholder="<?php echo $translations['employee_self_bonus']; ?> %" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="validateBonus(this)" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('net_bonus').focus()"></td>
                <td><input type="text" id="gross_bonus" name="gross_bonus" placeholder="<?php echo $translations['employee_gross_bonus']; ?> %" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="validateBonus(this)" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('self_bonus').focus()"></td>
                <td><input type="text" id="salary" name="salary" placeholder="<?php echo $translations['employee_basic_salary']; ?> ($)" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('gross_bonus').focus()"></td>

            </tr>
            <tr>
                <td><input type="text" id="self_bonus_add" name="self_bonus_add" placeholder="<?php echo $translations['self_bonus_add']; ?> %" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="validateBonus(this)" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('house_number').focus()"></td>
                <td><input type="text" id="self_income" name="self_income" placeholder="<?php echo $translations['self_income']; ?> ($)" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('gross_bonus').focus()"></td>
                <td colspan = '2' style = 'padding-top: 50px;'><?php echo $translations['self_income_increase']; ?><br><button type= 'button' onclick="toggleInfo()" class = 'information_button'><?php echo $translations['for_more_information']; ?></button><select id="self_income_select" name="self_income_select" onchange="toggleInputs(this.value)">
                    <option value = 'yes'>بەڵێ</option>
                    <option value = 'no' selected>نەخێر</option>
                    </select>
                    <span id="infoText" style="display: none; font-size: 18px; color: green;"><?php echo $translations['employee_bonus_information']; ?></span>
                </td>
            </tr>
            <tr>
                <td colspan = '4' style = 'padding-top: 50px;'><span style="unicode-bidi: embed; direction: rtl; text-align: center; font-size: 30px; border-bottom: 2px solid black;"><?php echo $translations['employee_permits']; ?></span></td>
            </tr>
            <tr>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_ask_publish_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="ask_publish_add" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_police_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="police_add" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_contract_edit']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="contract_edit" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_contract_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="contract_add" value="1"></div>
                </td>
            </tr>
            <tr>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_expenses_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="expenses_add" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_tenant_delete']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="rent_system_delete" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_tenant_edit']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="tenant_renew" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_tenant_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="rent_system_add" value="1"></div>
                </td>
            </tr>
            <tr>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_realestates_delete']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_delete" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_projects_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="projects_add" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_realestates_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_add" value="1"></div>
                </td>
                <td style = 'border-bottom: 2px solid black;'><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_receipt_add']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="receipt_add" value="1"></div>
                </td>
            </tr>
            <tr>
                <td></td>
                <td><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_vault_search']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="vault" value="1"></div>
                </td>
                <td><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_realestates_send_sms']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="realestates_sms" value="1"></div>
                </td>
                <td><div class="checkbox-wrapper-14">
                    <span><?php echo $translations['employee_projects_delete']; ?></span><br><input id="s1-14" type="checkbox" class="switch" name="projects_delete" value="1"></div>
                </td>
            </tr>
        </tbody>
    </table>
</form>

<script>

toggleInputs();

    
document.addEventListener('DOMContentLoaded', function () {
  const usernameInput = document.getElementById('username');
  const usernameAvailability = document.getElementById('username_availability');

  usernameInput.addEventListener('input', function () {
    const username = usernameInput.value;
    if (username.trim() === '') {
      usernameAvailability.style.display = 'none'; // Hide the message if the input is empty
      return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'check_username_availability.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

    xhr.onload = function () {
      if (xhr.status === 200) {
        if (xhr.responseText.trim() === '') {
          usernameAvailability.style.display = 'none'; // Hide the message if the response is empty
        } else {
          usernameAvailability.style.display = 'inline-block';
          usernameAvailability.innerHTML = xhr.responseText;
        }
      }
    };

    xhr.send('username=' + username);
  });
});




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
    
    

function checkInput() {
  var salary = document.getElementById('salary').value;
  var phone_number = document.getElementById('phone_number').value;
  var name = document.getElementById('name').value;
  var username = document.getElementById('username').value;
  var self_bonus = document.getElementById('self_bonus').value;
  var gross_bonus = document.getElementById('gross_bonus').value;

  // REMOVE THIS because net_bonus input is commented
  // var net_bonus = document.getElementById('net_bonus').value;

  var branch = document.getElementById('branch').value;
  var password = document.getElementById('password').value;
  var contractor_national_id_number = document.getElementById('contractor_national_id_number').value;
  var location = document.getElementById('location').value;
  var house_number = document.getElementById('house_number').value;
  var selfIncomeSelect = document.getElementById('self_income_select');
  var selfIncome = document.getElementById('self_income').value;
  var selfBonusAdd = document.getElementById('self_bonus_add').value;

  var emptyInputs = [];

  if (branch === '') emptyInputs.push('(<?php echo $translations['choose_branch']; ?>)');
  if (name === '') emptyInputs.push('(<?php echo $translations['employee_name']; ?>)');
  if (phone_number === '') emptyInputs.push('(<?php echo $translations['employee_phone_number']; ?>)');
  if (contractor_national_id_number === '') emptyInputs.push('(<?php echo $translations['employee_national_id']; ?>)');
  if (location === '') emptyInputs.push('(<?php echo $translations['employee_location']; ?>)');
  if (house_number === '') emptyInputs.push('(<?php echo $translations['employee_house_number']; ?>)');
  if (username === '') emptyInputs.push('(username)');
  if (password === '') emptyInputs.push('(password)');

  if (selfIncomeSelect.value === 'yes') {
    if (selfIncome === '') emptyInputs.push('(<?php echo $translations['self_income']; ?>)');
    if (selfBonusAdd === '') emptyInputs.push('(<?php echo $translations['self_bonus_add']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('add_employee_form').submit();
  } else {
    alert('<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', '));
  }
}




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

function validateFile(input) {
    var file = input.files[0];
    var allowedTypes = ['application/pdf'];

    if (file && allowedTypes.includes(file.type)) {
        displayFileInfo(input);
    } else {
        alert('Please select a valid PDF file.');
        input.value = '';
        displayFileInfo();
    }
}

function displayFileInfo(input) {
    var fileInput = document.getElementById('photo');
    var fileInfo = document.getElementById('file-info');
    var fileError = document.getElementById('file-error');

    if (fileInput.files.length > 0) {
        var fileSizeInBytes = fileInput.files[0].size;
        var fileSizeInMB = fileSizeInBytes / (1024 * 1024); // Convert to megabytes

        fileInfo.innerHTML = '<?php echo $translations['id_selected']; ?> ' + fileInput.files[0].name + ' (' + fileSizeInMB.toFixed(2) + ' MB)';
        fileError.innerHTML = ''; // Clear any previous error message
    } else {
        fileInfo.innerHTML = '';
        fileError.innerHTML = '<?php echo $translations['please_select_an_id']; ?>';
    }
}

function please_wait(){
            var please_wait = document.getElementById("please_wait");
            please_wait.style.display = "block";
        }
</script>




