<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')){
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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedType = isset($_POST['type']) ? $_POST['type'] : 'all';
    $_SESSION['selectedType'] = $selectedType;
} else {
    $selectedType = isset($_SESSION['selectedType']) ? $_SESSION['selectedType'] : 'all';
    $selectedType = isset($_SESSION['selectedType']) ? $_SESSION['selectedType'] : 'all';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['admin_vault']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/vault_search_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
                
                <td class="type"><?php echo $translations['type_vault']; ?><br>
                    <select name="type" id="type">
                        <option value="all" <?php echo ($selectedType === 'all') ? 'selected' : ''; ?>><?php echo $translations['vault_all']; ?></option>
                        <option value="commission" <?php echo ($selectedType === 'commission') ? 'selected' : ''; ?>><?php echo $translations['vault_commission']; ?></option>
                        <option value="security_deposit" <?php echo ($selectedType === 'security_deposit') ? 'selected' : ''; ?>><?php echo $translations['vault_security_deposit']; ?></option>
                        <option value="expenses" <?php echo ($selectedType === 'expenses') ? 'selected' : ''; ?>><?php echo $translations['vault_expenses']; ?></option>
                        <option value="other" <?php echo ($selectedType === 'other') ? 'selected' : ''; ?>><?php echo $translations['vault_other']; ?></option>
                    </select>
                </td>
                <td style="unicode-bidi: embed; direction: rtl;"><?php echo $translations['name']; ?><br><input type="text" id="name" name="name"></td>
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
            </tr>
        </table>
    </form>
</div>


<?php

$selectedtype = isset($_POST['type']) ? $_POST['type'] : "";
$name = isset($_POST['name']) ? $_POST['name'] : "";

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM receipt WHERE (transfer = 1) AND (deleted = 0 OR deleted IS NULL) AND dividend = 0";
$query .= " ORDER BY id DESC";
    
$result = $conn->query($query);

echo "<div class='user_search_table_result'>";
echo "<table>";
        
$totalamountUSD = 0;
$totalamountIQD = 0;
$totalsell = 0;
$totalsecurity_deposit = 0;
$totalcommission = 0;
$totalexpenses = 0;
$totalsellUSD = 0;
$totalsellIQD = 0;
$totalsecurity_depositUSD = 0;
$totalsecurity_depositIQD = 0;
$totalcommissionUSD = 0;
$totalcommissionIQD = 0;
$totalrentUSD = 0;
$totalrentIQD = 0;
$totalotherUSD = 0;
$totalotherIQD = 0;
$totalexpensesUSD = 0;
$netamountUSD = 0;
        
if($selectedType === 'all'){
    echo "<thead>";
    echo "<tr>";
    echo "<th></th>";
    echo "<th>".$translations['amount_usd']."</th>";
    echo "<th>".$translations['amount_iqd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['type_vault']."</th>";
    echo "<th>".$translations['name']." ".$translations['or']." <br>".$translations['expenses_receipt_number']."</th>";
    echo "<th>".$translations['receipt_receiver_name_one']."</th>";
    echo "<th>".$translations['receipt_giver_name_one']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
} elseif ($selectedType === 'commission'){
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['amount_usd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['type_vault']."</th>";
    echo "<th>".$translations['receipt_giver_name_one']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
} elseif ($selectedType === 'other'){
    echo "<thead>";
    echo "<tr>";
    echo "<th></th>";
    echo "<th>".$translations['amount_usd']."</th>";
    echo "<th>".$translations['amount_iqd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['type_vault']."</th>";
    echo "<th>".$translations['receipt_receiver_name_one']."</th>";
    echo "<th>".$translations['receipt_giver_name_one']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
} elseif ($selectedType === 'security_deposit'){
    echo "<thead>";
    echo "<tr>";
    echo "<th></th>";
    echo "<th>".$translations['amount_usd']."</th>";
    echo "<th>".$translations['amount_iqd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['type_vault']."</th>";
    echo "<th>".$translations['receipt_giver_name_one']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
} elseif ($selectedType === 'expenses'){
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['amount_usd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['type_vault']."</th>";
    echo "<th>".$translations['name']." ".$translations['or']." <br>".$translations['expenses_receipt_number']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
}
        
while ($row = $result->fetch_assoc()) {
    $type = $row['type'];
    $branch = $row['branch'];
    $receipt_number = $row['receipt_number'];
    $id = $row['id'];
    $amount_usd = $row['amount_usd'];
    $formatted_amount = ($amount_usd == floor($amount_usd)) ? number_format($amount_usd, 0) : number_format($amount_usd, 1);
    $name = $row['name'];
    $date = $row['date'];
    $cause = $row['cause'];
    $amount_iqd = $row['amount_iqd'];
    $receipt_type = $row['type'];
    $receipt_case = $row['receipt_case'];
    $archive = $row['archive'];
    
    if ($receipt_case === 'receive') {
        if ($type === 'security_deposit') {
            $totalsecurity_depositUSD += $amount_usd;
            $totalsecurity_depositIQD += $amount_iqd;
        } elseif ($type === 'commission') {
            $totalcommissionUSD += $amount_usd;
            $totalcommissionIQD += $amount_iqd;
        } elseif ($type === 'other') {
            $totalotherUSD += $amount_usd;
            $totalotherIQD += $amount_iqd;
        }
        
        $totalamountUSD += $amount_usd;
        $totalamountIQD += $amount_iqd;

    } else {
        if ($type === 'security_deposit') {
            $totalsecurity_depositUSD -= $amount_usd;
            $totalsecurity_depositIQD -= $amount_iqd;
        } elseif ($type === 'other') {
            $totalotherUSD -= $amount_usd;
            $totalotherIQD -= $amount_iqd;
        } elseif ($type === 'expenses') {
            $totalexpensesUSD -= $amount_usd;
            $totalexpensesIQD -= $amount_iqd;
        }
        
        $totalamountIQD -= $amount_iqd;
        $totalamountUSD -= $amount_usd;
    }
    
    echo "<tbody>";
    
    if ($selectedtype === 'all' && $archive === '0' && (empty($_POST['name']) || strpos($name, $_POST['name']) === 0)) {
        echo "<tr>";
        if ($receipt_case === 'receive') {
            if($receipt_type === 'security_deposit'){
                echo "<td><button type='button' class='archive_button' onclick='updateDeleted($id)'>".$translations['admin_give_security_deposit']."</td>";
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } elseif($receipt_type === 'other') {
                echo "<td><button type='button' class='archive_button' onclick='updateDeleted($id)'>".$translations['archive']."</td>";
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } elseif($receipt_type === 'commission') {
                echo "<td></td>";
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            }
        } else {
            if($receipt_type === 'other') {
                echo "<td><button type='button' class='archive_button' onclick='updateDeleted($id)'>".$translations['archive']."</td>";
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            } else {
                echo "<td></td>";
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            }
        }
        
        echo "<td style='max-width: 200px; overflow: auto;'>$cause</td>";
        
        if ($receipt_type === 'security_deposit') {
            echo "<td>".$translations['vault_security_deposit']."</td>";
        } elseif ($receipt_type === 'commission') {
            echo "<td>".$translations['vault_commission']."</td>";
        } elseif ($receipt_type === 'other') {
            echo "<td>".$translations['vault_other']."</td>";
        } else {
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
        echo "<td>$receipt_number</td>";
        echo "</tr>";
        
    }else if ($selectedtype === 'commission' && $archive === '0' && (empty($_POST['name']) || strpos($name, $_POST['name']) === 0)){
        if ($receipt_type === 'commission'){
            echo "<tr>";
            echo "<td>$$formatted_amount</td>";
            echo "<td style='max-width: 200px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_commission']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
            }
    } else if($selectedtype === 'other' && (empty($_POST['name']) || strpos($name, $_POST['name']) === 0)){
        if ($receipt_type === 'other'){
            echo "<tr>";
            echo "<td><button type='button' class='archive_button' onclick='updateDeleted($id)'>".$translations['archive']."</td>";
            
            if ($receipt_case === 'receive') {
                echo "<td>$$formatted_amount</td>";
                echo "<td>$amount_iqd</td>";
            } else {
                echo "<td>-$$formatted_amount</td>";
                echo "<td>-$amount_iqd</td>";
            }
            
            echo "<td style='max-width: 200px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_other']."</td>";
            
            if ($receipt_case === 'receive'){
                echo "<td></td>";
                echo "<td>$name</td>";
            } else {
                echo "<td>$name</td>";
                echo "<td></td>";
            }
            
            echo "<td>$date</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        }
        
    }else if ($selectedtype === 'security_deposit' && $archive === '0' && (empty($_POST['name']) || strpos($name, $_POST['name']) === 0)){
        if ($receipt_type === 'security_deposit'){
            echo "<tr>";
            echo "<td><button type='button' class='archive_button' onclick='updateDeleted($id)'>".$translations['admin_give_security_deposit']."</td>";
            echo "<td>$$formatted_amount</td>";
            echo "<td>$amount_iqd</td>";
            echo "<td style='max-width: 200px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_security_deposit']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        }
    
    }else if ($selectedtype === 'expenses' && $archive === '0' && (empty($_POST['name']) || strpos($name, $_POST['name']) === 0)){
        if ($receipt_type === 'expenses'){
            echo "<tr>";
            echo "<td>-$$formatted_amount</td>";
            echo "<td style='max-width: 200px; overflow: auto;'>$cause</td>";
            echo "<td>".$translations['vault_expenses']."</td>";
            echo "<td>$name</td>";
            echo "<td>$date</td>";
            echo "<td>$receipt_number</td>";
            echo "</tr>";
        }
    }
}

$netamountUSD += $totalcommissionUSD;
$netamountUSD += $totalexpensesUSD;

echo "</tbody>";
echo "</table>";
echo "</div>";
echo "<div class = 'totals'>";
echo "<table>";

echo "<tr>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_total']."</th>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_other']."</th>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['vault_security_deposit']."</th>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['profit']."</th>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['total_expenses']."</th>";
echo "<th style='background-color: rgb(236, 234, 240); color: black; font-weight: normal; font-size: 20px;'>".$translations['total_revenue']."</th>";
echo "</tr>";

echo "<tr>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($totalamountUSD, 2) . "</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($totalotherUSD, 2) . "</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($totalsecurity_depositUSD, 2) . "</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($netamountUSD, 2) . "</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($totalexpensesUSD, 2) . "</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>$" . number_format($totalcommissionUSD, 2) . "</td>";
echo "</tr>";

echo "<tr>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($totalamountIQD) . " ".$translations['iqd']."</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($totalotherIQD) . " ".$translations['iqd']."</td>";
echo "<td style='unicode-bidi: embed; direction: ltr; font-size: 20px;'>" . number_format($totalsecurity_depositIQD) . " ".$translations['iqd']."</td>";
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
        var url = 'update_archive.php';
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