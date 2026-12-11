<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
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
<html>
<head>
    <title><?php echo $translations['sms_to_admin']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/realestates_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>

<body>
<div class="header">
    <h1><?php echo $translations['sms_to_admin']; ?></h1>
</div>

<ul class="navbar">
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="sms_search.php"><?php echo $translations['all_sms']; ?></a></li>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['send']; ?></a></li>
</ul>


<form class="realestates" id="sms_form" action="" method="POST">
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
                <td><span id="balanceDisplay" style="unicode-bidi: embed; direction: rtl; color: darkblue;"></span></td>
            </tr>
            <tr>
                <td style = "color: darkgreen;" ><span id="total_price"></span></td>
            </tr>
        </tbody>
    </table>
</form>



<?php

require 'special/sms_config.php';

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $smsText = $_POST['sms'];
    
    require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$query = "SELECT contractor_phone_number FROM credentials WHERE username = 'admin'";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $admin_phone_number = $row['contractor_phone_number'];
    $username_kurdish = $_SESSION['username_kurdish'];
    $branch = $_SESSION['branch'];
}
    
$client = new Client([
    'base_uri' => "https://qyg22m.api.infobip.com/",
    'headers' => [
        'Authorization' => "App " . API_KEY,
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ]
]);

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


             $formatted_phone_number = '964' . substr($admin_phone_number, 1);
             $response = $client->request('POST','sms/2/text/advanced',
             [RequestOptions::JSON => ['messages' => [
                 [
                     'from' => SENDER_ID,
                     'destinations' => [
                         ['to' => "-"]
                      ],
                         'text' => "[$username_kurdish ({$translations['branch_of']} $branch)] $smsText",
                ]
                ]
                ],
                ]
                );

    $conn->close();


if ($response->getStatusCode() == 200) {
    $branch = $_SESSION['branch'];
    $date = date("Y-m-d");
    $time = date("H:i:s");
    $username_kurdish = $_SESSION['username_kurdish'];
    $username = $_SESSION['username'];
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
    }
    
    $sql = "INSERT INTO sms (
    branch, date, time, username_kurdish, phone_number, username,
    sms_text)
  VALUES (
    '$branch', '$date', '$time', '$username_kurdish', 'admin', '$username', '$smsText')";
    
    $conn->query($sql);
    
    $successMessage .= "<p class='success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['send_successfully']."</p>";
    
                    $successMessage .= "<p class='success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['send_successfully']."</p>";
                    header('Location: user_database.php');
                    exit();
}

echo    "<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
            <div class='success_message' style='unicode-bidi: embed; direction: rtl;'>$successMessage</div>
        </body>
        </html>";
    
    }
?>


<script>


function checkInput() {
    var sms = document.getElementById('sms').value;
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    var total_price = SMS_PRICE * smsCount;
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

var SMS_PRICE = <?php echo json_encode(SMS_PRICE); ?>;

function countCharacters() {
    var sms = document.getElementById('sms').value;
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    document.getElementById('charCount').textContent = charCount + ' <?php echo $translations['character']; ?> (' + smsCount + ' <?php echo $translations['sms']; ?>)';
}

function calculateTotalPrice() {
    var sms = document.getElementById('sms').value;
    var charCount = sms.length;
    var smsCount = Math.ceil(charCount / 70);
    var totalPrice = SMS_PRICE * smsCount;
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
