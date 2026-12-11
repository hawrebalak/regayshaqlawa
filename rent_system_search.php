<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
    header("Location: user_database.php");
    exit();
}

$branch = $_SESSION['branch'];

require_once('special/database_connection.php');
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

$tenant_name_query = "SELECT DISTINCT tenant_name FROM rent_system WHERE branch = '$branch' AND (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $tenant_name_query);
$tenant_names = array();
while ($row = mysqli_fetch_assoc($result)) {
    $tenant_names[] = $row['tenant_name'];
}

?>

<!DOCTYPE html>
<html dir = 'rtl'>

<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>

</head>

<body>

    <div class="search_container">
        <form method="POST" action="">
            <table class="seach_table">
                <tr class="search_table_input">
                    <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                    <td class="tenant_name" colspan='2'><?php echo $translations['tenant_name_one']; ?><br>
                    <input type="text" name="tenant_name" id="tenant_name" autocomplete="off" list="tenant_name_list" placeholder="<?php echo $translations['tenant_name_one']; ?>">
                    <datalist id="tenant_name_list">
                        <?php
                        foreach ($tenant_names as $tenant_name): ?>
                        <option value="<?php echo $tenant_name; ?>"><?php echo $tenant_name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                    <td><a class = 'back_button' href="user_database.php"><?php echo $translations['back']; ?></a></td>
                </tr>
            </table>
        </form>
    </div>

    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['tenant_code']) || !empty($_POST['tenant_name'])) {
        // Retrieve the search parameters
        $tenant_code = $_POST['tenant_code'];
        $tenant_name = $_POST['tenant_name'];
        $branch = $_SESSION['branch'];

        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM rent_system WHERE branch = '$branch' AND deleted = 0";

        if (!empty($tenant_code)) {
            $query .= " AND tenant_code = '$tenant_code'";
        }

        if (!empty($tenant_name)) {
            $query .= " AND tenant_name LIKE '$tenant_name%'";
        }

        $query .= " ORDER BY CAST(days_remaining AS SIGNED) ASC";

        $result = $conn->query($query);

        // Display the results if any rows are found
        if ($result->num_rows > 0) {
            echo "<div class='search_table_result'>";
            echo "<table id='rent_table'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['tenant_info']."</th>";
            echo "<th>".$translations['rent_due_sms']."</th>";
            if ($_SESSION['tenant_renew'] === 1) {
                echo "<th>".$translations['change']."</th>";
            }
            echo "<th>".$translations['rent_due_date']."</th>";
            
            if ($_SESSION['rent_system_delete'] === 1) {
            echo "<th>".$translations['delete']."</th>";
            }
            echo "<th></th>";
            echo "<th></th>";
            
            echo "<th>".$translations['tenant_name_one']."</th>";
            echo "<th>".$translations['monthly_rent']."</th>";
            echo "<th>".$translations['tenant_phone_number']."</th>";
            
            echo "<th>".$translations['landlord_name_one']."</th>";
            echo "<th>".$translations['landlord_phone_number']."</th>";
            echo "<th>".$translations['location']."</th>";
            echo "<th>".$translations['realestate_number']."</th>";
            echo "<th>".$translations['pay_frequency']."</th>";
            
            echo "<th>".$translations['rent_start_date']."</th>";
            echo "<th>".$translations['rent_end_date']."</th>";
            
            
            
            
            
            
            
            echo "</tr>";
            echo "</thead>";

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
                $username= $row['username'];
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
                
                echo "<tr>";
                $contract_interval = $current_date->diff($end_date);
                
                if ($contract_interval->days <= 15) {
                    echo "<td><div class='button-container'></button><a class='print_button_red' href='rent_system_payment_print.php?tenant_code=$tenant_code'>".$translations['rent_schedule']."</a></div></td>";
                } else {
                    echo "<td><div class='button-container'></button><a class='print_button' href='rent_system_payment_print.php?tenant_code=$tenant_code'>".$translations['rent_schedule']."</a></div></td>";
                }
                
                $toggleIcon = ($sms == 1) ? 'fa-toggle-on' : 'fa-toggle-off'; // Set the appropriate icon
                $toggleClass = ($sms == 1) ? 'toggle-on' : 'toggle-off'; // Set the appropriate class
                echo "<td><button class='sms_button $toggleClass' type='button' onclick='updateSmsRow(\"$tenant_code\")'><i class='fa $toggleIcon'></i></button></td>";


                if ($_SESSION['tenant_renew'] === 1) {
                    echo "<td><a class='edit_button' href='rent_system_renew_tenant.php?tenant_code=$tenant_code'><i class='fa fa-pencil'></i></a></td>";
                }

                echo "<td style='unicode-bidi: embed; direction: rtl;'> <span style='unicode-bidi: embed; direction: ltr;'>($first_unpaid_days_remaining)</span> ".$translations['day']."</td>";

                                
                if ($_SESSION['rent_system_delete'] === 1 && $_SESSION['username'] === $username) {
                    echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$tenant_code\")'><i class='fa fa-trash-o'></i></button></td>";
                } else {
                    echo "<td></td>";
                }
                
                echo "<td><div class='button-container'></button><a class='print_button_green' href='receive_receipt.php?tenant_code=$tenant_code&from_receive_receipt'>".$translations['receive']."</a></div></td>";
                echo "<td><div class='button-container'></button><a class='print_button_green' href='give_receipt.php?tenant_code=$tenant_code&from_give_receipt'>".$translations['give']."</a></div></td>";

                echo "<td>$tenant_name</td>";
                echo "<td style='unicode-bidi: embed; direction: rtl;'> " . number_format($price) . " $currency</td>";
                
                
                echo "<td>$tenant_phone_number</td>";
                
                echo "<td>$landlord_name</td>";
                echo "<td>$landlord_phone_number</td>";
                echo "<td>$location</td>";
                echo "<td>$realestate_number</td>";
                echo "<td>$pay_frequency_formatted</td>";
                
                echo "<td>$start_date_string</td>";
                echo "<td>$end_date_string</td>";
echo "</tr>";
            }
            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_tenant_name_found']."</p>";
        }
    } else {
        $branch = $_SESSION['branch'];

        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $query = "SELECT * FROM rent_system WHERE branch = '$branch' AND deleted = 0 ORDER BY CAST(days_remaining AS SIGNED) ASC;";

        $result = $conn->query($query);

        if ($result->num_rows > 0) {
            echo "<div class='search_table_result'>";
            echo "<table id='rent_table'>";
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['tenant_info']."</th>";
            echo "<th>".$translations['rent_due_sms']."</th>";
            if ($_SESSION['tenant_renew'] === 1) {
                echo "<th>".$translations['change']."</th>";
            }
            echo "<th>".$translations['rent_due_date']."</th>";
            
            if ($_SESSION['rent_system_delete'] === 1) {
            echo "<th>".$translations['delete']."</th>";
            }
            echo "<th></th>";
            echo "<th></th>";
            
            echo "<th>".$translations['tenant_name_one']."</th>";
            echo "<th>".$translations['monthly_rent']."</th>";
            echo "<th>".$translations['tenant_phone_number']."</th>";
            
            echo "<th>".$translations['landlord_name_one']."</th>";
            echo "<th>".$translations['landlord_phone_number']."</th>";
            echo "<th>".$translations['location']."</th>";
            echo "<th>".$translations['realestate_number']."</th>";
            echo "<th>".$translations['pay_frequency']."</th>";
            
            echo "<th>".$translations['rent_start_date']."</th>";
            echo "<th>".$translations['rent_end_date']."</th>";
            
            
            
            
            
            
            
            echo "</tr>";
            echo "</thead>";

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
                $username= $row['username'];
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
                
                echo "<tr>";
                $contract_interval = $current_date->diff($end_date);
                
                if ($contract_interval->days <= 15) {
                    echo "<td><div class='button-container'></button><a class='print_button_red' href='rent_system_payment_print.php?tenant_code=$tenant_code'>".$translations['rent_schedule']."</a></div></td>";
                } else {
                    echo "<td><div class='button-container'></button><a class='print_button' href='rent_system_payment_print.php?tenant_code=$tenant_code'>".$translations['rent_schedule']."</a></div></td>";
                }
                
                $toggleIcon = ($sms == 1) ? 'fa-toggle-on' : 'fa-toggle-off'; // Set the appropriate icon
                $toggleClass = ($sms == 1) ? 'toggle-on' : 'toggle-off'; // Set the appropriate class
                echo "<td><button class='sms_button $toggleClass' type='button' onclick='updateSmsRow(\"$tenant_code\")'><i class='fa $toggleIcon'></i></button></td>";


                if ($_SESSION['tenant_renew'] === 1) {
                    echo "<td><a class='edit_button' href='rent_system_renew_tenant.php?tenant_code=$tenant_code'><i class='fa fa-pencil'></i></a></td>";
                }

                echo "<td style='unicode-bidi: embed; direction: rtl;'> <span style='unicode-bidi: embed; direction: ltr;'>($first_unpaid_days_remaining)</span> ".$translations['day']."</td>";

                                
                if ($_SESSION['rent_system_delete'] === 1 && $_SESSION['username'] === $username) {
                    echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$tenant_code\")'><i class='fa fa-trash-o'></i></button></td>";
                } else {
                    echo "<td></td>";
                }
                
                echo "<td><div class='button-container'></button><a class='print_button_green' href='receive_receipt.php?tenant_code=$tenant_code&from_receive_receipt'>".$translations['receive']."</a></div></td>";
                echo "<td><div class='button-container'></button><a class='print_button_green' href='give_receipt.php?tenant_code=$tenant_code&from_give_receipt'>".$translations['give']."</a></div></td>";

                echo "<td>$tenant_name</td>";
                echo "<td style='unicode-bidi: embed; direction: rtl;'> " . number_format($price) . " $currency</td>";
                
                
                echo "<td>$tenant_phone_number</td>";
                
                echo "<td>$landlord_name</td>";
                echo "<td>$landlord_phone_number</td>";
                echo "<td>$location</td>";
                echo "<td>$realestate_number</td>";
                echo "<td>$pay_frequency_formatted</td>";
                
                echo "<td>$start_date_string</td>";
                echo "<td>$end_date_string</td>";
echo "</tr>";
            }
            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_tenant_registered']."</p>";
        }
    }
    ?>

</body>

<script>

    function updateDeleted(tenant_code) {
        if (confirm('<?php echo $translations['are_you_sure_to_delete_tenant']; ?>')) {
            // Create an XMLHttpRequest object
            var xhr = new XMLHttpRequest();
            xhr.onreadystatechange = function () {
                if (xhr.readyState === XMLHttpRequest.DONE) {
                    if (xhr.status === 200) {
                        // Row deleted successfully, reload the page or perform any other action
                        location.reload();
                    } else {
                        // Handle error
                        console.error('Delete request failed.');
                    }
                }
            };

            // Send a POST request to the PHP script
            xhr.open('POST', 'update_deleted_tenant.php');
            xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
            xhr.send('tenant_code=' + encodeURIComponent(tenant_code));
        }
    }
    
    function updateSmsRow(tenant_code) {
        var xhr = new XMLHttpRequest();
        var url = 'update_rent_system_sms.php';
        var params = 'tenant_code=' + tenant_code;

        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                console.log(xhr.responseText);
                location.reload();
            }
        };
        xhr.send(params);
    }

</script>

</html>