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


// Retrieve the username from the URL parameter
if (!isset($_GET['realestate_name']) && !isset($_GET['location']) && !isset($_GET['exact_location']) && !isset($_GET['company'])) {
  header("Location: user_database.php");
  exit();
}
$realestate_name = $_GET['realestate_name'];
$location = $_GET['location'];
$exact_location = $_GET['exact_location'];
$company = $_GET['company'];

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $translations['realestate_add_new_employee']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/realestate_add_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>
<body>
    

<ul class="navbar">
    <li></li>
    <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
    <li></li>
</ul> 

    
<form id="realestate_add_form" action="realestates_new_employee.php" method="POST">
    <table class="realestate_add_table">
        <tbody>
            <tr>
                <td class = 'exact_location' style="unicode-bidi: embed; direction: rtl;"><span><?php echo $translations['exact_location']; ?>: <?php echo $exact_location; ?></span></td>
                <td class = 'location' style="unicode-bidi: embed; direction: rtl;"><span><?php echo $translations['location']; ?>: <?php echo $location; ?></span></td>
                <td class = 'realestate_name' style="unicode-bidi: embed; direction: rtl;"><span><?php echo $translations['realestate_name']; ?>: <?php echo $realestate_name; ?></span></td>
            </tr>
            <tr>
                <td><span class = 'span_input_title'><?php echo $translations['phone_number_2']; ?></span><br><input type="text" id="phone_number_2" name="phone_number_2" placeholder="<?php echo $translations['phone_number_2']; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                <td><span class = 'span_input_title'><?php echo $translations['phone_number_1']; ?></span><br><input type="text" id="phone_number_1" name="phone_number_1" placeholder="<?php echo $translations['phone_number_1']; ?>" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number_2').focus()"></td>
                <td><span class = 'span_input_title'><?php echo $translations['realestate_employee_name']; ?></span><br><input type="text" id="name" name="name" placeholder="<?php echo $translations['realestate_employee_name']; ?>" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number_1').focus()"></td>
            </tr>
            <tr>
                <input type="hidden" name="company" value="<?php echo $company; ?>">
                <input type="hidden" name="location" value="<?php echo $location; ?>">
                <input type="hidden" name="exact_location" value="<?php echo $exact_location; ?>">
                <input type="hidden" name="realestate_name" value="<?php echo $realestate_name; ?>">
            </tr>
        </tbody>
    </table>
</form>


<script>
    function checkInput() {
    var name = document.getElementById('name').value;
    var phone_number_1 = document.getElementById('phone_number_1').value;
    


    var emptyInputs = [];

    
    if (name === '') {
        emptyInputs.push('(<?php echo $translations['realestate_employee_name']; ?>)');
    }

    if (phone_number_1 === '') {
        emptyInputs.push('(<?php echo $translations['phone_number_1']; ?>)');
    }

    if (emptyInputs.length === 0) {
        document.getElementById('realestate_add_form').submit();
    } else {
        var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
        alert(alertMessage);
    }
}
    
    
</script>
</body>

