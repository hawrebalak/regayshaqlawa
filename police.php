<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['police_add'] !== 1) {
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
    $company_name = $row['company_name'];
    $company_address = $row['company_address'];
    $company_registeration_date = $row['company_registeration_date'];
    $company_registeration_number = $row['company_registeration_number'];
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <title>کلێشەی ئاسایش</title>
    <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/police_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>


<body>
<div class="header">
    <h1>کلێشەی ئاسایش</h1>
</div>
    
<ul class="navbar">
    <li><a href="logout.php">دەرچوون</a></li>
    <li><a href="user_database.php">گەڕانەوە</a></li>
    <li><a href="#" onclick="document.getElementById('police_form').submit();">چاپ کردن</a></li>
</ul> 

<form class="police_form" id="police_form" action="police_save.php" method="POST">

<table class="police_table">
        <tbody>
            <tr>
                <td><input type="text" name="landlord_name" id="landlord_name" placeholder="ناوی خاوەن موڵک" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_nationality').focus()"></td>
                <td><input type="text" name="old_tenant_name" placeholder="ناوی کرێچی پێشوو" id="old_tenant_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('old_tenant_nationality').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="tenant_name" placeholder="ناوی کرێچی" id="tenant_name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_nationality').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="police_station" placeholder="ناوی بنکە" id="police_station" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="landlord_nationality" placeholder="نەتەوەی خاوەن موڵک" id="landlord_nationality" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="old_tenant_nationality" id="old_tenant_nationality" placeholder="نەتەوەی کرێچی پێشوو" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('old_tenant_new_location').focus()"></td>
                <td><input type="text" name="tenant_nationality" placeholder="نەتەوەی کرێچی" id="tenant_nationality" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_location').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="location" placeholder="پڕۆژە_گەڕەک" id="location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('type').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td><input type="text" name="landlord_location" placeholder="شوێنی دانیشتنی خاوەن موڵک" id="landlord_location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="old_tenant_new_location" placeholder="شوێنی ڕۆیشتنی کرێچی پێشوو" id="old_tenant_new_location" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('old_tenant_phone_number').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="tenant_location" id="tenant_location" placeholder="شوێنی دانیشتنی کرێچی" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_phone_number').focus()"></td>
                <td><input type="text" name="type" placeholder="جۆری موڵک" id="type" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('realestate_number').focus()"></td>
            </tr>
            <tr>
                <td><input type="text" name="landlord_phone_number" id="landlord_phone_number" placeholder="ژ.مۆبایلی خاوەن موڵک" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('note').focus()"></td>
                <td><input type="text" name="old_tenant_phone_number" placeholder="ژ.مۆبایلی کرێچی پێشوو" id="old_tenant_phone_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('landlord_name').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="tenant_phone_number" placeholder="ژمارەی مۆبایلی کرێچی" id="tenant_phone_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('old_tenant_name').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
                <td><input type="text" name="realestate_number" placeholder="ژمارەی موڵک" id="realestate_number" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('tenant_name').focus()" style="unicode-bidi: embed; direction: rtl;"></td>
            </tr>
            <tr>
                <td colspan="4" class="note"><textarea name="note" id="note" placeholder="تێبینی" autocomplete="off" style="unicode-bidi: embed; direction: rtl;"></textarea></td>
            </tr>
        </tbody>
    </table>
</form>
    
