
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

        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");

        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $query = "SELECT * FROM rent_system WHERE deleted = 0";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                $tenant_code = $row['tenant_code'];
                $pay_frequency = $row['pay_frequency'];
                $price = $row['price'];
                $paid = $row['paid'];
                $start_date_string = $row['start_date'];
                $end_date_string = $row['end_date'];
                


                $current_date = new DateTime(); // Get the current date
                $start_date = new DateTime($row['start_date']);
                $end_date = new DateTime($row['end_date']);
                $monthly_amount = floatval($row['price']);
                $paid_amount = floatval($row['paid']);
                $pay_frequency = intval($row['pay_frequency']); // Get the pay frequency
    
                $first_unpaid_days_remaining = null;

                $interval = $start_date->diff($end_date);
                $months = ($interval->y * 12) + $interval->m;
                $unpaid_total = 0;
                $remaining_current_month = 0;
                $b = 0;
                
                $from_date = $start_date->format('Y-m-d');
                $to_date = $end_date->format('Y-m-d');

                for ($i = 0; $i < $months; $i += $pay_frequency) {
                    $groupedMonths = range($i + 1, $i + $pay_frequency);
                    $groupedMonthsStr = implode(", ", $groupedMonths);
                    $currentMonthStart = clone $start_date;
                    $currentMonthEnd = clone $currentMonthStart;
                    $currentMonthEnd->modify("+$pay_frequency months");
                    
                    if ($currentMonthEnd > $end_date) {
                        $currentMonthEnd = $end_date;
                    }
                    
                    $currentMonthEnd->modify('-1 day'); // Adjust the end date
                    $amountPerMonth = $pay_frequency * $monthly_amount;
                    $payment_status = "";
                    $days_until_next_unpaid_month = 0;
                    $remaining_current_month = ($paid_amount % $amountPerMonth);
                    $remaining_current_month =  $amountPerMonth - $remaining_current_month;
                    $b += 1;
                    
                    
                    if ($paid_amount >= ($i / $pay_frequency + 1) * $amountPerMonth) {
                        $amountPerMonth = 0;
                        $payment_status = "Paid";
                        $days_until_next_unpaid_month = "";
                        $b = 0;
                        
                    } elseif ($current_date > $currentMonthStart && $current_date->format('d') >= $start_date->format('d')) {
                        $payment_status = "Payment Due";
                        $days_until_next_unpaid_month = -$current_date->diff($currentMonthStart)->days;
                        $days_until_next_unpaid_month_formatted = $days_until_next_unpaid_month;
                    } elseif ($paid_amount < ($i / $pay_frequency + 1) * $amountPerMonth) {
                        $days_until_next_unpaid_month = $current_date->diff($currentMonthStart)->days;
                        $days_until_next_unpaid_month_formatted = $days_until_next_unpaid_month;
                        
                        if ($amountPerMonth > 0 && $current_date > $start_date) {
                            $days_until_next_unpaid_month_formatted = "-" .$days_until_next_unpaid_month ;
                        }else{
                            $days_until_next_unpaid_month_formatted = $days_until_next_unpaid_month;
                        }
                    }
                    
                    if ($payment_status !== 'Paid' && $first_unpaid_days_remaining === null) {
                        $first_unpaid_days_remaining = $days_until_next_unpaid_month_formatted;
                    }
                    
                    if ($amountPerMonth > 0 && $b < 1) {
        $unpaid_total += $amountPerMonth;
    }
    
    if ($b > 0 && $b <= 1){
        $amountPerMonth = $remaining_current_month;
        $unpaid_total += $amountPerMonth;
        
        $from_date = $currentMonthStart->format('Y-m-d');
        $to_date = $currentMonthEnd->format('Y-m-d');
        
        
    }
    
    if ($b > 1){
        $unpaid_total += $amountPerMonth;
        
        
    }
                    
                    $start_date->modify('+' . $pay_frequency . ' month');
                }
                
                if ($monthly_amount * $months === $paid_amount){
                    $insert_query = "UPDATE rent_system SET days_remaining = '-' WHERE tenant_code = '$tenant_code'";
                    $insert_result = $conn->query($insert_query);
                } else {
                    $insert_query = "UPDATE rent_system SET days_remaining = '$first_unpaid_days_remaining' WHERE tenant_code = '$tenant_code'";
                    $insert_result = $conn->query($insert_query);
                }
                
                
                $insert_query = "UPDATE rent_system SET amount_remaining = '$remaining_current_month', from_date = '$from_date', to_date = '$to_date' WHERE tenant_code = '$tenant_code'";
                $insert_result = $conn->query($insert_query);
                
                
                if (!$insert_result) {
                   echo "Error updating days_remaining: " . $conn->error;
                }
                
                
            }
            

$conn->close();
    }
?>
