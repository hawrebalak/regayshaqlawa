<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}
?>





<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// update_deleted.php

if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // Database credentials
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Update the 'deleted' column in the database
    $sql = "UPDATE receipt SET deleted = 1 WHERE id = '$id'";

    if ($conn->query($sql) === TRUE) {

        echo "Record updated successfully";
        
        $checkRentTypeSql = "SELECT type, receipt_case,  amount_usd, amount_iqd, tenant_code FROM receipt WHERE id = '$id'";
        $result = $conn->query($checkRentTypeSql);
        
        if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if ($row['type'] === 'rent' && $row['receipt_case'] === 'receive') {
            
            
            $tenantCode = $row['tenant_code'];
            $amount = ($row['amount_usd'] != 0) ? $row['amount_usd'] : $row['amount_iqd'];

            $deductRentSql = "UPDATE rent_system SET paid = paid - $amount, paid_landlord = paid_landlord - $amount WHERE tenant_code = '$tenantCode'";

            if ($conn->query($deductRentSql) === TRUE) {
                echo "Rent amount deducted successfully";
            } else {
                echo "Error deducting rent amount: " . $conn->error;
            }
            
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
    }
        }
        
    }
    
    } else {
        // Optional: Output an error message or handle the error
        echo "Error updating record: " . $conn->error;
    }

    // Close the database connection
    $conn->close();
}
?>