<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td style = "height: 300px;"></td>
    </tr>
    <tr  class="dashed">
        <td></td>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl;">بەروار: <span id="c_date_value"><?php $currentDate = date('Y-m-d'); echo $currentDate; ?></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="c_police_station" style="unicode-bidi: embed; direction: rtl; text-align: center;">بۆ بنکەی ئاسایشی: <span id="c_police_station_value"></span></td>
    </tr>
    <tr  class="dashed">
        <td colspan = '2' class="c_police_station" style="unicode-bidi: embed; direction: rtl; text-align: center;">بابەت: ڕێپێدان</td>
    </tr>
    <tr>
        <td colspan = '2' class="c_location" style="unicode-bidi: embed; direction: rtl;">ناوی پڕۆژە_گەڕەک: <span id="c_location_value"></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="c_type" style="unicode-bidi: embed; direction: rtl;">جۆری موڵک: <span id="c_type_value"></span></td>
    </tr>
    <tr class="dashed">
        <td colspan = '2' class="c_realestate_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی موڵک: <span id="c_realestate_number_value"></span></td>
    </tr>
    <tr>
        <td class="c_tenant_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span id="c_tenant_nationality_value"></span></td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl;">ناوی کرێچی: <span id="c_tenant_name_value"></span></td>
    </tr>
    <tr class="dashed">
        <td class="c_tenant_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span id="c_tenant_phone_number_value"></span></td>
        <td class="c_tenant_location" style="unicode-bidi: embed; direction: rtl;">شوێنی دانیشتنی: <span id="c_tenant_location_value"></span></td>
    </tr>
    <tr>
        <td class="c_old_tenant_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span id="c_old_tenant_nationality_value"></span></td>
        <td class="c_old_tenant_name" style="unicode-bidi: embed; direction: rtl;">ناوی کرێچی پێشوو: <span id="c_old_tenant_name_value"></span></td>
    </tr>
    <tr class="dashed">
        <td class="c_old_tenant_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span id="c_old_tenant_phone_number_value"></span></td>
        <td class="c_old_tenant_new_location" style="unicode-bidi: embed; direction: rtl;">شوێنی ڕۆیشتنی: <span id="c_old_tenant_new_location_value"></span></td>
    </tr>
    <tr>
        <td class="c_landlord_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span id="c_landlord_nationality_value"></span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl;">ناوی خاوەن موڵک: <span id="c_landlord_name_value"></span></td>
    </tr>
    <tr class="dashed">
        <td class="c_landlord_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span id="c_landlord_phone_number_value"></span></td>
        <td class="c_landlord_location" style="unicode-bidi: embed; direction: rtl;">شوێنی دانیشتنی: <span id="c_landlord_location_value"></span></td>
    </tr>
    <tr>
        <td colspan = '2' class="c_note" style="unicode-bidi: embed; direction: rtl;">تێبینی: <span id="c_note_value"></span></td>
    </tr>
    <tr>
        <td style = "height: 200px;"></td>
    </tr>
  </tbody>
</table>
</div> 

<script>

function validateInput() {
    var tenant_phone_numberInput = document.getElementById("tenant_phone_number");
    var old_tenant_phone_numberInput = document.getElementById("old_tenant_phone_number");
    var landlord_phone_numberInput = document.getElementById("landlord_phone_number");

    tenant_phone_numberInput.addEventListener("input", function() {
        var inputValue = tenant_phone_numberInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        tenant_phone_numberInput.value = inputValue === "" ? "" : inputValue;
    });

    old_tenant_phone_numberInput.addEventListener("input", function() {
        var inputValue = old_tenant_phone_numberInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        old_tenant_phone_numberInput.value = inputValue === "" ? "" : inputValue;
    });


    landlord_phone_numberInput.addEventListener("input", function() {
        var inputValue = landlord_phone_numberInput.value;
        inputValue = inputValue.replace(/[^0-9]/g, "");
        landlord_phone_numberInput.value = inputValue === "" ? "" : inputValue;
    });
}




</script>

<script>
const police_stationInputField = document.getElementById('police_station');
const police_stationSpanElement = document.getElementById('c_police_station_value');

const locationInputField = document.getElementById('location');
const locationSpanElement = document.getElementById('c_location_value');

const typeInputField = document.getElementById('type');
const typeSpanElement = document.getElementById('c_type_value');

const realestate_numberInputField = document.getElementById('realestate_number');
const realestate_numberSpanElement = document.getElementById('c_realestate_number_value');

const tenant_nameInputField = document.getElementById('tenant_name');
const tenant_nameSpanElement = document.getElementById('c_tenant_name_value');

const tenant_nationalityInputField = document.getElementById('tenant_nationality');
const tenant_nationalitySpanElement = document.getElementById('c_tenant_nationality_value');

const tenant_locationInputField = document.getElementById('tenant_location');
const tenant_locationSpanElement = document.getElementById('c_tenant_location_value');

