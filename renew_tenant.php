<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: user_database.php");
  exit();
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Retrieve the username from the form input
if (!isset($_POST['tenant_code'])) {
  header("Location: user_database.php");
  exit();
}
$tenant_code = $_POST['tenant_code'];

// Retrieve the form input values
$landlord_name = $_POST['landlord_name'];
$price = $_POST['price'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$tenant_phone_number = $_POST['tenant_phone_number'];

$updateQuery = "UPDATE rent_system SET";

// Check each field and add it to the update query if it's not empty
if (!empty($landlord_name)) {
  $updateQuery .= " landlord_name = '$landlord_name',";
}

if (!empty($price)) {
  $updateQuery .= " price = '$price',";
}

if (!empty($start_date)) {
  $updateQuery .= " start_date = '$start_date',";
  $updateQuery .= " paid = 0,";
}

if (!empty($end_date)) {
  $updateQuery .= " end_date = '$end_date',";
}

if (!empty($tenant_phone_number)) {
  $updateQuery .= " tenant_phone_number = '$tenant_phone_number',";
}




// Remove the trailing comma from the update query
$updateQuery = rtrim($updateQuery, ",");

// Add the WHERE clause to specify the user to update
$updateQuery .= " WHERE tenant_code = '$tenant_code'";


if ($conn->query($updateQuery) === TRUE) {
    
    require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $query = "SELECT * FROM rent_system WHERE deleted = 0 ORDER BY CAST(days_remaining AS SIGNED) ASC;";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
                $tenant_name = $row['tenant_name'];
                $tenant_phone_number = $row['tenant_phone_number'];
                $tenant_code = $row['tenant_code'];
                $landlord_name = $row['landlord_name'];
                $landlord_phone_number = $row['landlord_phone_number'];
                $location = $row['location'];
                $realestate_number = $row['realestate_number'];
                $pay_frequency = $row['pay_frequency'];
                $price = $row['price'];
                $paid = $row['paid'];
                $start_date_string = $row['start_date'];
                $end_date_string = $row['end_date'];
                $currency = $row['currency'];
                $sms = $row['sms'];
                $rowClass = ($sms == 1) ? 'sms-row' : '';

                $pay_frequency_formatted;

                if ($pay_frequency === '1') {
                    $pay_frequency_formatted = $translations['rent_1_month'];
                } elseif ($pay_frequency === '2') {
                    $pay_frequency_formatted = $translations['rent_2_month'];
                } elseif ($pay_frequency === '3') {
                    $pay_frequency_formatted = $translations['rent_3_month'];
                } elseif ($pay_frequency === '4') {
                    $pay_frequency_formatted = $translations['rent_4_month'];
                } elseif ($pay_frequency === '6') {
                    $pay_frequency_formatted = $translations['rent_6_month'];
                } elseif ($pay_frequency === '12') {
                    $pay_frequency_formatted = $translations['rent_1_year'];
                } else {
                    $pay_frequency_formatted = $translations['rent_2_year'];
                }

                if ($currency === 'usd') {
                    $currency = $translations['usd'];;
                } else {
                    $currency = $translations['iqd'];;
                }

                $current_date = new DateTime(); // Get the current date
                $start_date = new DateTime($row['start_date']);
                $end_date = new DateTime($row['end_date']);
                $monthly_amount = floatval($row['price']);
                $paid_amount = floatval($row['paid']);
                $pay_frequency = intval($row['pay_frequency']); // Get the pay frequency
    
                $first_unpaid_days_remaining = null;

                $interval = $start_date->diff($end_date);
                $months = ($interval->y * 12) + $interval->m;

                for ($i = 0; $i < $months; $i += $pay_frequency) {
                    $groupedMonths = range($i + 1, $i + $pay_frequency);
                    $groupedMonthsStr = implode(", ", $groupedMonths);
                    $currentMonthStart = clone $start_date;
                    $currentMonthEnd = clone $currentMonthStart;
                    $currentMonthEnd->modify('+1 month');
                    
                    if ($currentMonthEnd > $end_date) {
                        $currentMonthEnd = $end_date;
                    }
                    
                    $currentMonthEnd->modify('-1 day'); // Adjust the end date
                    $amountPerMonth = $pay_frequency * $monthly_amount;
                    $payment_status = "";
                    $days_until_next_unpaid_month = 0;
                    
                    
                    if ($paid_amount >= ($i / $pay_frequency + 1) * $amountPerMonth) {
                        $amountPerMonth = 0;
                        $payment_status = "Paid";
                        $days_until_next_unpaid_month = "";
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
                    
                    $start_date->modify('+' . $pay_frequency . ' month');
                }
                
                if ($monthly_amount * $months === $paid_amount){
                    $insert_query = "UPDATE rent_system SET days_remaining = '-' WHERE tenant_code = '$tenant_code'";
                    $insert_result = $conn->query($insert_query);
                } else {
                    $insert_query = "UPDATE rent_system SET days_remaining = '$first_unpaid_days_remaining' WHERE tenant_code = '$tenant_code'";
                    $insert_result = $conn->query($insert_query);
                }
                
                if (!$insert_result) {
                   echo "Error updating days_remaining: " . $conn->error;
                }
                
                $first_unpaid_days_remaining = $row['days_remaining'];
                
                if (0 < $first_unpaid_days_remaining && $first_unpaid_days_remaining < 5) {
                    $first_unpaid_days_remaining = "<span style='color: #14b33e;'>" . $first_unpaid_days_remaining . "</span>";
                } elseif ($first_unpaid_days_remaining <= 0) {
                    $first_unpaid_days_remaining = "<span style='color: red;'>" . $first_unpaid_days_remaining . "</span>";
                }
            }
            
            
            $sql = "SELECT * FROM rent_system";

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
};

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
        $from_date = $currentMonthStart->format('Y-m-d');
        $to_date = $currentMonthEnd->format('Y-m-d');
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
    
    $insert_query = "UPDATE rent_system SET amount_remaining = '$remaining_current_month', from_date = '$from_date', to_date = '$to_date' WHERE tenant_code = '$tenant_code'";
    $insert_result = $conn->query($insert_query);

    $start_date->modify('+' . $pay_frequency . ' month');
}

             
;
    }
} else {
    echo $translations['no_tenant_registered'];
}

$conn->close();

            header("Location: rent_system_search.php");
            exit();
    }
    
    
    
  header("Location: rent_system_search.php");
  exit();
} else {
  // Error occurred during update, handle the error
  echo "Error updating record: " . $conn->error;
}


// Close the database connection
$conn->close();
?>
