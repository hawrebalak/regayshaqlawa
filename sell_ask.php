<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['ask_publish_add'] !== 1) {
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
?>

<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <title><?php echo $translations['sell_ask']; ?></title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/ask_publish_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1><?php echo $translations['sell_ask']; ?></h1>
</div>
    

<ul class="navbar">
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
</ul> 

    

<form class="sell_ask" id="sell_ask_form" action="sell_ask_save.php" method="POST">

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
                <td><input type="text" name="buyer_name" placeholder="<?php echo $translations['buyer_name_one']; ?>" id="buyer_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="exact_location" placeholder="<?php echo $translations['exact_location']; ?>" id="exact_location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('area').focus()" style="unicode-bidi: embed; direction: rtl;"></td>

            </tr>
            <tr>
                <td><input type="text" name="custom_text" id="custom_text" style="display: none;" placeholder="<?php echo $translations['type_other']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_name').focus()"></td>
                <td><input type="text" name="buyer_phone_number" placeholder="<?php echo $translations['buyer_phone_number']; ?>" id="buyer_phone_number" autocomplete="off" oninput="validateInput()" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="area" placeholder="<?php echo $translations['area']; ?>" id="area" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('price').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                
                <td><input type="text" name="apartment_type" id="apartment_type" style="display: none;" placeholder="<?php echo $translations['write_apartment_type']; ?>" autocomplete="off" oninput="validateInput()" style="unicode-bidi: embed; direction: rtl;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('buyer_name').focus()"></td>
                <td><input type="text" name="location" placeholder="<?php echo $translations['location']; ?>" id="location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('exact_location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="price" placeholder="<?php echo $translations['sell_price']; ?> ($)" id="price" oninput="validateInput()" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('condition').focus()"></td>
            </tr>
            <tr>
                <td colspan="3" class="note"><textarea name="note" id="note" placeholder="<?php echo $translations['note']; ?>" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>

<script>


function validateInput() {
    var priceInput = document.getElementById("price");
    var phonenumberInput = document.getElementById("buyer_phone_number");
    var apartmenttypeInput = document.getElementById("apartment_type");
    priceInput.addEventListener("input", function() {
        var inputValue = priceInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        priceInput.value = inputValue === "" ? "" : inputValue;
    });
    
    phonenumberInput.addEventListener("input", function() {
        var inputValue = phonenumberInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        phonenumberInput.value = inputValue === "" ? "" : inputValue;
    });
    
    apartmenttypeInput.addEventListener("input", function() {
        var inputValue = apartmenttypeInput.value;
        inputValue = inputValue.replace(/[^0-9+]/g, "");
        apartmenttypeInput.value = inputValue === "" ? "" : inputValue;
    });
}

</script>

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
  var area = document.getElementById('area').value;
  var price = document.getElementById('price').value;
  var type = document.getElementById('type').value;
  var buyer_name = document.getElementById('buyer_name').value;
  var buyer_phone_number = document.getElementById('buyer_phone_number').value;

  var emptyInputs = [];
  
  if (type === '') {
    emptyInputs.push('(<?php echo $translations['type']; ?>)');
  }
  
  if (buyer_name === '') {
    emptyInputs.push('(<?php echo $translations['requestor_name']; ?>)');
  }
  
  if (buyer_phone_number === '') {
    emptyInputs.push('(<?php echo $translations['requestor_phone_number']; ?>)');
  }
  
  if (location === '') {
    emptyInputs.push('(<?php echo $translations['location']; ?>)');
  }
  
  if (emptyInputs.length === 0) {
    document.getElementById('sell_ask_form').submit();
  } else {
    var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
    alert(alertMessage);
  }
}

</script>


</body>
<footer>
    
</footer>
</html>