const tenant_phone_numberInputField = document.getElementById('tenant_phone_number');
const tenant_phone_numberSpanElement = document.getElementById('c_tenant_phone_number_value');

const old_tenant_nameInputField = document.getElementById('old_tenant_name');
const old_tenant_nameSpanElement = document.getElementById('c_old_tenant_name_value');

const old_tenant_nationalityInputField = document.getElementById('old_tenant_nationality');
const old_tenant_nationalitySpanElement = document.getElementById('c_old_tenant_nationality_value');

const old_tenant_new_locationInputField = document.getElementById('old_tenant_new_location');
const old_tenant_new_locationSpanElement = document.getElementById('c_old_tenant_new_location_value');

const old_tenant_phone_numberInputField = document.getElementById('old_tenant_phone_number');
const old_tenant_phone_numberSpanElement = document.getElementById('c_old_tenant_phone_number_value');

const landlord_nameInputField = document.getElementById('landlord_name');
const landlord_nameSpanElement = document.getElementById('c_landlord_name_value');

const landlord_nationalityInputField = document.getElementById('landlord_nationality');
const landlord_nationalitySpanElement = document.getElementById('c_landlord_nationality_value');

const landlord_locationInputField = document.getElementById('landlord_location');
const landlord_locationSpanElement = document.getElementById('c_landlord_location_value');

const landlord_phone_numberInputField = document.getElementById('landlord_phone_number');
const landlord_phone_numberSpanElement = document.getElementById('c_landlord_phone_number_value');

const noteInputField = document.getElementById('note');
const noteSpanElement = document.getElementById('c_note_value');

police_stationInputField.addEventListener('input', function() {
  police_stationSpanElement.textContent = police_stationInputField.value;
});

locationInputField.addEventListener('input', function() {
  locationSpanElement.textContent = locationInputField.value;
});

typeInputField.addEventListener('input', function() {
  typeSpanElement.textContent = typeInputField.value;
});

realestate_numberInputField.addEventListener('input', function() {
  realestate_numberSpanElement.textContent = realestate_numberInputField.value;
});

tenant_nameInputField.addEventListener('input', function() {
  tenant_nameSpanElement.textContent = tenant_nameInputField.value;
});

tenant_nationalityInputField.addEventListener('input', function() {
  tenant_nationalitySpanElement.textContent = tenant_nationalityInputField.value;
});

tenant_locationInputField.addEventListener('input', function() {
  tenant_locationSpanElement.textContent = tenant_locationInputField.value;
});

tenant_phone_numberInputField.addEventListener('input', function() {
  tenant_phone_numberSpanElement.textContent = tenant_phone_numberInputField.value;
});

old_tenant_nameInputField.addEventListener('input', function() {
  old_tenant_nameSpanElement.textContent = old_tenant_nameInputField.value;
});

old_tenant_nationalityInputField.addEventListener('input', function() {
  old_tenant_nationalitySpanElement.textContent = old_tenant_nationalityInputField.value;
});

old_tenant_new_locationInputField.addEventListener('input', function() {
  old_tenant_new_locationSpanElement.textContent = old_tenant_new_locationInputField.value;
});

old_tenant_phone_numberInputField.addEventListener('input', function() {
  old_tenant_phone_numberSpanElement.textContent = old_tenant_phone_numberInputField.value;
});

landlord_nameInputField.addEventListener('input', function() {
  landlord_nameSpanElement.textContent = landlord_nameInputField.value;
});

landlord_nationalityInputField.addEventListener('input', function() {
  landlord_nationalitySpanElement.textContent = landlord_nationalityInputField.value;
});

landlord_locationInputField.addEventListener('input', function() {
  landlord_locationSpanElement.textContent = landlord_locationInputField.value;
});

landlord_phone_numberInputField.addEventListener('input', function() {
  landlord_phone_numberSpanElement.textContent = landlord_phone_numberInputField.value;
});

noteInputField.addEventListener('input', function() {
  noteSpanElement.textContent = noteInputField.value;
});

</script>

</body>
<footer>
    
</footer>
</html>

