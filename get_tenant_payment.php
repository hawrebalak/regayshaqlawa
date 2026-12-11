<?php

session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}
$tenant_code = $_GET['query'];

// Replace with your database connection details
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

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
    
    if ($days_until_next_unpaid_month < 5) {
        $days_until_next_unpaid_month_formatted = "<span style='color: red;'>" . $days_until_next_unpaid_month . "</span>";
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

    }
} else {
    echo $translations['no_tenant_registered'];
}

$conn->close();


    if ($currency === 'iqd'){
        $currency = $translations['iqd'];
    }else{
        $currency = $translations['usd'];
    }
    
    $totalprice = $unpaid_total;
    


    header('Content-Type: application/json');
    echo json_encode(['price' => $totalprice]);

?>
