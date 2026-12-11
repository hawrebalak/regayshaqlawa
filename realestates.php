<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['realestates_add'] !== 1) {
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

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$realestate_name_query = "SELECT DISTINCT realestate_name FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $realestate_name_query);
$realestates = array();
while ($row = mysqli_fetch_assoc($result)) {
    $realestates[] = $row['realestate_name'];
}

$locations_query = "SELECT DISTINCT location FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";
$locations_result = mysqli_query($conn, $locations_query);
$locations = array();
while ($row = mysqli_fetch_assoc($locations_result)) {
    $locations[] = $row['location'];
}


mysqli_close($conn);
?>






<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['realestates_add']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/realestates_style.css?v=<?php echo $css_version; ?>">

    <meta charset="UTF-8">
</head>

<body>
<div class="header">
    <h1><?php echo $translations['realestates_add']; ?></h1>
</div>

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
</ul>


<form class="realestates" id="realestates_form" action="realestates_save.php" method="POST">
    <table class="realestates_table">
        <tbody>
            <tr>
                <td><input type="text" name="name" placeholder="<?php echo $translations['realestate_employee_name']; ?>" id="name" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="if (event.keyCode == 13) document.getElementById('phone_number_1').focus()"></td>
                <td class="realestate_name">
                    <input type="text" name="realestate_name" id="realestate_name" list="realestates_list" autocomplete="off" onchange="handleChange(this)" placeholder="<?php echo $translations['realestate_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="realestates_list">
                        <?php
                        foreach ($realestates as $realestate_name): ?>
                        <option value="<?php echo $realestate_name; ?>"><?php echo $realestate_name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
            </tr>
            <tr>
                <td><input type="text" name="phone_number_1" placeholder="<?php echo $translations['phone_number_1']; ?>" id="phone_number_1" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number_2').focus()"></td>
                <td class="location">
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="<?php echo $translations['location']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('exact_location').focus()">
                    <datalist id="locations_list">
                        <?php
                        foreach ($locations as $location): ?>
                        <option value="<?php echo $location; ?>"><?php echo $location; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
            </tr>
            <tr>
                <td><input type="text" name="phone_number_2" placeholder="<?php echo $translations['phone_number_2']; ?>" id="phone_number_2" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                <td><input type="text" name="exact_location" placeholder="<?php echo $translations['realestate_location']; ?>" id="exact_location" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('name').focus()"></td>
            </tr>
            <tr>
                <td><span class = "span_input_title"><?php echo $translations['agency']; ?></span><br><input class = "radio" type="radio" name="company" id="no" value="no"></td>
                <td><span class = "span_input_title"><?php echo $translations['company']; ?></span><br><input class = "radio" type="radio" name="company" id="yes" value="yes"></td>
            </tr>
        </tbody>
    </table>
</form>

<script>
function checkInput() {
    var realestate_name = document.getElementById('realestate_name').value;
    var location = document.getElementById('location').value;
    var exact_location = document.getElementById('exact_location').value;
    var name = document.getElementById('name').value;
    var phone_number_1 = document.getElementById('phone_number_1').value;
    var radioButtons = document.querySelectorAll('input[name="company"]');


    var emptyInputs = [];
    var selectedCompany = false;

    if (realestate_name === '') {
        emptyInputs.push('(<?php echo $translations['realestate_name']; ?>)');
    }

    if (location === '') {
        emptyInputs.push('(<?php echo $translations['location']; ?>)');
    }
    
    if (exact_location === '') {
        emptyInputs.push('(<?php echo $translations['realestate_location']; ?>)');
    }

    if (name === '') {
        emptyInputs.push('(<?php echo $translations['realestate_employee_name']; ?>)');
    }

    if (phone_number_1 === '') {
        emptyInputs.push('(<?php echo $translations['phone_number_1']; ?>)');
    }
    
    for (var i = 0; i < radioButtons.length; i++) {
        if (radioButtons[i].checked) {
            selectedCompany = true;
            break;
        }
    }

    if (!selectedCompany) {
        emptyInputs.push('(<?php echo $translations['company_or_agency']; ?>)');
    }


    if (emptyInputs.length === 0) {
        document.getElementById('realestates_form').submit();
    } else {
        var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
        alert(alertMessage);
    }
}

function handleChange(select) {
  var selectedOption = select.options[select.selectedIndex].value;
  var customInput = document.getElementById('custom_text');
  var selectedValueInput = document.getElementById('selected_value');

  if (selectedOption === '<?php echo $translations['new_name']; ?>') {
    customInput.style.display = 'inline-block';
    customInput.required = true;
    selectedValueInput.value = customInput.value;
  } else {
    customInput.style.display = 'none';
    customInput.required = false;
    selectedValueInput.value = selectedOption;
  }
  
  
}



</script>

</body>
<footer>
</footer>
</html>
