<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}

if (!isset($_GET['selected_ids'])) {
  header("Location: user_database.php");
  exit();
}

$selected_ids = $_GET['selected_ids'];
$json_ids = json_encode($selected_ids);

require 'special/sms_config.php';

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
    <title><?php echo $translations['sms_to_employee']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/realestates_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>

<body>
<div class="header">
    <h1><?php echo $translations['sms_to_employee']; ?></h1>
</div>

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="sms_to_employee_search.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="sms_search.php"><?php echo $translations['all_sms']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['send']; ?></a></li>
</ul>


<form class="realestates" id="sms_form" action="sms_to_employee_process.php" method="POST">
    <table class="realestates_table">
        <tbody>
            <tr>
                <td><textarea name="sms" placeholder="<?php echo $translations['write_sms_here']; ?>" id="sms" autocomplete="off" style="unicode-bidi: embed; direction: rtl;" oninput="countCharacters(); calculateTotalPrice();"></textarea></td>
            </tr>
            <tr>
                <td><span style="unicode-bidi: embed; direction: rtl; color: darkred"><?php echo $translations['sms_price_note']; ?></span></td>
            </tr>
            <tr>
                <td><span id="charCount" style="unicode-bidi: embed; direction: rtl;">0</span></td>
                
            </tr>
            <tr>
                <?php foreach ($selected_ids as $id): ?>
                <input type="hidden" name="selected_ids[]" value="<?php echo $id; ?>">
                <?php endforeach; ?>
            </tr>
            <tr>
                <td><span id="balanceDisplay" style="unicode-bidi: embed; direction: rtl; color: darkblue;"></span></td>
            </tr>
            <tr>
                <td style = "color: darkgreen;" ><span id="total_price"></span></td>
            </tr>
        </tbody>
    </table>
</form>






<script>

var SMS_PRICE = <?php echo json_encode(SMS_PRICE); ?>;

function checkInput() {
    var sms = document.getElementById('sms').value;
    var selected_ids = JSON.parse('<?php echo $json_ids; ?>');
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    var total_price = selected_ids.length * SMS_PRICE * smsCount;
    var balanceDisplay = document.getElementById('balanceDisplay');
    var balanceText = balanceDisplay.textContent;

    // Extract the balance value from the balance text
    var balance = parseFloat(balanceText.replace(/[^\d.]/g, ''));
    
    if (sms === '') {
        alert('<?php echo $translations['write_sms']; ?>');
    } else if (total_price > balance - 5) {
        alert('<?php echo $translations['not_enough_balance']; ?>');
    } else {
        document.getElementById('sms_form').submit();
    }
}


function countCharacters() {
    var sms = document.getElementById('sms').value;
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    document.getElementById('charCount').textContent = charCount + ' <?php echo $translations['character']; ?> (' + smsCount + ' <?php echo $translations['sms']; ?>)';
}


function calculateTotalPrice() {
    var selected_ids = JSON.parse('<?php echo $json_ids; ?>'); // Parse the JSON string
    var sms = document.getElementById('sms').value;
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    var totalPrice = selected_ids.length * SMS_PRICE * smsCount;
    document.getElementById('total_price').textContent = '<?php echo $translations['sms_price']; ?>: ' + totalPrice.toFixed(2) + ' <?php echo $translations['usd']; ?>';
}

calculateTotalPrice();


function updateBalance() {
    var balanceDisplay = document.getElementById('balanceDisplay');
    
    // Make an AJAX request to get_balance.php
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_sms_balance.php', true);
    
    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            
            balanceDisplay.textContent = ' <?php echo $translations['balance']; ?>: ' + xhr.responseText + ' <?php echo $translations['usd']; ?> ' ;
        }
    };
    
    xhr.send();
}

// Update the balance every 2 seconds
setInterval(updateBalance, 1000);

// Initial update of the balance
updateBalance();
</script>

</body>
<footer>
</footer>
</html>

    