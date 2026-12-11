<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (isset($_SESSION['username'])) {
  header('Location: admin_database.php');
  exit();
}

require_once('css/css_version.php');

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

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $company_website = $row['company_website'];
    $company_phone_number = $row['company_phone_number'];
    $company_job_kurdish = $row['company_job_kurdish'];
    $company_job_arabic = $row['company_job_arabic'];
}

mysqli_close($conn);

$maxAttempts = 5;
$lockoutDuration = 600;

$_SESSION['current_year'] = date('Y');
$_SESSION['current_month'] = date('m');


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username']) && isset($_POST['password'])) {
    
    $_SESSION['login_attempts']++;
    
    if ($_SESSION['login_attempts'] >= $maxAttempts) {
        if (isset($_SESSION['lockout_time']) && time() - $_SESSION['lockout_time'] < $lockoutDuration) {

        $remainingTime = $lockoutDuration - (time() - $_SESSION['lockout_time']);

        echo "<html>
        <head>
        <title>Error</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>

         <div class='nav'>
              <ul class='navbar'>
              <li><a href='index.php'>".$translations['back']."</a></li>
              </ul>
         </div>

         <p class='error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['account_locked']."<br>Remaining Time: $remainingTime seconds</p>";
    }
    
    $_SESSION['lockout_time'] = time();
    exit();
    } else {
        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        
        if (!$conn) {
            die('Connection failed: ' . mysqli_connect_error());
        }
        
        $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $login_password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        
        $query = "SELECT branch, username_kurdish, contractor_phone_number, salary, gross_bonus, net_bonus, self_bonus, contractor_national_id_number, location, house_number, contract_add, contract_edit, police_add, ask_publish_add, rent_system_add, tenant_renew, vault, expenses_add, receipt_add, realestates_add, realestates_delete, projects_add, projects_delete, realestates_sms, rent_system_delete, contract, receipt, employee, profit_loss, rent_system, ask_publish, realestates, password FROM credentials WHERE username = ? AND (deleted = '0' AND suspended = '0')";
        $stmt = mysqli_prepare($conn, $query);
        
        if (!$stmt) {
            die('Error preparing SQL statement: ' . mysqli_error($conn));
        }
        
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $branch, $username_kurdish, $contractor_phone_number, $salary, $gross_bonus, $net_bonus, $self_bonus, $contractor_national_id_number, $location, $house_number, $contract_add, $contract_edit, $police_add, $ask_publish_add, $rent_system_add, $tenant_renew, $vault, $expenses_add, $receipt_add, $realestates_add, $realestates_delete, $projects_add, $projects_delete, $realestates_sms, $rent_system_delete, $contract, $receipt, $employee, $profit_loss, $rent_system, $ask_publish, $realestates, $storedPasswordHash);
        
        
        if (mysqli_stmt_fetch($stmt)) {
            if (password_verify($login_password, $storedPasswordHash)) {
                $_SESSION['login_attempts'] = 0;
                
                $_SESSION['branch'] = $branch;
                $_SESSION['username'] = $username;
                $_SESSION['username_kurdish'] = $username_kurdish;
                $_SESSION['contractor_phone_number'] = $contractor_phone_number;
                $_SESSION['contract_add'] = $contract_add;
                $_SESSION['contract_edit'] = $contract_edit;
                $_SESSION['police_add'] = $police_add;
                $_SESSION['ask_publish_add'] = $ask_publish_add;
                $_SESSION['rent_system_add'] = $rent_system_add;
                $_SESSION['tenant_renew'] = $tenant_renew;
                $_SESSION['vault'] = $vault;
                $_SESSION['expenses_add'] = $expenses_add;
                $_SESSION['receipt_add'] = $receipt_add;
                $_SESSION['realestates_add'] = $realestates_add;
                $_SESSION['realestates_delete'] = $realestates_delete;
                $_SESSION['projects_add'] = $projects_add;
                $_SESSION['projects_delete'] = $projects_delete;
                $_SESSION['realestates_sms'] = $realestates_sms;
                $_SESSION['rent_system_delete'] = $rent_system_delete;
                $_SESSION['contract'] = $contract;
                $_SESSION['receipt'] = $receipt;
                $_SESSION['employee'] = $employee;
                $_SESSION['profit_loss'] = $profit_loss;
                $_SESSION['rent_system'] = $rent_system;
                $_SESSION['ask_publish'] = $ask_publish;
                $_SESSION['realestates'] = $realestates;
                
                mysqli_stmt_close($stmt);
                
                $user_agent = $_SERVER['HTTP_USER_AGENT'];
                $date = date('Y-m-d');
                $time = date('H:i:s');
                $ip_address = $_SERVER['REMOTE_ADDR'];
                
                $insert_query = "INSERT INTO login_history (username, branch, username_kurdish, contractor_phone_number, date, time, ip_address, user_agent) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = mysqli_prepare($conn, $insert_query);

                mysqli_stmt_bind_param($stmt, "ssssssss", $username, $branch, $username_kurdish, $contractor_phone_number, $date, $time, $ip_address, $user_agent);
                mysqli_stmt_execute($stmt);
                
                if ($username === 'admin' || $username === 'accountant') {
                    header('Location: admin_database.php');
                } else {
                    header('Location: user_database.php');
                }
                
                exit();
            
    } elseif ($_POST['username'] == 'admin') {
        
        mysqli_stmt_close($stmt);
        
        function generateRandomCode() {
            return str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        }

        $randomCode = generateRandomCode();

        $updateCodeQuery = "UPDATE credentials SET code = '$randomCode' WHERE username = 'admin'";

        $result = mysqli_query($conn, $updateCodeQuery);
            
            
        echo '
              <!DOCTYPE html>
              <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="icon" href="special/logo.png">
    <link rel="stylesheet" href="css/loginstyle.css?v=' . $css_version . '" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
  </head>
  <body>
    <form class="login" action="" method="POST">
        <table class="login_table">
            <tbody>
                <tr class="header">
                    <td>' . ($language === 'KU' ? $type_kurdish : $type_arabic) . ' ' . ($language === 'KU' ? $company_name : $company_name_arabic) . '</td>
                    <!--<td class="icon-container">
                        <a href="?lang=AR"><img src="/image/iraq.png" class="button-icon" title="عربي"></a>
                        <a href="?lang=KU"><img src="/image/kurdistan.png" class="button-icon" title="کوردی"></a>
                    </td>-->
                </tr>
                <tr>
                    <!--<td rowspan="3"><img class="logo" src="special/logo.png" alt="Logo"></td>-->
                    <td class="inputs">Username<br><input id="username" type="text" name="username" autocomplete="off" required/></td>
                </tr>
                <tr>
                    <td class="inputs">Password<br>
                        <span class="eye-icon" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                        <input id="password" type="password" name="password" autocomplete="off" required/>
                    </td>
                </tr>
                <tr>
                    <td><input id="login-button" type="submit" value="Login"/></td>
                </tr>
                <tr>
                    <td class="table_footer">' . ($language === 'KU' ? $company_job_kurdish : $company_job_arabic) . '</td>
                    <td class = "wrong_credentials_text">'.$translations["username_or_password_wrong"].'</td>
                </tr>
                <tr>
                    <td></td>
                    <td><button type = "button" class="reset-password-button" onclick="window.location.href=\'admin_restore_password.php\'">'.$translations['restore_password'].'</button></td>
                </tr>
            </tbody>
        </table>
    </form>
    
    <footer>
        <p class="footer p"> 2024 &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
    </footer>
    
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
  </body>
</html>';
        
    } else {
         echo '
              <!DOCTYPE html>
              <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="icon" href="special/logo.png">
    
    <link rel="stylesheet" href="css/loginstyle.css?v=' . $css_version . '" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
  </head>
  <body>
    <form class="login" action="" method="POST">
        <table class="login_table">
            <tbody>
                <tr class="header">
                    <td>' . ($language === 'KU' ? $type_kurdish : $type_arabic) . ' ' . ($language === 'KU' ? $company_name : $company_name_arabic) . '</td>
                    <!--<td class="icon-container">
                        <a href="?lang=AR"><img src="/image/iraq.png" class="button-icon" title="عربي"></a>
                        <a href="?lang=KU"><img src="/image/kurdistan.png" class="button-icon" title="کوردی"></a>
                    </td>-->
                </tr>
                <tr>
                    <!--<td rowspan="3"><img class="logo" src="special/logo.png" alt="Logo"></td>-->
                    <td class="inputs">Username<br><input id="username" type="text" name="username" autocomplete="off" required/></td>
                </tr>
                <tr>
                    <td class="inputs">Password<br>
                        <span class="eye-icon" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                        <input id="password" type="password" name="password" autocomplete="off" required/>
                    </td>
                </tr>
                <tr>
                    <td><input id="login-button" type="submit" value="Login"/></td>
                </tr>
                <tr>
                    <td class="table_footer">' . ($language === 'KU' ? $company_job_kurdish : $company_job_arabic) . '</td>
                    <td class = "wrong_credentials_text">'.$translations["username_or_password_wrong"].'</td>
                </tr>
            </tbody>
        </table>
    </form>
    
    <footer>
        <p class="footer p"> 2024 &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
    </footer>
    
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
  </body>
</html>';
    }
    
    } elseif ($_POST['username'] == 'admin') {
        
        mysqli_stmt_close($stmt);
        
        function generateRandomCode() {
            return str_pad(mt_rand(1, 999999), 6, '0', STR_PAD_LEFT);
        }

        $randomCode = generateRandomCode();

        $updateCodeQuery = "UPDATE credentials SET code = '$randomCode' WHERE username = 'admin'";

        $result = mysqli_query($conn, $updateCodeQuery);
            
            
        echo '
              <!DOCTYPE html>
              <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="icon" href="special/logo.png">
    <link rel="stylesheet" href="css/loginstyle.css?v=' . $css_version . '" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
  </head>
  <body>
    <form class="login" action="" method="POST">
        <table class="login_table">
            <tbody>
                <tr class="header">
                    <td>' . ($language === 'KU' ? $type_kurdish : $type_arabic) . ' ' . ($language === 'KU' ? $company_name : $company_name_arabic) . '</td>
                    <!--<td class="icon-container">
                        <a href="?lang=AR"><img src="/image/iraq.png" class="button-icon" title="عربي"></a>
                        <a href="?lang=KU"><img src="/image/kurdistan.png" class="button-icon" title="کوردی"></a>
                    </td>-->
                </tr>
                <tr>
                    <!--<td rowspan="3"><img class="logo" src="special/logo.png" alt="Logo"></td>-->
                    <td class="inputs">Username<br><input id="username" type="text" name="username" autocomplete="off" required/></td>
                </tr>
                <tr>
                    <td class="inputs">Password<br>
                        <span class="eye-icon" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                        <input id="password" type="password" name="password" autocomplete="off" required/>
                    </td>
                </tr>
                <tr>
                    <td><input id="login-button" type="submit" value="Login"/></td>
                </tr>
                <tr>
                    <td class="table_footer">' . ($language === 'KU' ? $company_job_kurdish : $company_job_arabic) . '</td>
                    <td class = "wrong_credentials_text">'.$translations["username_or_password_wrong"].'</td>
                </tr>
                <tr>
                    <td></td>
                    <td><button class="reset-password-button" onclick="window.location.href=\'admin_restore_password.php\'">'.$translations['restore_password'].'</button></td>
                </tr>
            </tbody>
        </table>
    </form>
    
    <footer>
        <p class="footer p"> 2024 &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
    </footer>
    
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
  </body>
</html>';
        
    } else {
         echo '
              <!DOCTYPE html>
              <html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="icon" href="special/logo.png">
    
    <link rel="stylesheet" href="css/loginstyle.css?v=' . $css_version . '" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
  </head>
  <body>
    <form class="login" action="" method="POST">
        <table class="login_table">
            <tbody>
                <tr class="header">
                    <td>' . ($language === 'KU' ? $type_kurdish : $type_arabic) . ' ' . ($language === 'KU' ? $company_name : $company_name_arabic) . '</td>
                    <!--<td class="icon-container">
                        <a href="?lang=AR"><img src="/image/iraq.png" class="button-icon" title="عربي"></a>
                        <a href="?lang=KU"><img src="/image/kurdistan.png" class="button-icon" title="کوردی"></a>
                    </td>-->
                </tr>
                <tr>
                    <!--<td rowspan="3"><img class="logo" src="special/logo.png" alt="Logo"></td>-->
                    <td class="inputs">Username<br><input id="username" type="text" name="username" autocomplete="off" required/></td>
                </tr>
                <tr>
                    <td class="inputs">Password<br>
                        <span class="eye-icon" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                        <input id="password" type="password" name="password" autocomplete="off" required/>
                    </td>
                </tr>
                <tr>
                    <td><input id="login-button" type="submit" value="Login"/></td>
                </tr>
                <tr>
                    <td class="table_footer">' . ($language === 'KU' ? $company_job_kurdish : $company_job_arabic) . '</td>
                    <td class = "wrong_credentials_text">'.$translations["username_or_password_wrong"].'</td>
                </tr>
            </tbody>
        </table>
    </form>
    
    <footer>
        <p class="footer p"> 2024 &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
    </footer>
    
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
  </body>
</html>';
}
    }
} else {

    
    
echo '
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="icon" href="special/logo.png">
    <link rel="stylesheet" href="css/loginstyle.css?v=' . $css_version . '" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" />
  </head>
  <body>
    <form class="login" action="" method="POST">
        <table class="login_table">
            <tbody>
                <tr class="header">
                    <td>' . ($language === 'KU' ? $type_kurdish : $type_arabic) . ' ' . ($language === 'KU' ? $company_name : $company_name_arabic) . '</td>
                    <!--<td class="icon-container">
                        <a href="?lang=AR"><img src="/image/iraq.png" class="button-icon" title="عربي"></a>
                        <a href="?lang=KU"><img src="/image/kurdistan.png" class="button-icon" title="کوردی"></a>
                    </td>-->
                </tr>
                <tr>
                    <!--<td rowspan="3"><img class="logo" src="special/logo.png" alt="Logo"></td>-->
                    <td class="inputs">Username<br><input id="username" type="text" name="username" autocomplete="off" required/></td>
                </tr>
                <tr>
                    <td class="inputs">Password<br>
                        <span class="eye-icon" onclick="togglePasswordVisibility()"><i class="fas fa-eye"></i></span>
                        <input id="password" type="password" name="password" autocomplete="off" required/>
                    </td>
                </tr>
                <tr>
                    <td><input id="login-button" type="submit" value="Login"/></td>
                </tr>
                <tr>
                    <td class="table_footer">' . ($language === 'KU' ? $company_job_kurdish : $company_job_arabic) . '</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </form>
    
    <footer>
        <p class="footer p"> 2024 &#169 E.M.S (Entity Management System Co.). all rights reserved.</p>
    </footer>
    
    <script>
        function togglePasswordVisibility() {
            var passwordInput = document.getElementById("password");
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
            } else {
                passwordInput.type = "password";
            }
        }
    </script>
  </body>
</html>';
}

?>

