<?php
session_start();
ob_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];
?>

<?php


if(!empty($_POST)) {
    
  require_once('special/database_connection.php');
  $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
  mysqli_set_charset($conn, "utf8");
  // Check connection
  if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
  }

  $sql = "";
  $username = $conn->real_escape_string($_SESSION['username']);
  $username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
  $branch = $conn->real_escape_string($_SESSION['branch']);
  $phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
  $date = $_SESSION['date'] = date('Y-m-d');
  $time = date('H:i:s');
  $year = date("Y");
  $name = $conn->real_escape_string($_POST['name']);
  $tenant_code = $conn->real_escape_string($_POST['tenant_code']);
  $type = $conn->real_escape_string($_POST['type']);
  $amount = $conn->real_escape_string($_POST['amount']);
  $amount = str_replace(',', '', $amount);
  $cause = $conn->real_escape_string($_POST['cause']);
  $note = $conn->real_escape_string($_POST['note']);
  $custom_text = $conn->real_escape_string($_POST['custom_text']);
  $receipt_case = 'receive';
  $late_fine_amount = $conn->real_escape_string($_POST['late_fine_amount']);

  $currencyType = $_POST['usd_iqd'];
  
  if ($currencyType === 'usd'){
      $amount_iqd = '';
      $amount_usd = $amount;
  } elseif ($currencyType === 'iqd' && $type === 'commission') {
      $amount_iqd = '';
      $amount_usd = $amount / $custom_text;
      $usd_rate = $custom_text;
  } else {
      $amount_iqd = $amount;
      $amount_usd = '';
  }
  
  
  
  if ($type === 'rent'){
    $rentSystemSql = "UPDATE rent_system SET paid = paid + '$amount' WHERE tenant_code = '$tenant_code'";
    if ($conn->query($rentSystemSql) === TRUE) {
        if ($conn->affected_rows > 0) {
            
        $updateLandlordDatesQuery = "SELECT paid_landlord FROM rent_system WHERE tenant_code = '$tenant_code'";
        $paidLandlordResult = $conn->query($updateLandlordDatesQuery);
        
        if ($paidLandlordResult->num_rows > 0) {
            $row = $paidLandlordResult->fetch_assoc();
            
            if ($row['paid_landlord'] > 0) {
            $updateLandlordDatesQuery = "UPDATE rent_system SET to_date_landlord = to_date, paid_landlord = paid_landlord + '$amount' WHERE tenant_code = '$tenant_code'";
            $updateLandlordDatesResult = $conn->query($updateLandlordDatesQuery);
                
            } else {
                $updateLandlordDatesQuery = "UPDATE rent_system SET from_date_landlord = from_date, to_date_landlord = to_date, paid_landlord = paid_landlord + '$amount' WHERE tenant_code = '$tenant_code'";
                $updateLandlordDatesResult = $conn->query($updateLandlordDatesQuery);
            }
        }
            
            $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
      $lastRecordResult = $conn->query($lastRecordYearQuery);
      if ($lastRecordResult->num_rows > 0) {
          $lastRecord = $lastRecordResult->fetch_assoc();
          if ($lastRecord['year'] == $year) {
        // Increment the last contract_number by 1
        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
          } else {
        // If the year has changed, start the contract number from 1
        $newReceiptNumber = 1;
          }
      } else {
    // If no records for the current year, start with contract number 1
    $newReceiptNumber = 1;
      }
            $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, tenant_code, year, receipt_number, late_fine_amount)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$tenant_code', '$year', '$newReceiptNumber', '$late_fine_amount')";
                    
                    
                    
        } else {
        echo"<html>
        <head>
        <title>Error</title>
        <link rel='stylesheet' href='css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='receive_receipt.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'> ".$translations['no_tenant_found']." <br>".$translations['add_tenant_first']."</p>";
        }
    } else {
    echo "Error updating rent_system: " . $conn->error;
    }
  } elseif ($type === 'security_deposit'){
      
    $rentSystemSql = "UPDATE rent_system SET security_deposit = '$amount' WHERE tenant_code = '$tenant_code'";
    if ($conn->query($rentSystemSql) === TRUE) {
        if ($conn->affected_rows > 0) {
            
            $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
      $lastRecordResult = $conn->query($lastRecordYearQuery);
      if ($lastRecordResult->num_rows > 0) {
          $lastRecord = $lastRecordResult->fetch_assoc();
          if ($lastRecord['year'] == $year) {
        // Increment the last contract_number by 1
        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
          } else {
        // If the year has changed, start the contract number from 1
        $newReceiptNumber = 1;
          }
      } else {
    // If no records for the current year, start with contract number 1
    $newReceiptNumber = 1;
      }
            $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, tenant_code, year, receipt_number, late_fine_amount)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$tenant_code', '$year', '$newReceiptNumber', '$late_fine_amount')";
                    
                    
                    
        } else {
        echo"<html>
        <head>
        <title>Error</title>
        <link rel='stylesheet' href='css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
         <div class='nav'>
              <ul class='navbar'>
              <li><a href='receive_receipt.php'>".$translations['back']."</a></li>
              </ul>
         </div>
         <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'> ".$translations['no_tenant_found']." <br>".$translations['add_tenant_first']."</p>";
        }
    } else {
    echo "Error updating rent_system: " . $conn->error;
    }
  } else {
      
      $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
      $lastRecordResult = $conn->query($lastRecordYearQuery);
      if ($lastRecordResult->num_rows > 0) {
          $lastRecord = $lastRecordResult->fetch_assoc();
          if ($lastRecord['year'] == $year) {
        // Increment the last contract_number by 1
        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
          } else {
        // If the year has changed, start the contract number from 1
        $newReceiptNumber = 1;
          }
      } else {
    // If no records for the current year, start with contract number 1
    $newReceiptNumber = 1;
      }
      $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, usd_rate, year, receipt_number, tenant_code)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$usd_rate', '$year', '$newReceiptNumber', '$tenant_code')";
  }
  
          
          
$result = $conn->query($sql);

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


$query = "SELECT * FROM rent_system WHERE deleted = 0 AND tenant_code = '$tenant_code'";
$result = $conn->query($query);

        if ($result->num_rows > 0) {

            while ($row = $result->fetch_assoc()) {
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

header("Location: receive_receipt_print.php");
exit();
        
        
}
?>