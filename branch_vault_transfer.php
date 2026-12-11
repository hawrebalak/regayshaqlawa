<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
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

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}

if (!isset($_SESSION['current_year'])) {
    // If not, store the current year in the session
    $_SESSION['current_year'] = date('Y');
}

if (!isset($_SESSION['current_month'])) {
    // If not, store the current month in the session
    $_SESSION['current_month'] = date('m');
}

if (!isset($_SESSION['selected_type'])) {
    // If not, store the current month in the session
    $_SESSION['selected_type'] = 'all';
}

if (!isset($_SESSION['current_branch'])) {
    // If not, store the current branch in the session
    $_SESSION['current_branch'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_month = isset($_POST['month']) ? $_POST['month'] : '';
    $selected_year = isset($_POST['year']) ? $_POST['year'] : '';
    $selected_branch = isset($_POST['branch_name']) ? $_POST['branch_name'] : '';
    $selected_type = isset($_POST['type']) ? $_POST['type'] : '';

    
    $_SESSION['selected_month'] = $selected_month;
    $_SESSION['selected_year'] = $selected_year;
    $_SESSION['selected_branch'] = $selected_branch;
    $_SESSION['selected_type'] = $selected_type;
} else {
    $selected_month = isset($_SESSION['selected_month']) ? $_SESSION['current_month'] : '';
    $selected_year = isset($_SESSION['selected_year']) ? $_SESSION['current_year'] : '';
    $selected_branch = isset($_SESSION['selected_branch']) ? $_SESSION['current_branch'] : '';
    $selected_type = isset($_SESSION['selected_type']) ? $_SESSION['selected_type'] : '';
}
mysqli_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['money_transfer']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/vault_search_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
                    </select>
                </td>
                <td class="type"><?php echo $translations['type_vault']; ?><br>
                    <select name="type" id="type">
                        <option value="all" <?php echo ($selected_type === 'all') ? 'selected' : ''; ?>><?php echo $translations['vault_all']; ?></option>
                        <option value="sell" <?php echo ($selected_type === 'sell') ? 'selected' : ''; ?>><?php echo $translations['vault_sell']; ?></option>
                        <option value="rent" <?php echo ($selected_type === 'rent') ? 'selected' : ''; ?>><?php echo $translations['vault_rent']; ?></option>
                        <option value="commission" <?php echo ($selected_type === 'commission') ? 'selected' : ''; ?>><?php echo $translations['vault_commission']; ?></option>
                        <option value="security_deposit" <?php echo ($selected_type === 'security_deposit') ? 'selected' : ''; ?>><?php echo $translations['vault_security_deposit']; ?></option>
                        <option value="expenses" <?php echo ($selected_type === 'expenses') ? 'selected' : ''; ?>><?php echo $translations['vault_expenses']; ?></option>
                        <option value="other" <?php echo ($selected_type === 'other') ? 'selected' : ''; ?>><?php echo $translations['vault_other']; ?></option>
                    </select>
                </td>
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
            </tr>
        </table>
    </form>
</div>

<?php

    $branch = $_SESSION['selected_branch'];
    $type = $_SESSION['selected_type'];

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM receipt WHERE (transfer = 0) AND (deleted = 0)";
    
    if (!empty($branch)) {
        $query .= " AND branch LIKE '$branch%'";
    }
    
    if ($type !== 'all') {
        $query .= " AND type = '$type'";
    }
    
    $query .= " ORDER BY id DESC";
    
    $result = $conn->query($query);

        echo "<div class='user_search_table_result'>";
        echo "<table>";
        if($selected_type === 'all'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['transfer']."</th>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['amount_iqd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['name']." ".$translations['or']." <br>".$translations['expenses_receipt_number']."</th>";
            echo "<th>".$translations['receipt_receiver_name_one']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'sell'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['amount_iqd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['receipt_receiver_name_one']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'rent'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['amount_iqd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['receipt_receiver_name_one']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'commission'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['transfer']."</th>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'security_deposit'){
            echo "<thead>";
            echo "<tr>";
            echo "<th></th>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['amount_iqd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'expenses'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['transfer']."</th>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['name']." ".$translations['or']." <br>".$translations['expenses_receipt_number']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        } elseif ($selected_type === 'other'){
            echo "<thead>";
            echo "<tr>";
            echo "<th>".$translations['amount_usd']."</th>";
            echo "<th>".$translations['amount_iqd']."</th>";
            echo "<th>".$translations['receipt_cause']."</th>";
            echo "<th>".$translations['type_vault']."</th>";
            echo "<th>".$translations['receipt_receiver_name_one']."</th>";
            echo "<th>".$translations['receipt_giver_name_one']."</th>";
            echo "<th>".$translations['date']."</th>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['receipt_number']."</th>";
            echo "</tr>";
            echo "</thead>";
        }
        
        
        $totalsQueryReceive = "SELECT 
        SUM(amount_usd) AS total_amount_USD_receive,
        SUM(amount_iqd) AS total_amount_IQD_receive,
        SUM(CASE WHEN type = 'sell' THEN amount_usd ELSE 0 END) AS total_sell_USD_receive,
        SUM(CASE WHEN type = 'sell' THEN amount_iqd ELSE 0 END) AS total_sell_IQD_receive,
        SUM(CASE WHEN type = 'security_deposit' THEN amount_usd ELSE 0 END) AS total_security_deposit_USD_receive,
        SUM(CASE WHEN type = 'security_deposit' THEN amount_iqd ELSE 0 END) AS total_security_deposit_IQD_receive,
        SUM(CASE WHEN type = 'other' THEN amount_usd ELSE 0 END) AS total_other_USD_receive,
        SUM(CASE WHEN type = 'other' THEN amount_iqd ELSE 0 END) AS total_other_IQD_receive,
        SUM(CASE WHEN type = 'commission' THEN amount_usd ELSE 0 END) AS total_commission_USD_receive,
        SUM(CASE WHEN type = 'rent' THEN amount_usd ELSE 0 END) AS total_rent_USD_receive,
        SUM(CASE WHEN type = 'rent' THEN amount_iqd ELSE 0 END) AS total_rent_IQD_receive,
        SUM(CASE WHEN type = 'expenses' THEN amount_usd ELSE 0 END) AS total_expenses_USD_receive
        FROM receipt
        WHERE (transfer = 0) AND (deleted = 0 OR deleted IS NULL) AND branch = '$branch' AND receipt_case = 'receive'";

        $totalsQueryGive = "SELECT 
        SUM(amount_usd) AS total_amount_USD_give,
        SUM(amount_iqd) AS total_amount_IQD_give,
        SUM(CASE WHEN type = 'sell' THEN amount_usd ELSE 0 END) AS total_sell_USD_give,
        SUM(CASE WHEN type = 'sell' THEN amount_iqd ELSE 0 END) AS total_sell_IQD_give,
        SUM(CASE WHEN type = 'security_deposit' THEN amount_usd ELSE 0 END) AS total_security_deposit_USD_give,
        SUM(CASE WHEN type = 'security_deposit' THEN amount_iqd ELSE 0 END) AS total_security_deposit_IQD_give,
        SUM(CASE WHEN type = 'other' THEN amount_usd ELSE 0 END) AS total_other_USD_give,
        SUM(CASE WHEN type = 'other' THEN amount_iqd ELSE 0 END) AS total_other_IQD_give,
        SUM(CASE WHEN type = 'commission' THEN amount_usd ELSE 0 END) AS total_commission_USD_give,
        SUM(CASE WHEN type = 'rent' THEN amount_usd ELSE 0 END) AS total_rent_USD_give,
        SUM(CASE WHEN type = 'rent' THEN amount_iqd ELSE 0 END) AS total_rent_IQD_give,
        SUM(CASE WHEN type = 'expenses' THEN amount_usd ELSE 0 END) AS total_expenses_USD_give
        FROM receipt
        WHERE (transfer = 0) AND (deleted = 0 OR deleted IS NULL) AND branch = '$branch' AND receipt_case = 'give'";

        
        $totalsResultReceive = $conn->query($totalsQueryReceive);
        $totalsResultGive = $conn->query($totalsQueryGive);
        
        $totalsRowReceive = $totalsResultReceive->fetch_assoc();
        $totalsRowGive = $totalsResultGive->fetch_assoc();
        
        $total_commission_USD_receive = $totalsRowReceive['total_commission_USD_receive'];
        
        $total_security_deposit_USD_receive = $totalsRowReceive['total_security_deposit_USD_receive'];
        $total_security_deposit_IQD_receive = $totalsRowReceive['total_security_deposit_IQD_receive'];
        
        $total_rent_USD_receive = $totalsRowReceive['total_rent_USD_receive'];
        $total_rent_IQD_receive = $totalsRowReceive['total_rent_IQD_receive'];
        
        $total_sell_USD_receive = $totalsRowReceive['total_sell_USD_receive'];
        $total_sell_IQD_receive = $totalsRowReceive['total_sell_IQD_receive'];
        
        $total_other_USD_receive = $totalsRowReceive['total_other_USD_receive'];
        $total_other_IQD_receive = $totalsRowReceive['total_other_IQD_receive'];
        
        $total_amount_USD_receive = $totalsRowReceive['total_amount_USD_receive'];
        $total_amount_IQD_receive = $totalsRowReceive['total_amount_IQD_receive'];
        
        
         
        $total_expenses_USD_give = $totalsRowGive['total_expenses_USD_give'];
        
        $total_security_deposit_USD_give = $totalsRowGive['total_security_deposit_USD_give'];
        $total_security_deposit_IQD_give = $totalsRowGive['total_security_deposit_IQD_give'];
        
        $total_rent_USD_give = $totalsRowGive['total_rent_USD_give'];
        $total_rent_IQD_give = $totalsRowGive['total_rent_IQD_give'];
        
        $total_sell_USD_give = $totalsRowGive['total_sell_USD_give'];
        $total_sell_IQD_give = $totalsRowGive['total_sell_IQD_give'];
        
        $total_other_USD_give = $totalsRowGive['total_other_USD_give'];
        $total_other_IQD_give = $totalsRowGive['total_other_IQD_give'];
         
        $total_amount_USD_give = $totalsRowGive['total_amount_USD_give'];
        $total_amount_IQD_give = $totalsRowGive['total_amount_IQD_give'];
        
        $total_commission_USD = $total_commission_USD_receive;
        $total_expenses_USD = $total_expenses_USD_give;
        $net_amount_USD = $total_commission_USD_receive - $total_expenses_USD_give;
        $total_security_deposit_USD = $total_security_deposit_USD_receive - $total_security_deposit_USD_give;
        $total_rent_USD = $total_rent_USD_receive - $total_rent_USD_give;
        $total_sell_USD = $total_sell_USD_receive - $total_sell_USD_give;
        $total_other_USD = $total_other_USD_receive - $total_other_USD_give;
        $total_amount_USD = $total_amount_USD_receive - $total_amount_USD_give;
        
        $total_security_deposit_IQD = $total_security_deposit_IQD_receive - $total_security_deposit_IQD_give;
        $total_rent_IQD = $total_rent_IQD_receive - $total_rent_IQD_give;
        $total_sell_IQD = $total_sell_IQD_receive - $total_sell_IQD_give;
        $total_other_IQD = $total_other_IQD_receive - $total_other_IQD_give;
        $total_amount_IQD = $total_amount_IQD_receive - $total_amount_IQD_give;

        while ($row = $result->fetch_assoc()) {
            $type = $row['type'];
            $id = $row['id'];
            $receipt_number = $row['receipt_number'];
            $amount_usd = $row['amount_usd'];
            $formatted_amount = ($amount_usd == floor($amount_usd)) ? number_format($amount_usd, 0) : number_format($amount_usd, 1);
            $name = $row['name'];
            $date = $row['date'];
            $cause = $row['cause'];
            $branch = $row['branch'];
            $amount_iqd = $row['amount_iqd'];
            $receipt_type = $row['type'];
            $receipt_case = $row['receipt_case'];
            $archive = $row['archive'];
            
            echo "<tbody>";
            echo "<tr>";

            if($selected_type === 'all' && $archive === '0'){
                if ($row['receipt_case'] === 'receive') {
                    if($receipt_type === 'commission'){
                        echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'><img src='/image/accept.png' style='width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;'></button></td>";
                    } elseif($receipt_type === 'security_deposit'){
                        echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'>".$translations['admin_receive_security_deposit']."</button></td>";
                    } else {
                        echo "<td></td>";
                    }
                    echo "<td>$$formatted_amount</td>";
                    echo "<td>$amount_iqd</td>";
                    
                } elseif ($row['receipt_case'] === 'give') {
                    if($receipt_type === 'expenses'){
                        echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'><img src='/image/accept.png' style='width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;'></button></td>";
                    } else {
                        echo "<td></td>";
                    }
                    echo "<td>-$$formatted_amount</td>";
                    echo "<td>-$amount_iqd</td>";
                    
                }
                
                echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
                
                if ($receipt_type === 'sell') {
                    echo "<td>".$translations['vault_sell']."</td>";
                } elseif ($receipt_type === 'security_deposit') {
                    echo "<td>".$translations['vault_security_deposit']."</td>";
                } elseif ($receipt_type === 'commission') {
                    echo "<td>".$translations['vault_commission']."</td>";
                } elseif ($receipt_type === 'other') {
                    echo "<td>".$translations['vault_other']."</td>";
                } elseif ($receipt_type === 'rent') {
                    echo "<td>".$translations['vault_rent']."</td>";
                } elseif ($receipt_type === 'expenses'){
                    echo "<td>".$translations['vault_expenses']."</td>";
                }
                
                if ($receipt_type === 'expenses'){
                    echo "<td>$name</td>";
                    echo "<td></td>";
                    echo "<td></td>";
                } elseif ($receipt_type === 'commission'){
                    echo "<td></td>";
                    echo "<td></td>";
                    echo "<td>$name</td>";
                } else {
                    if ($receipt_case === 'receive'){
                        echo "<td></td>";
                        echo "<td></td>";
                        echo "<td>$name</td>";
                    } else {
                        echo "<td></td>";
                        echo "<td>$name</td>";
                        echo "<td></td>";
                    }
                    
                }
                
                echo "<td>$date</td>";
                echo "<td>$branch</td>";
                echo "<td>$receipt_number</td>";
                echo "</tr>";
        } elseif($selected_type === 'sell' && $archive === '0'){
            if ($row['receipt_case'] === 'receive') {
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } elseif ($row['receipt_case'] === 'give') {
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            }
            
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_sell']."</td>";
            
            if ($receipt_case === 'receive'){
                echo "<td></td>";
                echo "<td>$name</td>";
            } else {
                echo "<td>$name</td>";
                echo "<td></td>";
            }
            
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        } elseif($selected_type === 'rent' && $archive === '0'){ 
            if ($row['receipt_case'] === 'receive') {
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } elseif ($row['receipt_case'] === 'give') {
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            }
            
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_rent']."</td>";
            
            if ($receipt_case === 'receive'){
                echo "<td></td>";
                echo "<td>$name</td>";
            } else {
                echo "<td>$name</td>";
                echo "<td></td>";
            }
            
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        } elseif($selected_type === 'commission' && $archive === '0'){
            echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'><img src='/image/accept.png' style='width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;'></button></td>";
            echo "<td>$$formatted_amount</td>";
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_commission']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        } elseif($selected_type === 'security_deposit' && $archive === '0'){
            echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'>".$translations['admin_receive_security_deposit']."</button></td>";
            echo "<td>$$formatted_amount</td>";
            echo "<td>$amount_iqd</td>";
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_security_deposit']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        } elseif($selected_type === 'expenses' && $archive === '0'){
            echo "<td><button type='button' class='transfer_button' onclick='updateDeleted($id)'><img src='/image/accept.png' style='width: 35px; height: 35px; display: flex; align-items: center; justify-content: center;'></button></td>";
            echo "<td>-$$formatted_amount</td>";
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_expenses']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        } elseif($selected_type === 'other' && $archive === '0'){
            if ($row['receipt_case'] === 'receive') {
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } elseif ($row['receipt_case'] === 'give') {
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            }
            
            echo "<td style='max-width: 250px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_other']."</td>";
            
            if ($receipt_case === 'receive'){
                echo "<td></td>";
                echo "<td>$name</td>";
            } else {
                echo "<td>$name</td>";
                echo "<td></td>";
            }
            
            echo "<td>$date</td>";
            echo "<td>$branch</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        }
        }
        
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        
        echo "<div class = 'totals'>";
        echo "<table>";
        echo "<tr>";
        echo "<tr>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_total']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_other']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_sell']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_rent']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_security_deposit']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['profit']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['total_expenses']."</th>";
        echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['total_revenue']."</th>";
        echo "</tr>";
        
        echo "<tr>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_amount_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_other_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_sell_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_rent_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_security_deposit_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($net_amount_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format(-$total_expenses_USD, 2) . "</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($total_commission_USD, 2) . "</td>";
        echo "</tr>";
        
        echo "<tr>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($total_amount_IQD). " ".$translations['iqd']."</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($total_other_IQD) . " ".$translations['iqd']."</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($total_sell_IQD) . " ".$translations['iqd']."</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($total_rent_IQD) . " ".$translations['iqd']."</td>";
        echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($total_security_deposit_IQD) . " ".$translations['iqd']."</td>";
        echo "<td></td>";
        echo "<td></td>";
        echo "<td></td>";
        echo "</tr>";
        echo "</table>";
        echo "</div>";

    $conn->close();
?>



   
<script>
    function updateDeleted(id) {
        var xhr = new XMLHttpRequest();
        var url = 'update_transfer_receipt.php';
        var params = 'id=' + id;

        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');

        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE && xhr.status === 200) {
                // Optional: Handle the response from the server if needed
                console.log(xhr.responseText);
                // Reload the page
                location.reload();
            }
        };
        xhr.send(params);
    }
</script>


</body>
</html>