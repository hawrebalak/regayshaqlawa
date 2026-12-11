<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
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

$querySum = "SELECT SUM(net_bonus) AS total_bonus FROM credentials WHERE shareholder = 1";
$resultSum = mysqli_query($conn, $querySum);
$rowSum = mysqli_fetch_assoc($resultSum);
$totalBonus = $rowSum['total_bonus'];
mysqli_free_result($resultSum);

$query = "SELECT * FROM credentials WHERE username = '$username'";
$result = $conn->query($query);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $usernamekurdish = $row['username_kurdish'];
  $location = $row['location'];
  $contractor_phone_number = $row['contractor_phone_number'];
  $house_number = $row['house_number'];
  $net_bonus = $row['net_bonus'];
  
} else {
  // User not found, handle the error
  header("Location: admin_database.php");
  exit();
}



$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['shareholder_info_edit']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>
<body>

<div class="header">
    <h1><?php echo $translations['shareholder_info_edit']; ?></h1>
    
</div>
    

<ul class="navbar">
    <li><a onclick="return confirm('<?= $translations['are_you_sure_to_leave_unsaved'] ?>')" class="back_button" id="back_button" href="admin_edit_shareholder.php"><?= $translations['back'] ?></a></li>
    <li><a href="#" onclick="document.getElementById('edit_user_form').submit();"><?= $translations['shareholder_info_edit'] ?></a></li>
</ul>

    
<form id="edit_user_form" action="update_user.php" method="POST">
    <table class="edit_user_table">
        <tbody>
            <tr>
                <td colspan="4" style="font-size: 30px; color: blue;"><?php echo $translations['shareholder_name_one']; ?>: <?php echo $usernamekurdish; ?></td>
                <input type="hidden" name="username" value="<?php echo $username; ?>">
            </tr>
            <tr>
                <td><span><?php echo $translations['employee_house_number']; ?></span><br><input type="text" id="house_number" name="house_number" placeholder="<?php echo $translations['employee_house_number']; ?>" autocomplete="off" value="<?php echo $house_number; ?>"></td>
                <td><span><?php echo $translations['shareholder_location']; ?></span><br><input type="text" id="location" name="location" placeholder="<?php echo $translations['shareholder_location']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off" value="<?php echo $location; ?>"></td>
                <td><span><?php echo $translations['phone_number']; ?></span><br><input type="text" id="phone_number" name="phone_number" placeholder="<?php echo $translations['phone_number']; ?> (<?php echo $translations['new']; ?>)" autocomplete="off" oninput="validatePhoneNumber(this)" value="<?php echo $contractor_phone_number; ?>"></td>
                <td><span>% <?php echo $translations['shareholder_net_bonus']; ?></span><br><input type="text" id="net_bonus" name="net_bonus" placeholder="% <?php echo $translations['shareholder_net_bonus']; ?>" autocomplete="off" value="<?php echo $net_bonus; ?>" oninput = "validateBonus(this)"></td>
            </tr>
        </tbody>
    </table>
</form>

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
    if (isNaN(bonus) || bonus < 0 || bonus > 100) {
        input.value = ''; // Clear the input value
        alert('<?php echo $translations['shareholder_bonus_note']; ?>'); // Display error message
    } else {
        // Check if the sum of net_bonus exceeds 100%
        if (bonus + <?php echo $totalBonus; ?> > 100) {
            input.value = ''; // Clear the input value
            alert('<?php echo $translations['shareholder_bonus_exceed_100']; ?>'); // Display error message
        }
    }
}

</script>
