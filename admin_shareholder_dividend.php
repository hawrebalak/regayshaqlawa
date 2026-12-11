<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
  header("Location: user_database.php");
  exit();
}
require('special/dividend_config.php');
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
    
    $branch = $_SESSION['branch'];
    require('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $query = "SELECT * FROM credentials WHERE shareholder = 1 AND (deleted = 0)";
    $receiptquery = "SELECT * FROM receipt WHERE DATE_FORMAT(date, '%Y-%m') = '$selected_year_month' AND (deleted = 0) AND (dividend = 0)";

    $query .= " ORDER BY net_bonus ASC";
    $result = $conn->query($query);
    $receiptresult = $conn->query($receiptquery);
    
    $gross_profit = 0;
    $net_profit = 0;
    $self_profit = 0;
    $expenses = 0;
    $all_salary = 0;
    
    while ($receiptrow = $receiptresult->fetch_assoc()) {
        $type = $receiptrow['type'];
        $amount = $receiptrow['amount_usd'];
        $receiptusername = $receiptrow['username'];
        $date = $receiptrow['date'];
        $year = date("Y", strtotime($date));
        $month = date("m", strtotime($date));
        $id = $receiptrow['id'];
        
        if ($type !== 'security_deposit' || $type !== 'other') {
            $updateQuery = "UPDATE receipt SET dividend = '1' WHERE id = '$id'";
        }
        
        $updateQuery .= "AND DATE_FORMAT(date, '%Y-%m') = '$selected_year_month'";
        $conn->query($updateQuery);
   
        if ($type === 'commission' && $selectedYearMonth === $yearMonth){
            $gross_profit += $amount;
        }
        
        if ($type === 'expenses' && $selectedYearMonth === $yearMonth ){
            $expenses += $amount;
        }
                
        if ($type === 'commission' && $selectedYearMonth === $yearMonth){
            $self_profit += $amount;
        }
        $net_profit = $gross_profit - $expenses;
    }
    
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
        $html .= '<td>'.$translations['shareholder_dividend'].' '.$translations['for'].'</td>';
        $html .= '<tr>';
        $html .= '</table>';
        
        
        $html .= '<div class="user_search_table_result">';
        $html .= '<table style = "width= 1000px;">';
        $html .= '<thead style="unicode-bidi: embed; direction: rtl; text-align: right;">';
        $html .= '<tr>';
        $html .= '<th style = "min-width: 200px;">'.$translations['signature'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['shareholder_net_bonus_amount'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['shareholder_net_bonus'].'</th>';
        $html .= '<th style = "background-color: #ededed;">'.$translations['phone_number'].'</th>';
        $html .= '<th style = "background-color: #ededed; min-width: 140px;">'.$translations['shareholder_name_one'].'</th>';
        $html .= '</tr>';
        $html .= '</thead>';
        $html .= '<tbody>';

        
        while ($row = $result->fetch_assoc()) {
            
            $gross_bonus_salary = 0;
            $net_bonus_salary = 0;
            $self_bonus_salary = 0;
            $total_salary = 0;
            $self_profit = 0;
            
            $self_bonus = $row['self_bonus'];
            $net_bonus = $row['net_bonus'];
            $gross_bonus = $row['gross_bonus'];
            $salary = $row['salary'];
            $phone_number = $row['contractor_phone_number'];
            $username_kurdish = $row['username_kurdish'];
            $username = $row['username'];
            
            $receiptresult->data_seek(0);
            
            while ($receiptrow = $receiptresult->fetch_assoc()) {
                $type = $receiptrow['type'];
                $amount = $receiptrow['amount_usd'];
                $receiptusername = $receiptrow['username'];
                $date = $receiptrow['date'];
                $yearMonth = date("Y-m", strtotime($date));
                
                if ($type === 'commission' && $receiptusername === $username && $selectedYearMonth === $yearMonth){
                    $self_profit += $amount;
                }
            }
                
                $self_bonus_salary = ($self_bonus / 100) * $self_profit;
                
                $net_bonus_salary = ($net_bonus / 100) * $net_profit;
                
                $total_salary = $salary + $gross_bonus_salary + $net_bonus_salary + $self_bonus_salary; 
                
                $net_profit = $net_profit - $salary - $gross_bonus_salary - $self_bonus_salary;
                
                $total_salary = $salary + $gross_bonus_salary + $net_bonus_salary + $self_bonus_salary; 
                
                if ($total_salary > 0){
                    $all_salary += $total_salary;
                }
            
            $html .= '<tr>';
            $html .= '<td style="min-width: 100px;"></td>';
            $html .= '<td>$' . number_format(($net_bonus_salary), 1) . '</td>';
            $html .= '<td><span style = "color: red;">%</span>' . $net_bonus . '</td>';
            $html .= '<td style="min-width: 120px;">' . $phone_number . '</td>';
            $html .= '<td style="min-width: 180px;">' . $username_kurdish . '</td>';
            $html .= '</tr>';
            
        }
        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';

    } 
    $htmlFileName = '' . $selected_year_month . '.html';
    $htmlFilePath = file_path . $htmlFileName;

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $htmlFileName . '"');

    $formattedHtml = nl2br($html);

    if (file_put_contents($htmlFilePath, $formattedHtml) !== false) {
        header('Location: admin_shareholder_dividend_print.php');
        exit();
    } else {
        echo "Error: Unable to save the file.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['shareholder_dividend']; ?></title>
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
                    <input type="submit" name = "search" value="<?php echo $translations['search']; ?>">
                </td>
                <td>
                    <input style = 'font-size: 20px; width: 200px;' type="submit" name = "old_salary_button" value="<?php echo $translations['old_dividend_list']; ?>">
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
    
    $query = "SELECT * FROM credentials WHERE shareholder = 1 AND (deleted = 0)";
    $receiptquery = "SELECT * FROM receipt WHERE DATE_FORMAT(date, '%Y-%m') = '$selected_year_month' AND (deleted = 0) AND (dividend = 0)";
    
    $query .= " ORDER BY net_bonus ASC";
    $result = $conn->query($query);
    $receiptresult = $conn->query($receiptquery);
    
    $gross_profit = 0;
    $net_profit = 0;
    $self_profit = 0;
    $expenses = 0;
    $all_salary = 0;
        
    while ($receiptrow = $receiptresult->fetch_assoc()) {
        $type = $receiptrow['type'];
        $amount = $receiptrow['amount_usd'];
        $receiptusername = $receiptrow['username'];
        $date = $receiptrow['date'];
        $year = date("Y", strtotime($date));
        $month = date("m", strtotime($date));
            
            
        if ($type === 'commission' && $selectedYearMonth === $yearMonth){
            $gross_profit += $amount;
        }
        
        if ($type === 'expenses' && $selectedYearMonth === $yearMonth ){
            $expenses += $amount;
        }
                
        if ($type === 'commission' && $selectedYearMonth === $yearMonth){
            $self_profit += $amount;
        }
        $net_profit = $gross_profit - $expenses;
            
    }
    
    if ($result->num_rows > 0) {
            
        $filename = date("Y-m", strtotime($selected_year_month)) . ".html";
        $filepath = "dividend/" . $filename;
            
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
            echo "<td>".$translations['shareholder_dividend']." ".$translations['for']."</td>";
            echo "<tr>";
            echo "</table>";
            echo "<div class='user_search_table_result'>";
            echo "<table style= 'width: 1000px;'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['signature']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['shareholder_net_bonus_amount']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['shareholder_net_bonus']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['phone_number']."</th>";
            echo "<th style = 'background-color: #ededed;'>".$translations['shareholder_name_one']."</th>";
            echo "</tr>";
            echo "</thead>";
            echo "<tbody>";
                
            while ($row = $result->fetch_assoc()) {
                
                $gross_bonus_salary = 0;
                $net_bonus_salary = 0;
                $self_bonus_salary = 0;
                $total_salary = 0;
                $self_profit = 0;
            
                $self_bonus = $row['self_bonus'];
                $net_bonus = $row['net_bonus'];
                $gross_bonus = $row['gross_bonus'];
                $salary = $row['salary'];
                $phone_number = $row['contractor_phone_number'];
                $username_kurdish = $row['username_kurdish'];
                $username = $row['username'];
                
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
                
                $gross_bonus_salary = ($gross_bonus / 100) * $gross_profit;
                
                $self_bonus_salary = ($self_bonus / 100) * $self_profit;
                
                $net_bonus_salary = ($net_bonus / 100) * $net_profit;
                
                $total_salary = $salary + $gross_bonus_salary + $net_bonus_salary + $self_bonus_salary; 
                
                $net_profit = $net_profit - $salary - $gross_bonus_salary - $self_bonus_salary;
                
                
                
                $total_salary = $salary + $gross_bonus_salary + $net_bonus_salary + $self_bonus_salary; 
                
                if ($total_salary > 0){
                    $all_salary += $total_salary;
                }
                     
                echo "<tr>";
                echo "<td style='min-width: 100px;'></td>";
                echo "<td>$" . number_format(($net_bonus_salary), 1) . "</td>";
                echo "<td><span style = 'color: red;'>%</span>$net_bonus</td>";
                echo "<td style='min-width: 120px;'>$phone_number</td>";
                echo "<td style='min-width: 180px;'>$username_kurdish</td>";
                echo "</tr>";
            }
            echo "</tbody>";
            echo "</table>";
            echo "</div>";
        } elseif ($selected_year_month < $system_year_month){
            echo "<p class='user_search_result_p'>".$translations['date_older_than_system']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        } elseif ($selected_year_month > $current_year_month){
            echo "<p class='user_search_result_p'>".$translations['you_cant_print_future_dividend']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        } elseif(file_exists($filepath)){
            echo "<p class='user_search_result_p'>".$translations['choose_month_year_and_press_old_dividend_list']."</p>";
            echo "<style>#print_button { display: none; }</style>";
        }
            
        }
} elseif (!empty($_POST['old_salary_button'])) {
        $directory = 'dividend/';
        $files = glob($directory . '/*.html');
        if (!empty($files)) {
        echo "<style>#print_button { display: none; }</style>";
        echo "<div class='search_table_result'>";
        echo "<table>";
        echo "<thead>";
        echo "<table>";
        echo "<tbody>";

        foreach ($files as $file) {
            $downloadLink = $directory . '/' . basename($file); // Add it back to the download link
            echo "<tr>";
            echo '<td><a class="print_button" href="admin_shareholder_dividend_print_search.php?file=' . urlencode($downloadLink) . '">'.$translations['print'].'</a></td>';
            echo "<td>" . pathinfo($file, PATHINFO_FILENAME) . "</td>";
            echo "</tr>";
        }

        echo "</tbody>";
        echo "</table>";
        echo "</div>";
    } else {
        echo "<p class='user_search_result_p'>".$translations['no_old_dividend_found']."</p>";
    }
    echo "<style>#print_button { display: none; }</style>";
}else {
    echo "<p class='user_search_result_p'>".$translations['choose_month_year_and_press_search_or_old_dividend_list']."</p>";
    echo "<style>#print_button { display: none; }</style>";
}

$conn->close();
?>


