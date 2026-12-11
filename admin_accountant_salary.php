<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin')) {
  header("Location: user_database.php");
  exit();
}
require('special/salary_config.php');
require('special/database_connection.php');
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

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $company_name = $row['company_name'];
    $type_kurdish = $row['type_kurdish'];
}

$_SESSION['current_year'] = date('Y');
$_SESSION['current_month'] = date('m');

$selected_month = isset($_POST['month']) ? $_POST['month'] : $_SESSION['current_month'];
$selected_year = isset($_POST['year']) ? $_POST['year'] : $_SESSION['current_year'];

$_SESSION['selected_month'] = $selected_month;
$_SESSION['selected_year'] = $selected_year;

$system_date_year = system_date_year;
$system_date_month = system_date_month;
$system_year_month = date('Y-m', strtotime("$system_date_year-$system_date_month"));
$current_year_month = date('Y-m');
$selected_year_month = date('Y-m', strtotime("$selected_year-$selected_month"));


if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['save'])) {

    require('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $query = "SELECT * FROM credentials WHERE username = 'accountant'";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        $html = '<!DOCTYPE html>';
        $html .= '<html>';
        $html .= '<head>';
        $html .= '<meta charset="UTF-8">';
        $html .= '<link rel="stylesheet" href="/css/employee_salary_style.css">';
        $html .= '</head>';
        $html .= '<body>';
        $html .= '<table class="search_table_result_header">';
        $html .= '<tr>';
        $html .= '<td colspan = "3" style="direction: rtl;">'; if ($language === 'KU') {$html .= $type_kurdish . ' ' . $company_name;} else {$html .= $type_arabic . ' ' . $company_name_arabic;}
        $html .= '</td>';
        $html .= '</tr>';
        $html .= '<tr>';
        $html .= "<td>($selected_year) ".$translations['year_of']."</td>";
        $html .= "<td>($selected_month) ".$translations['month_of']."</td>";
        $html .= '<td>'.$translations['accountant_salary'].'</td>';
        $html .= '<tr>';
        $html .= '</table>';
        
        
        $html .= '<div class="user_search_table_result">';
        $html .= '<table>';
        $html .= '<thead style="unicode-bidi: embed; direction: rtl; text-align: right;">';
        $html .= '<tr>';
        $html .= '<th>'.$translations['signature'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['basic_salary'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['phone_number'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['accountant_name_one'].'</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';

        
        while ($row = $result->fetch_assoc()) {
            $salary = $row['salary'];
            $phone_number = $row['contractor_phone_number'];
            $username_kurdish = $row['username_kurdish'];
            $username = $row['username'];
            
            $html .= '<tr>';
            $html .= '<td style="min-width: 200px;"></td>';
            $html .= '<td>$' . $salary . '</td>';
            $html .= '<td style="min-width: 200px;">' . $phone_number . '</td>';
            $html .= '<td style="min-width: 200px;">' . $username_kurdish . '</td>';
            $html .= '</tr>';
            
        }

        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';

    } 
    $htmlFileName = '' . $selected_year_month . ' (accountant).html';
    $htmlFilePath = file_path . $htmlFileName;
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $htmlFileName . '"');
    
    $formattedHtml = nl2br($html);
    file_put_contents($htmlFilePath, $formattedHtml);
    
    require('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    $year = substr($selected_year_month, 0, 4);
    $month = substr($selected_year_month, 5, 2);
    $lastDayOfMonth = date('Y-m-t', strtotime($selected_year_month));
    
    $current_year = date("Y");
    $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$current_year'";
      $lastRecordResult = $conn->query($lastRecordYearQuery);
      if ($lastRecordResult->num_rows > 0) {
          $lastRecord = $lastRecordResult->fetch_assoc();
          if ($lastRecord['year'] == $current_year) {
        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
          } else {
        $newReceiptNumber = 1;
          }
      } else {
    $newReceiptNumber = 1;
      }
      
    $name = $translations['accountant_salary'];
    $cause = $translations['accountant_salary'].' ' . $translations['month_of'] . ' (' . $selected_month . ')'  . $translations['year_of'] . ' (' . $selected_year . ')' ;
      
    $branch = 'سەرەکی - رئیسي';
    $sql = "INSERT INTO receipt (branch, date, year, username_kurdish, name, amount_usd, type, receipt_case, cause, transfer, username, permanent, receipt_number) 
        VALUES ('$branch', '$lastDayOfMonth', '$current_year', 'admin', '$name', '$salary', 'expenses', 'give', '$cause', '1', 'admin', '1', '$newReceiptNumber')";
        
        if ($conn->query($sql) === TRUE) {
            header('Location: admin_employee_salary_print.php?from=accountant');
            exit();
            
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
            
        }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['accountant_salary']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/employee_salary_style.css?v=<?php echo $css_version; ?>">
</head>
<body>

<div class="search_container">
    <form method="POST" action="" id="saveForm">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
                <td>
                    <input type="submit" name = "save" value="<?php echo $translations['permanent']; ?>" onclick="confirmSave()" id="print_button" >
                </td>
                <td class="type"><?php echo $translations['year']; ?><br>
                    <select name="year" id="year">
                        <?php
                        $minYear = 2023;
                        $maxYear = 2035;

                        for ($year = $minYear; $year <= $maxYear; $year++) {
                            echo "<option value=\"$year\"";
                            echo ($selected_year == $year) ? ' selected' : '';
                            echo ">$year</option>";
                        }
                        ?>
                    </select>
                </td>
                
                <td class="type"><?php echo $translations['month']; ?><br>
                    <select name="month" id="month">
                        <?php
                        for ($month = 1; $month <= 12; $month++) {
                            echo "<option value=\"$month\"";
                            echo ($selected_month == $month) ? ' selected' : '';
                            echo ">$month</option>";
                        }
                        ?>
                        
                    </select>
                </td>
                
                <td>
                    <input style = 'font-size: 17px;' type="submit" name = "search" value="<?php echo $translations['current_salary_list']; ?>">
                </td>
                <td>
                    <input style = 'font-size: 17px;' type="submit" name = "old_salary_button" value="<?php echo $translations['old_salary_list']; ?>">
                </td>
            </tr>
        </table>
    </form>
</div>

<script>
    function confirmSave() {
        var confirmation = confirm("<?php echo $translations['employee_salary_print_note']; ?>");
        if (confirmation) {
            document.getElementById('saveForm').submit();
        } else {
            event.preventDefault();
        }
    }
</script>
</body>
</html>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['search'])) {
    
    require('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $query = "SELECT * FROM credentials WHERE username = 'accountant'";
    $result = $conn->query($query);
        
    if ($result->num_rows > 0) {
            
        $filename = date("Y-m", strtotime($selected_year_month)) . " (accountant).html";
        $filepath = "salary/" . $filename;
        
        if($selected_year_month >= $system_year_month && $selected_year_month <= $current_year_month && !file_exists($filepath)){
            
            echo "<table class='search_table_result_header'>";
            echo "<tr>";
            echo "<td colspan='3' style='direction: rtl;'>";if ($language === 'KU') {echo $type_kurdish;} else {echo $type_arabic;} echo " ";
                                if ($language === 'KU') {echo $company_name;} else {echo $company_name_arabic;}
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>($selected_year) ".$translations['year_of']."</td>";
            echo "<td>($selected_month) ".$translations['month_of']."</td>";
            echo "<td>".$translations['accountant_salary']."</td>";
            echo "<tr>";
            echo "</table>";
            echo "<div class='user_search_table_result'>";
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['signature']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['basic_salary']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['phone_number']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['accountant_name_one']."</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
                
            while ($row = $result->fetch_assoc()) {
                $salary = $row['salary'];
                $phone_number = $row['contractor_phone_number'];
                $username_kurdish = $row['username_kurdish'];
                $username = $row['username'];
                     
                echo "<tr>";
                echo "<td style='min-width: 200px;'></td>";
                echo "<td>$$salary</td>";
                echo "<td style='min-width: 200px;'>$phone_number</td>";
                echo "<td style='min-width: 200px;'>$username_kurdish</td>";
                echo "</tr>";
            }

        } elseif ($selected_year_month < $system_year_month){
            echo "<p class='user_search_result_p'>".$translations['date_older_than_system']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        } elseif ($selected_year_month > $current_year_month){
            echo "<p class='user_search_result_p'>".$translations['you_cant_print_future_salary']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        } elseif(file_exists($filepath)){
            echo "<p class='user_search_result_p'>".$translations['this_salary_is_given_press_old_salary_list']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        }
    }
            
        
} elseif (!empty($_POST['old_salary_button'])) {
    $directory = 'salary/';
    $files = glob($directory . '/*.html');
    
    $files = array_reverse($files);
    
    foreach ($files as $file) {
        $fileName = basename($file);

        // Check if the filename contains '(accountant)'
        if (mb_stripos($fileName, '(accountant)', 0, 'UTF-8') !== false) {
            $downloadLink = $directory . '/' . $fileName; // Add it back to the download link
            $tableText = pathinfo($fileName, PATHINFO_FILENAME);
            
            $displayFileName = str_replace('(accountant)', '', $tableText);
            
            echo "<style>#print_button { display: none; }</style>";
            echo "<div class='search_table_result'>";
            echo "<table>";
            echo "<thead>";
            echo "<table>";
            echo "<tbody>";
            echo "<tr>";
            echo '<td><a class="print_button" href="admin_employee_salary_print_search.php?file=' . urlencode($downloadLink) . '&from=accountant">'.$translations['print'].'</a></td>';
            echo "<td>" . $displayFileName . "</td>";
            echo "</tr>";
            echo "</tbody>";
            $resultsFound = true;
        }
    }

    if (!$resultsFound) {
        echo "<p class='user_search_result_p'>".$translations['no_old_salary_found_for_accountant']."</p>";
    }
    echo "<style>#print_button { display: none; }</style>";
} else {
    echo "<p class='user_search_result_p'>".$translations['choose_month_year_and_press_current_salary_list_or_old_salary_list']."</p>";
    echo "<style>#print_button { display: none; }</style>";
}

$conn->close();
?>


