<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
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


$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}

$_SESSION['current_year'] = date('Y');
$_SESSION['current_month'] = date('m');
$_SESSION['current_branch'] = '';

$selected_month = isset($_POST['month']) ? $_POST['month'] : $_SESSION['current_month'];
$selected_year = isset($_POST['year']) ? $_POST['year'] : $_SESSION['current_year'];
$selected_branch = isset($_POST['branch_name']) ? $_POST['branch_name'] : '';
    
$_SESSION['selected_month'] = $selected_month;
$_SESSION['selected_year'] = $selected_year;
$_SESSION['selected_branch'] = $selected_branch;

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
    
    $query = "SELECT * FROM credentials WHERE branch = '$selected_branch' AND (deleted = 0) AND (username != 'admin') AND (username != 'accountant') AND (salary > 0 OR self_bonus > 0 OR net_bonus > 0 OR gross_bonus > 0) AND (shareholder = 0)";
    $receiptquery = "SELECT * FROM receipt WHERE branch = '$selected_branch' AND DATE_FORMAT(date, '%Y-%m') = '$selected_year_month' AND (deleted = 0) AND (permanent = 0)";

    $query .= " ORDER BY net_bonus ASC";
    $result = $conn->query($query);
    $receiptresult = $conn->query($receiptquery);
    
    $gross_profit = 0;
    $self_profit = 0;
    $expenses = 0;
    $all_salary = 0;
    $individual_total_salary = 0;
    
    while ($receiptrow = $receiptresult->fetch_assoc()) {
        $type = $receiptrow['type'];
        $amount = $receiptrow['amount_usd'];
        $receiptusername = $receiptrow['username'];
        $date = $receiptrow['date'];
        $year = date("Y", strtotime($date));
        $month = date("m", strtotime($date));
        $id = $receiptrow['id'];
        $updateQuery = "UPDATE receipt SET permanent = 1 WHERE id = '$id'";
        $updateQuery .= "AND DATE_FORMAT(date, '%Y-%m') = '$selected_year_month'";
        $conn->query($updateQuery);
   
        if ($type === 'commission' && $selected_year === $year && $selected_month === $month){
            $gross_profit += $amount;
        }
        
        if ($type === 'expenses' && $selected_year === $year && $selected_month === $month){
            $expenses += $amount;
        }
    }
    
    if ($result->num_rows > 0) {
            $html = '<!DOCTYPE html>';
            $html .= '<html>';
            $html .= '<head>';
            $html .= '<meta charset="UTF-8">';
            $html .= '<link rel="stylesheet" href="/css/employee_salary_style.css">';
            $html .= '<style> @media print { .no_bonus { page-break-before: always; }}</style>';
            $html .= '</head>';
        while ($row = $result->fetch_assoc()) {

            $gross_bonus_salary = 0;
            $self_bonus_salary = 0;
            $total_salary = 0;
            $self_profit = 0;
            $self_bonus = $row['self_bonus'];
            $gross_bonus = $row['gross_bonus'];
            $salary = $row['salary'];
            $phone_number = $row['contractor_phone_number'];
            $username_kurdish = $row['username_kurdish'];
            $username = $row['username'];
            $self_income = $row['self_income']; 
            $self_bonus_add = $row['self_bonus_add'];
            $filename = date("Y-m", strtotime($selected_year_month)) . " ($selected_branch).html";
            $filepath = "salary/" . $filename;
            
            
            $html .= '<body>';
            $html .= '<div class="no_bonus"></div>';
            $html .= '<table class="search_table_result_header">';
            $html .= '<tr>';
            $html .= '<td colspan = "3" style="direction: rtl;">'; if ($language === 'KU') {$html .= $type_kurdish . ' ' . $company_name;} else {$html .= $type_arabic . ' ' . $company_name_arabic;}
            $html .= '</td>';
            $html .= '</tr>';
            $html .= '<tr>';
            $html .= "<td>($selected_year) ".$translations['year_of']."</td>";
            $html .= "<td>($selected_month) ".$translations['month_of']."</td>";
            $html .= '<td>(' . $selected_branch . ') '.$translations['employee_salary_for_branch'].'</td>';
            $html .= '<tr>';
            $html .= '</table>';
            $html .= '<div class="user_search_table_result">';
            $html .= '<table>';
            $html .= '<thead style="unicode-bidi: embed; direction: rtl; text-align: right;">';
            $html .= '<tr>';
            $html .= '<th>'.$translations['signature'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['net_salary'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_self_bonus_salary'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_gross_bonus_salary'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_self_bonus'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_gross_bonus'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_income'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['basic_salary'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['phone_number'].'</th>';
            $html .= '<th style = "background-color: #ededed;">'.$translations['employee_name_one'].'</th>';
            $html .= '</tr>';
            $html .= '</thead>';
            $html .= '<tbody>';
            
            $receiptresult->data_seek(0);
            
            while ($receiptrow = $receiptresult->fetch_assoc()) {
                    $type = $receiptrow['type'];
                    $amount = $receiptrow['amount_usd'];
                    $receiptusername = $receiptrow['username'];
                    $date = $receiptrow['date'];
                    $year = date("Y", strtotime($date));
                    $month = date("m", strtotime($date));
                    
                    if ($type === 'commission' && $receiptusername === $username && $selected_month === $month && $selected_year === $year){
                        $self_profit += $amount;
                    }
                }
                
                if($self_profit > $self_income && $self_income > 0){
                    $bonus_multiplier = floor($self_profit / $self_income);
                    $bonus_multiplier = min($bonus_multiplier, 3);
                    $self_bonus = $self_bonus + ($self_bonus_add * $bonus_multiplier);
                }
                
                $gross_bonus_salary = ($gross_bonus / 100) * $gross_profit;
                $self_bonus_salary = ($self_bonus / 100) * $self_profit;
                $total_salary = $salary + $gross_bonus_salary + $self_bonus_salary; 
                $total_salary = $salary + $gross_bonus_salary + $self_bonus_salary; 
                
                if ($total_salary > 0){
                    $all_salary += $total_salary;
                    $individual_total_salary += $total_salary;
                }
                
                $html .= '<tr>';
                $html .= '<td style="min-width: 150px;"></td>';
                $html .= '<td style="min-width: 100px;">$' . number_format(($total_salary), 1) . '</td>';
                $html .= '<td>$' . number_format(($self_bonus_salary), 1) . '</td>';
                $html .= '<td>$' . number_format(($gross_bonus_salary), 1) . '</td>';
                $html .= '<td><span style = "color: red;">%</span>' . $self_bonus . '</td>';
                $html .= '<td><span style = "color: red;">%</span>' . $gross_bonus . '</td>';
                $html .= '<td>$' . $self_profit . '</td>';
                $html .= '<td>$' . $salary . '</td>';
                $html .= '<td style="min-width: 120px;">' . $phone_number . '</td>';
                $html .= '<td style="min-width: 180px;">' . $username_kurdish . '</td>';
                $html .= '</tr>';
                $html .= '</tbody>';
                $html .= '</table>';
                $html .= '</div>';
        }

    } 
    $htmlFileName = '' . $selected_year_month . ' (' . $selected_branch . ').html';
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
      
    $name = $translations['employee_salary'];
    $cause = $translations['employee_salary_for_branch'] . ' (' . $selected_branch . ') ' . $translations['month_of'] . ' (' . $selected_month . ')'  . $translations['year_of'] . ' (' . $selected_year . ')' ;
      
    $sql = "INSERT INTO receipt (branch, date, year, username_kurdish, name, amount_usd, type, receipt_case, cause, transfer, username, permanent, receipt_number) 
        VALUES ('$selected_branch', '$lastDayOfMonth', '$current_year', 'admin', '$name', '$all_salary', 'expenses', 'give', '$cause', '1', 'admin', '1', '$newReceiptNumber')";
        
        if ($conn->query($sql) === TRUE) {
            header('Location: admin_employee_salary_print.php');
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
    <title><?php echo $translations['employee_salary']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/employee_salary_style.css?v=<?php echo $css_version; ?>">
    <style> @media print { .no_bonus { page-break-before: always; }}</style>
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
                    $formattedMonth = str_pad($month, 2, '0', STR_PAD_LEFT);
                    echo "<option value=\"$formattedMonth\"";
                    echo ($selected_month == $month) ? ' selected' : '';
                    echo ">$formattedMonth</option>";
                }
                ?>
                </select>
                </td>
                
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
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
    
    $query = "SELECT * FROM credentials WHERE branch = '$selected_branch' AND (deleted = 0) AND (username != 'admin') AND (username != 'accountant') AND (salary > 0 OR self_bonus > 0 OR net_bonus > 0 OR gross_bonus > 0) AND (shareholder = 0)";
    $receiptquery = "SELECT * FROM receipt WHERE branch = '$selected_branch' AND DATE_FORMAT(date, '%Y-%m') = '$selected_year_month' AND (deleted = 0) AND (permanent = 0)";

    $query .= " ORDER BY net_bonus ASC";
    $result = $conn->query($query);
    $receiptresult = $conn->query($receiptquery);
    
    $gross_profit = 0;
    $self_profit = 0;
    $expenses = 0;
    $all_salary = 0;
    $individual_total_salary = 0;
        
    while ($receiptrow = $receiptresult->fetch_assoc()) {
        $type = $receiptrow['type'];
        $amount = $receiptrow['amount_usd'];
        $receiptusername = $receiptrow['username'];
        $date = $receiptrow['date'];
        $year = date("Y", strtotime($date));
        $month = date("m", strtotime($date));
        
        if ($type === 'commission' && $selected_year === $year && $selected_month === $month){
            $gross_profit += $amount;
        }
        
        if ($type === 'expenses' && $selected_year === $year && $selected_month === $month){
            $expenses += $amount;
        }
    }
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $all_salary = 0;
            $gross_bonus_salary = 0;
            $self_bonus_salary = 0;
            $total_salary = 0;
            $self_profit = 0;
            $self_bonus = $row['self_bonus'];
            $gross_bonus = $row['gross_bonus'];
            $salary = $row['salary'];
            $phone_number = $row['contractor_phone_number'];
            $username_kurdish = $row['username_kurdish'];
            $username = $row['username'];
            $self_income = $row['self_income']; 
            $self_bonus_add = $row['self_bonus_add'];
            $filename = date("Y-m", strtotime($selected_year_month)) . " ($selected_branch).html";
            $filepath = "salary/" . $filename;
            
            if($selected_year_month >= $system_year_month && $selected_year_month <= $current_year_month && !file_exists($filepath)){
                
                echo"<div class='no_bonus'></div>";
                echo "<table class='search_table_result_header'>";
                echo "<tr>";
                echo "<td colspan='3' style='direction: rtl;'>";if ($language === 'KU') {echo $type_kurdish;} else {echo $type_arabic;} echo " ";
                                  if ($language === 'KU') {echo $company_name;} else {echo $company_name_arabic;}
                echo "</td>";
                echo "</tr>";
                echo "<tr>";
                echo "<td>($selected_year) ".$translations['year_of']."</td>";
                echo "<td>($selected_month) ".$translations['month_of']."</td>";
                echo "<td>(" . $selected_branch . ") ".$translations['employee_salary_for_branch']."</td>";
                echo "<tr>";
                echo "</table>";
                echo "<div class='user_search_table_result'>";
                echo "<table>";
                echo "<thead>";
                echo "<tr>";
                echo "<th>".$translations['signature']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['net_salary']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_self_bonus_salary']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_gross_bonus_salary']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_self_bonus']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_gross_bonus']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_income']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['basic_salary']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['phone_number']."</th>";
                echo "<th style = 'background-color: #ededed;'>".$translations['employee_name_one']."</th>";
                echo "</tr>";
                echo "</thead>";
                echo "<tbody>";

                $receiptresult->data_seek(0);
                
                while ($receiptrow = $receiptresult->fetch_assoc()) {
                    $type = $receiptrow['type'];
                    $amount = $receiptrow['amount_usd'];
                    $receiptusername = $receiptrow['username'];
                    $date = $receiptrow['date'];
                    $year = date("Y", strtotime($date));
                    $month = date("m", strtotime($date));
                    
                    if ($type === 'commission' && $receiptusername === $username && $selected_month === $month && $selected_year === $year){
                        $self_profit += $amount;
                    }
                }
                
                if($self_profit > $self_income && $self_income > 0){
                    $bonus_multiplier = floor($self_profit / $self_income);
                    $bonus_multiplier = min($bonus_multiplier, 3);
                    $self_bonus = $self_bonus + ($self_bonus_add * $bonus_multiplier);
                }
                
                $gross_bonus_salary = ($gross_bonus / 100) * $gross_profit;
                $self_bonus_salary = ($self_bonus / 100) * $self_profit;
                $total_salary = $salary + $gross_bonus_salary + $self_bonus_salary; 
                $total_salary = $salary + $gross_bonus_salary + $self_bonus_salary; 
                
                if ($total_salary > 0){
                    $all_salary += $total_salary;
                    $individual_total_salary += $total_salary;
                }
                
                echo "<tr>";
                echo "<td style='min-width: 150px;'></td>";
                echo "<td style='min-width: 100px;'>$" . number_format(($total_salary), 1) . "</td>";
                echo "<td>$" . number_format(($self_bonus_salary), 1) . "</td>";
                echo "<td>$" . number_format(($gross_bonus_salary), 1) . "</td>";
                echo "<td><span style = 'color: red;'>%</span>$self_bonus</td>";
                echo "<td><span style = 'color: red;'>%</span>$gross_bonus</td>";
                echo "<td>$$self_profit</td>";
                echo "<td>$$salary</td>";
                echo "<td style='min-width: 120px;'>$phone_number</td>";
                echo "<td style='min-width: 180px;'>$username_kurdish</td>";
                echo "</tr>";
                echo "</tbody>";
                echo "</table>";
                echo "</div>";
            } elseif ($selected_year_month < $system_year_month){
                echo "<p class='user_search_result_p'>".$translations['date_older_than_system']."</p>";
                echo "<style>#print_button { display: none; }</style>";
                break;
            } elseif ($selected_year_month > $current_year_month){
                echo "<p class='user_search_result_p'>".$translations['you_cant_print_future_salary']."</p>";
                echo "<style>#print_button { display: none; }</style>";
                break;
            } elseif(file_exists($filepath)){
                echo "<p class='user_search_result_p'>".$translations['this_salary_is_given_press_old_salary_list']."</p>";
                echo "<style>#print_button { display: none; }</style>";
                break;
            }
        }
    } 
                
} elseif (!empty($_POST['old_salary_button'])) {
    $directory = 'salary/';
    $files = glob($directory . '/*.html');
    foreach ($files as $file) {
        $fileName = basename($file);
        preg_match('/(\d{4}-\d{2})/', $fileName, $matches);
        
        if (isset($matches[1])) {
            $fileYearMonth = $matches[1];
            preg_match('/\((.*?)\)/', $fileName, $branchMatches);
            $fileBranch = isset($branchMatches[1]) ? $branchMatches[1] : '';

            // Add this condition to exclude results with "accountant" in the parentheses
            if (($fileYearMonth === $selected_year_month) && (!$selected_branch || mb_stripos($fileBranch, $selected_branch, 0, 'UTF-8') !== false) &&mb_stripos($fileBranch, 'accountant', 0, 'UTF-8') === false) {
                $downloadLink = $directory . '/' . $fileName;
                $resultsFound = true;

                // Directly open the HTML file instead of making a table
                header('Location: admin_employee_salary_print_search.php?file=' . urlencode($downloadLink));

                exit;
            }
        }
    }
    if (!$resultsFound) {
        echo "<p class='user_search_result_p'>".$translations['no_old_salary_found']."</p>";
    }
    echo "<style>#print_button { display: none; }</style>";

} else {
    echo "<p class='user_search_result_p'>".$translations['choose_month_year_branch_and_press_current_salary_list_or_old_salary_list']."</p>";
    echo "<style>#print_button { display: none; }</style>";
}

$conn->close();
?>


