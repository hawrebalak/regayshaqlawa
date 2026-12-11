<?php
session_start();
date_default_timezone_set('Asia/Baghdad');

use GuzzleHttp\Client;

use GuzzleHttp\RequestOptions;

require 'special/sms_config.php';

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

$username = $_SESSION['username'];
$query = "SELECT contractor_phone_number, code FROM credentials WHERE username = 'admin'";
$result = mysqli_query($conn, $query);


?>

<!DOCTYPE html>
<html dir='rtl'>

<head>
  <title><?php echo $translations['change_password']; ?></title>
  <?php require_once('css/css_version.php'); ?>
  <link rel="stylesheet" href="/css/change_password_style.css?v=<?php echo $css_version; ?>">
  <meta charset="UTF-8">
</head>

<body>
  <div class="header">
    <h1><?php echo $translations['change_password']; ?></h1>
  </div>

  <ul class="navbar">
    <li><a href="admin_database.php"><?php echo $translations['back']; ?></a></li>
  </ul>

<?php

$row = mysqli_fetch_assoc($result);
    
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_POST['phone_number'] === $row['contractor_phone_number']) {
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    if (!$conn) {
        die('Connection failed: ' . mysqli_connect_error());
    }
    
    $query = "SELECT contractor_phone_number, code FROM credentials WHERE username = 'admin'";
    $result = mysqli_query($conn, $query);
    
    while ($row = mysqli_fetch_assoc($result)) {
        $admin_phone_number = $row['contractor_phone_number'];
        $code = $row['code'];
    }
    
    $client = new Client([
        'base_uri' => "https://1v2yj9.api.infobip.com/",
        'headers' => [
            'Authorization' => "App " . API_KEY,
            'Content-Type' => 'application/json',
            'Accept' => 'application/json',
            ]
            ]);
            
            $formatted_phone_number = '964' . substr($admin_phone_number, 1);
            $response = $client->request('POST','sms/2/text/advanced',
             [RequestOptions::JSON => ['messages' => [
                 [
                     'from' => SENDER_ID,
                     'destinations' => [
                         ['to' => "$formatted_phone_number"]
                      ],
                         'text' => $translations['confirmation_code_sms'] . ' ' . $code,
                ]
                ]
                ],
                ]
                );

    $conn->close();
    
    echo '
    <form class="change_password" id="change_password_form" action="" method="POST">
        <table class="change_password_table">
            <tbody>
                <tr>
                    <td class="span_input_title"> '. $translations["code"] .' </td>
                    <td class="span_input_title"> '. $translations["new_password"] .'</td>
                    <td class="span_input_title"> '. $translations["confirm_new_password"] .'</td>
                </tr>
                <tr>
                    <td><input type="text" oninput="this.value = this.value.replace(/[^0-9.]/g, \'\')" name="code" required autocomplete="off"></td>
                    <td><input type="text" name="new_password" required autocomplete="off"></td>
                    <td><input type="text" name="confirm_new_password" required autocomplete="off"></td>
                </tr>
                <tr>
                    <td colspan="3"><input type="submit" value="'. $translations["save_password"] .'"></td>
                </tr>
            </tbody>
        </table>
    </form>

    <script>
        document.addEventListener("paste", function (e) {
            e.preventDefault();
            alert("Copy-paste is not allowed!");
        });
    </script>
    ';
} elseif (isset($_POST['code']) && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
    $newPassword = $_POST['new_password'];
    $confirmNewPassword = $_POST['confirm_new_password'];
    $code1 = $_POST['code'];
    $code2 = $row['code'];
    
    function generateRandomCode() {
        return str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
    }
             
    $randomCode = generateRandomCode();

      // Check if new password and confirm password match
      if (($newPassword == $confirmNewPassword) && ($code1 == $code2)) {
        // Hash the new password with Argon2id
        $hashedNewPassword = password_hash($newPassword, PASSWORD_ARGON2ID);

        // Update the password in the database
        $updateQuery = "UPDATE credentials SET password = '$hashedNewPassword', code = $randomCode WHERE username = 'admin'";
        $updateResult = mysqli_query($conn, $updateQuery);

        if ($updateResult) {
          echo "<p class='success_message' style='unicode-bidi: embed; direction: rtl; color: darkgreen;'>".$translations['password_changed_successfully']."</p>";
        } else {
          echo "Error updating password: " . mysqli_error($conn);
        }
      } else {

        $randomCode = generateRandomCode();

        $updateCodeQuery = "UPDATE credentials SET code = '$randomCode' WHERE username = 'admin'";

        $result = mysqli_query($conn, $updateCodeQuery);
        
        
        echo "<p class='error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['new_passwords_are_not_same']."</p>";
      }

} else {
    echo '
    <form class="change_password" id="change_password_form" action="" method="POST">
        <table class="change_password_table">
            <tbody>
                <tr>
                    <td class="span_input_title" style = "direction: rtl;">' . $translations["confirm_phone_number"] . ' ' . substr($row["contractor_phone_number"], -2) . ' ***** ' . substr($row["contractor_phone_number"], 0, 4) . '</td>
                </tr>
                <tr>
                    <td><input type="text" name="phone_number" oninput="this.value = this.value.replace(/[^0-9.]/g, \'\')" required autocomplete="off" ></td>
                </tr>
                <tr>
                    <td colspan="3"><input type="submit" value="'. $translations["save_password"].'"></td>
                </tr>
            </tbody>
        </table>
    </form>
    ';
}
?>

</body>

<footer>
</footer>

</html>

<?php 

if (mysqli_num_rows($result) == 1) {
  $row = mysqli_fetch_assoc($result);
  $oldPasswordDB = $row['password'];

  if (isset($_POST['old_password']) && isset($_POST['new_password']) && isset($_POST['confirm_new_password'])) {
    $oldPassword = $_POST['old_password'];
    $newPassword = $_POST['new_password'];
    $confirmNewPassword = $_POST['confirm_new_password'];

    // Verify if the old password matches
    if (password_verify($oldPassword, $oldPasswordDB)) {
      // Check if new password and confirm password match
      if ($newPassword == $confirmNewPassword) {
        // Hash the new password with Argon2id
        $hashedNewPassword = password_hash($newPassword, PASSWORD_ARGON2ID);

        // Update the password in the database
        $updateQuery = "UPDATE credentials SET password = '$hashedNewPassword' WHERE username = '$username'";
        $updateResult = mysqli_query($conn, $updateQuery);

        if ($updateResult) {
          echo "<p class='success_message' style='unicode-bidi: embed; direction: rtl; color: darkgreen;'>".$translations['password_changed_successfully']."</p>";
        } else {
          echo "Error updating password: " . mysqli_error($conn);
        }
      } else {
        echo "<p class='error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['new_passwords_are_not_same']."</p>";
      }
    } else {
      echo "<p class='error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['old_password_wrong']."</p>";
    }
  }
}

mysqli_close($conn);
?>
