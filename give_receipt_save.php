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
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $username = $conn->real_escape_string($_SESSION['username']);
    $username_kurdish = $conn->real_escape_string($_SESSION['username_kurdish']);
    $branch = $conn->real_escape_string($_SESSION['branch']);
    $phone_number = $conn->real_escape_string($_SESSION['contractor_phone_number']);
    $time = date('H:i:s');
    $year = date("Y");
    $name = $conn->real_escape_string($_POST['name']);
    $amount = $conn->real_escape_string($_POST['amount']);
    $amount = str_replace(',', '', $amount);
    $usd_rate = $conn->real_escape_string($_POST['custom_text']);
    $cause = $conn->real_escape_string($_POST['cause']);
    $note = $conn->real_escape_string($_POST['note']);
    $custom_text = $conn->real_escape_string($_POST['custom_text']);
    $receipt_case = 'give';
    $tenant_code = $conn->real_escape_string($_POST['tenant_code']);
    
    if ($_POST['type'] === 'expenses'){
        $date = $_POST['date'];
    } else {
        $date = $_SESSION['date'] = date('Y-m-d');
    }
  
    if ($_POST['type'] === 'sell') {
        $type = 'sell';
    } elseif ($_POST['type'] === 'rent') {
        $type = 'rent';
    } elseif ($_POST['type'] === 'other') {
        $type = 'other';
    } elseif ($_POST['type'] === 'expenses') {
        $type = 'expenses';
    } elseif ($_POST['type'] === 'security_deposit') {
        $type = 'security_deposit';
    } else {
        $type = 'N/A';
    }

  
    $currencyType = $_POST['usd_iqd'];
  
    if ($currencyType === 'usd'){
        $amount_iqd = '';
        $amount_usd = $amount;
    } elseif ($currencyType === 'iqd' && $type === 'expenses') {
        $amount_iqd = '';
        $amount_usd = $amount / $custom_text;
        $usd_rate = $custom_text;
    } else {
        $amount_iqd = $amount;
        $amount_usd = '';
    }
  
    if ($type === 'rent'){
        $rentSystemSql = "UPDATE receipt SET archive = '1' WHERE tenant_code = '$tenant_code' AND deleted = 0 AND type = 'rent'";
        
        if ($conn->query($rentSystemSql) === TRUE) {
            
            if ($conn->affected_rows > 0) {
                $updateLandlordDatesQuery = "UPDATE rent_system SET from_date_landlord = from_date, to_date_landlord = to_date, paid_landlord = paid_landlord - '$amount' WHERE tenant_code = '$tenant_code'";
                $updateLandlordDatesResult = $conn->query($updateLandlordDatesQuery);
                $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
                $lastRecordResult = $conn->query($lastRecordYearQuery);
               
                if ($lastRecordResult->num_rows > 0) {
                    $lastRecord = $lastRecordResult->fetch_assoc();
                    
                    if ($lastRecord['year'] == $year) {
                        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
                    } else {
                        $newReceiptNumber = 1;
                    }
                } else {
                    $newReceiptNumber = 1;
                }
                $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, tenant_code, year, receipt_number, archive)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$tenant_code', '$year', '$newReceiptNumber', '1')";
                    if ($conn->query($sql) === TRUE) {
                        header("Location: give_receipt_print.php");
                        exit(); 
                    } else {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                    }
                    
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
              <li><a href='give_receipt.php'>".$translations['back']."</a></li>
              </ul>
            </div>
            <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['no_rent_received_from_this_tenant']."</p>";
            }
        } else {
            echo "Error updating rent_system: " . $conn->error;
        }
    }elseif ($type === 'security_deposit' && $_SESSION['username'] !== 'admin'){
        $rentSystemSql = "UPDATE receipt SET archive = '1' WHERE tenant_code = '$tenant_code' AND deleted = 0 AND type = 'security_deposit' AND transfer = 0";
        
        if ($conn->query($rentSystemSql) === TRUE) {
            
            if ($conn->affected_rows > 0) {
                
                $updateLandlordDatesQuery = "UPDATE rent_system SET security_deposit = security_deposit - '$amount' WHERE tenant_code = '$tenant_code'";
                $updateLandlordDatesResult = $conn->query($updateLandlordDatesQuery);
                $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
                $lastRecordResult = $conn->query($lastRecordYearQuery);
                
                if ($lastRecordResult->num_rows > 0) {
                    $lastRecord = $lastRecordResult->fetch_assoc();
                    
                    if ($lastRecord['year'] == $year) {
                        $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
                    } else {
                        $newReceiptNumber = 1;
                    }
                } else {
                    
                    $newReceiptNumber = 1;
                }
                
                $sql = "INSERT INTO receipt (
                    username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, tenant_code, year, receipt_number, archive)
                    VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$tenant_code', '$year', '$newReceiptNumber', '1')";
                    
                    if ($conn->query($sql) === TRUE) {
                        header("Location: give_receipt_print.php");
                        exit(); 
                    } else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                            
                    }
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
              <li><a href='give_receipt.php'>".$translations['back']."</a></li>
              </ul>
            </div>
            <p class = 'error_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['security_deposit_is_in_admin_vault']."</p>";
            }
        } else {
            echo "Error updating rent_system: " . $conn->error;
        }
        
    } elseif ($type === 'security_deposit' && $_SESSION['username'] === 'admin'){
        $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
        $lastRecordResult = $conn->query($lastRecordYearQuery);
        if ($lastRecordResult->num_rows > 0) {
            $lastRecord = $lastRecordResult->fetch_assoc();
            
            if ($lastRecord['year'] == $year) {
                $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
            } else {
                $newReceiptNumber = 1;
            }
        } else {
            $newReceiptNumber = 1;
        }
        
        $sql = "INSERT INTO receipt (
                username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_iqd, amount_usd, tenant_code, year, receipt_number, transfer)
                VALUES (
                    '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_iqd', '$amount_usd', '$tenant_code', '$year', '$newReceiptNumber', '1')";
                    if ($conn->query($sql) === TRUE) {
                        header("Location: give_receipt_print.php");
                        exit(); 
                    } else {
                            echo "Error: " . $sql . "<br>" . $conn->error;
                    }
    } else {
        $lastRecordYearQuery = "SELECT year, MAX(id) AS last_id, MAX(receipt_number) AS last_receipt_number FROM receipt WHERE year = '$year'";
        $lastRecordResult = $conn->query($lastRecordYearQuery);
        if ($lastRecordResult->num_rows > 0) {
            $lastRecord = $lastRecordResult->fetch_assoc();
            
            if ($lastRecord['year'] == $year) {
                $newReceiptNumber = $lastRecord['last_receipt_number'] + 1;
            } else {
                $newReceiptNumber = 1;
            }
        } else {
            $newReceiptNumber = 1;
        }
        
        if($_SESSION['username'] == 'admin'){
            $transfer = '1';
        } else {
            $transfer = 0;
        }
        
        $sql = "INSERT INTO receipt (
                username, username_kurdish, branch, phone_number, date, time, name, cause, note, receipt_case, type, amount_usd, amount_iqd, usd_rate, year, receipt_number, transfer)
                VALUES (
                '$username', '$username_kurdish', '$branch', '$phone_number', '$date', '$time', '$name', '$cause', '$note', '$receipt_case', '$type', '$amount_usd', '$amount_iqd', '$custom_text', '$year', '$newReceiptNumber', $transfer)";
                
                echo "Error: " . $sql . "<br>" . $conn->error;
                
                if ($conn->query($sql) === TRUE) {
                    
                    header("Location: give_receipt_print.php");
                    exit();
                } else {
                    echo "Error: " . $sql . "<br>" . $conn->error;
                }
    }

$conn->close();
}
?>