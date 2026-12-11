<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['ask_publish_add'] !== 1) {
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

$locations_query = "SELECT DISTINCT location FROM ask_publish WHERE (deleted = 0)";
$locations_result = mysqli_query($conn, $locations_query);
$locations = array();
while ($row = mysqli_fetch_assoc($locations_result)) {
    $locations[] = $row['location'];
}


mysqli_close($conn);
?>

<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <title><?php echo $translations['rent_publish']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/ask_publish_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['rent_publish']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
</ul> 

    

<form class="rent_publish" id="rent_publish_form" action="rent_publish_save.php" method="POST" enctype="multipart/form-data">

<table class="ask_publish_table">
        <tbody>
            <tr>
                <td class="type"><select name="type" id="type" onchange="handleChange(this)">
                    <option value="" disabled selected hidden><?php echo $translations['type']; ?></option>
                   <option value="<?php echo $translations['house']; ?>"><?php echo $translations['house']; ?></option>
                    <option value="<?php echo $translations['apartment']; ?>"><?php echo $translations['apartment']; ?></option>
                    <option value="<?php echo $translations['land']; ?>"><?php echo $translations['land']; ?></option>
                    <option value="<?php echo $translations['shop']; ?>"><?php echo $translations['shop']; ?></option>
                    <option value="<?php echo $translations['building']; ?>"><?php echo $translations['building']; ?></option>
                    <option value="<?php echo $translations['farm']; ?>"><?php echo $translations['farm']; ?></option>
                    <option value="<?php echo $translations['other']; ?>"><?php echo $translations['other']; ?></option>
                    </select>
                </td>
                <td><input type="text" name="landlord_name" placeholder="<?php echo $translations['landlord_name_one']; ?>" id="landlord_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="realestate_number" placeholder="<?php echo $translations['realestate_number']; ?>" id=realestate_number autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('area').focus()" style="unicode-bidi: embed; direction: rtl;"></td>

            </tr>
            <tr>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['type_other']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_name').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="landlord_phone_number" placeholder="<?php echo $translations['landlord_phone_number']; ?>" id="landlord_phone_number" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="area" placeholder="<?php echo $translations['area']; ?>" id="area" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('price').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="apartment_type" id="apartment_type" style="display: none;" placeholder="<?php echo $translations['write_apartment_type']; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9+]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_name').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td class="location">
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="<?php echo $translations['location']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('exact_location').focus()">
                    <datalist id="locations_list">
                        <?php
                        foreach ($locations as $location): ?>
                        <option value="<?php echo $location; ?>"><?php echo $location; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td><input type="text" name="price" placeholder="<?php echo $translations['sell_price']; ?> ($)" id="price" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('condition').focus()"></td>
            </tr>
            <tr>
                <td>
                    <label for="photo" class="custom-upload-btn"><span class = 'button-text'><?php echo $translations['upload_photo']; ?></span><img src="/image/camera.png" class = 'button-icon'></label>
                    <input type="file" name="photo" id="photo" accept="image/*" onchange="displayFileInfo(this); validateFile(this);">
                    <div id="file-info" style = "direction: rtl;"></div>
                    <div id="file-error"></div>
                </td>
                <td><input type="text" name="exact_location" placeholder="<?php echo $translations['exact_location']; ?>" id="exact_location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="condition" placeholder="<?php echo $translations['condition']; ?>" id="condition" oninput="validateInput()" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('note').focus()"></td>
            </tr>
            <tr>
                <td colspan="3" class="note"><textarea name="note" id="note" placeholder="<?php echo $translations['note']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>


<script>
function handleChange(select) {
  var selectedOption = select.options[select.selectedIndex].value;
  var customInput = document.getElementById('custom_text');
  var apartmenttype = document.getElementById('apartment_type');
  var selectedValueInput = document.getElementById('selected_value');

  if (selectedOption === '<?php echo $translations['other']; ?>') {
    customInput.style.display = 'inline-block';
    customInput.required = true;
    apartmenttype.style.display = 'none';
    apartmenttype.required = false;
  } else if (selectedOption === '<?php echo $translations['apartment']; ?>') {
    apartmenttype.style.display = 'inline-block';
    apartmenttype.required = true;
    customInput.style.display = 'none';
    customInput.required = false;
  } else {
    customInput.style.display = 'none';
    customInput.required = false;
    apartmenttype.style.display = 'none';
    apartmenttype.required = false;
  }
}


function checkInput() {
  var location = document.getElementById('location').value;
  var realestate_number = document.getElementById('realestate_number').value;
  var area = document.getElementById('area').value;
  var price = document.getElementById('price').value;
  var type = document.getElementById('type').value;
  var landlord_name = document.getElementById('landlord_name').value;
  var landlord_phone_number = document.getElementById('landlord_phone_number').value;

  var emptyInputs = [];
  
  if (location === '') {
    emptyInputs.push('(<?php echo $translations['location']; ?>)');
  }

  if (realestate_number === '') {
    emptyInputs.push('(<?php echo $translations['realestate_number']; ?>)');
  }
  
  if (area === '') {
    emptyInputs.push('(<?php echo $translations['area']; ?>)');
  }

  if (price === '') {
    emptyInputs.push('(<?php echo $translations['sell_price']; ?>)');
  }
  
  if (landlord_name === '') {
    emptyInputs.push('(<?php echo $translations['landlord_name_one']; ?>)');
  }
  
  if (landlord_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['landlord_phone_number']; ?>)');
  }

  if (emptyInputs.length === 0) {
    document.getElementById('rent_publish_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}


function validateFile(input) {
    var file = input.files[0];
    var maxSize = 5 * 1024 * 1024; // 5MB

    if (file && file.size > maxSize) {
        alert('<?php echo $translations['photo_size_limit']; ?>');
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

        fileInfo.innerHTML = '<?php echo $translations['photo_selected']; ?> ' + fileInput.files[0].name + ' (' + fileSizeInMB.toFixed(2) + ' MB)';
        fileError.innerHTML = ''; // Clear any previous error message
    } else {
        fileInfo.innerHTML = '';
        fileError.innerHTML = '<?php echo $translations['please_select_a_photo']; ?>';
    }
}
</script>


</body>
<footer>
    
</footer>
</html>

