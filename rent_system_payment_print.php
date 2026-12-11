<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
?>
<?php

require_once('css/css_version.php');
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];


if (isset($_GET['tenant_code'])) {
    // Sanitize the input to prevent SQL injection
    $tenant_code = $conn->real_escape_string($_GET['tenant_code']);
    
    // Construct the SQL query with the provided contract_number
    $sql = "SELECT * FROM rent_system WHERE tenant_code = '$tenant_code'";
    
$result = $conn->query($sql);

// Check if any records were found
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
        $tenant_name = $row['tenant_name'];
        $tenant_phone_number = $row['tenant_phone_number'];
        $tenant_code = $row['tenant_code'];
        $landlord_name = $row['landlord_name'];
        $landlord_phone_number = $row['landlord_phone_number'];
        $type = $row['type'];
        $location = $row['location'];
        $area = $row['area'];
        $price = $row['price'];
        $paid = $row['paid'];
        $pay_frequency = $row['pay_frequency'];
        $start_date = $row['start_date'];
        $end_date = $row['end_date'];
        $username_kurdish = $row['username_kurdish'];
        $contractor_phone_number = $row['contractor_phone_number'];
        $branch = $row['branch'];
        $currency = $row['currency'];
        $paid_landlord = $row['paid_landlord'];
        $security_deposit = $row['security_deposit'];
        $pay_frequency_formatted;
        
                
                if ($currency === 'usd'){
                    $currency = $translations['usd'];
                }else{
                    $currency = $translations['iqd'];
                }
                
$current_date = new DateTime(); 
$start_date = new DateTime($row['start_date']);
$end_date = new DateTime($row['end_date']);
$monthly_amount = floatval($row['price']);
$paid_amount = floatval($row['paid']);
$pay_frequency = intval($row['pay_frequency']);
$currency = $row['currency'];
if($currency === 'usd'){
    $currency = '$';
}else{
    $currency = $translations['iqd'];
}

echo "
<html>
        <head>
        <title>".$translations['print']."</title>
        <link rel='stylesheet' href='/css/sell_print_style.css?v='.$css_version.''>
        <meta charset='UTF-8'>
        </head>
<body>

<div class='nav'>
      <ul class='navbar'>
      ";
      if ($_SESSION['username'] === 'admin') {
          echo "<li><a href='admin_rent_system_search.php'>".$translations['back']."</a></li>";
      } else {
          echo "<li><a href='rent_system_search.php'>".$translations['back']."</a></li>";
      }
echo "     <li><a href='#' onclick='window.print()'>".$translations['print']."</a></li>
      </ul>
</div>

<div class='contract_show'>

";


echo "<table class = 'result_table'>";
echo "<tr>
        <td colspan = '6' style='unicode-bidi: embed; direction: rtl;'>".$translations['tenant_name_one'].": <span>$tenant_name</span></td>
    </tr>";
echo "<tr style = 'font-size: 15px;'><th>".$translations['rent_due_date']."</th><th>".$translations['receipt_case']."</th><th>".$translations['rent_amount']."</th><th>".$translations['end_date']."</th><th>".$translations['start_date']."</th><th>".$translations['rents']."</th></tr>";

$interval = $start_date->diff($end_date);
$months = ($interval->y * 12) + $interval->m;
$unpaid_total = 0;
$remaining_current_month = 0;
$b = 0;

for ($i = 0; $i < $months; $i += $pay_frequency) {
    
    $groupedMonths = range($i + 1, $i + $pay_frequency);
    $groupedMonthsStr = implode(", ", $groupedMonths);
    $currentMonthStart = clone $start_date;
    $currentMonthEnd = clone $currentMonthStart;
    $currentMonthEnd->modify("+$pay_frequency month");
    
    if ($currentMonthEnd > $end_date) {
        $currentMonthEnd = $end_date;
    }
    
    $currentMonthEnd->modify('-1 day');
    $amountPerMonth = $pay_frequency * $monthly_amount;
    $remaining_current_month = ($paid_amount % $amountPerMonth);
    $remaining_current_month =  $amountPerMonth - $remaining_current_month;
    $b += 1;
    
    $days_until_next_unpaid_month = 0;
    $payment_status = $translations['not_paid'];
    
    if ($paid_amount >= ($i / $pay_frequency + 1) * $amountPerMonth) {
        $amountPerMonth = 0;
        $payment_status = $translations['paid'];
        $days_until_next_unpaid_month = "";
        $b = 0;
        

    } elseif ($paid_amount < ($i / $pay_frequency + 1) * $amountPerMonth) {
        $days_until_next_unpaid_month = $current_date->diff($currentMonthStart)->days;
        
        if ($amountPerMonth > 0 && $current_date > $start_date) {
            $days_until_next_unpaid_month_formatted = "(" . $days_until_next_unpaid_month . "-)" ." " . $translations['day'];
            
        }else{
    
        $days_until_next_unpaid_month_formatted = "(" . $days_until_next_unpaid_month . ")" ." " . $translations['day'];
        }
        
    }
    
    
    
    if ($amountPerMonth > 0 && $b < 1) {
        $unpaid_total += $amountPerMonth;
    }
    
    if ($b > 0 && $b <= 1){
        $amountPerMonth = $remaining_current_month;
        $unpaid_total += $amountPerMonth;
    }
    
    if ($b > 1){
        $unpaid_total += $amountPerMonth;
    }
    
    echo "<tr>";
    echo "<td style='unicode-bidi: embed; direction: rtl;'>" . $days_until_next_unpaid_month_formatted . "</td>";
    echo "<td>" . $payment_status . "</td>";
    if ($amountPerMonth === 0){
        echo "<td style='unicode-bidi: embed; direction: rtl;'>" . number_format($amountPerMonth) . "</td>";
    }else{
        echo "<td style='unicode-bidi: embed; direction: rtl;'>" . number_format($amountPerMonth) . " " . $currency . "</td>";
    }
    echo "<td>" . $currentMonthEnd->format('d/m/Y') . "</td>";
    echo "<td>" . $currentMonthStart->format('d/m/Y') . "</td>";
    echo "<td>".$translations['rent_of']." " . $groupedMonthsStr . "</td>";
    echo "</tr>";

    $start_date->modify('+' . $pay_frequency . ' month');
}


echo "<tr style = 'background-color: #faffde;'>";

if ($paid_landlord > 0){
    echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>" . number_format($paid_landlord) . " " . $currency . " (".$translations['not_paid_landlord'].") </td>";
} else {
    echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>(".$translations['all_rent_paid_to_landlord'].") </td>";
}

echo "<td colspan='3' style='unicode-bidi: embed; direction: rtl;'>".$translations['security_deposit'].": " . number_format($security_deposit) . " " . $currency . " (".$translations['received'].")</td>";
echo "</tr>";

echo "</table>";
             
/*echo '
<html>
        <head>
        <title>چاپ کردن</title>
        <link rel="stylesheet" href="https://www.regayshaqlawa.net/css/rentsystempaymentprintstyle.css">
        <meta charset="UTF-8">
        </head>
        

<body>
    
    

    
<div class="nav">
      <ul class="navbar">
      <li><a href="user_database.php">گەڕانەوە</a></li>
      <li><a href="#" onclick="window.print()">چاپ کردن</a></li>
      </ul>
</div>
    

<div class="contract_show">
<table>
<tbody>
    <tr>
        <td class="r_tenant_name" style="unicode-bidi: embed; direction: rtl;">ناوی کرێچی: <span>' . $tenant_name . '</span></td>
    </tr>
    <tr>
        <td class="r_tenant_code" style="unicode-bidi: embed; direction: rtl;">کۆد: <span>' . $tenant_code . '</span></td>
    </tr>
  </tbody>
</table>

     
</div> 

</body> 
        
        
      '*/;
    }
} else {
    echo $translations['no_tenant_registered'];
}
}

$conn->close();
?>
