<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')) {
  header("Location: user_database.php");
  exit();
}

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

$query = "SELECT DISTINCT branch FROM credentials WHERE 1=1";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
    
    
}

mysqli_close($conn);


$selected_month = isset($_POST['month']) ? $_POST['month'] : date('m');
$selected_year = isset($_POST['year']) ? $_POST['year'] : date('Y');
$selected_branch = isset($_POST['branch_name']) ? $_POST['branch_name'] : 'all_branches';
$selected_type = isset($_POST['type']) ? $_POST['type'] : 'all';

$_SESSION['selected_month'] = $selected_month;
$_SESSION['selected_year'] = $selected_year;
$_SESSION['selected_branch'] = $selected_branch;
$_SESSION['selected_type'] = $selected_type;

?>

<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td class="export_button" ><a  href="receipt_excel.php?from=admin_receipt_search&branch=<?php echo $selected_branch; ?>&year=<?php echo $selected_year; ?>&month=<?php echo $selected_month; ?>&type=<?php echo $selected_type; ?>"><?php echo $translations['generate_excel']; ?><img src="image/excel.png" alt="Generate Excel"></a></td>
                <td colspan="4"><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                    <option value='all_branches'><?php echo $translations['all_branches']; ?></option>
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
                    </select>
                </td>
                
                <td class="type"><?php echo $translations['year']; ?><br>
                    <select name="year" id="year">
                        <?php
                        $minYear = 2023;
                        $maxYear = 2035;

                        for ($year = $minYear; $year <= $maxYear; $year++) {
                            echo "<option value=\"$year\"";
                            echo ($selected_year == $year) ? ' selected' : '';
                            echo ">$year</option>";
                        }
                        ?>
                    </select>
                </td>
                
                <td class="type"><?php echo $translations['month']; ?><br>
                    <select name="month" id="month">
                        <option value='all_months'><?php echo $translations['all_months']; ?></option>
                        <?php
                        for ($month = 1; $month <= 12; $month++) {
                            echo "<option value=\"$month\"";
                            echo ($selected_month == $month) ? ' selected' : '';
                            echo ">$month</option>";
                        }
                        ?>
                        
                    </select>
                </td>
                
                <td class="type"><?php echo $translations['type_vault']; ?><br>
                <select name="type" id="type">
                    <option value='all'<?php echo ($selected_type == 'all') ? ' selected' : ''; ?>><?php echo $translations['vault_all']; ?></option>
                    <option value='commission'<?php echo ($selected_type == 'commission') ? ' selected' : ''; ?>><?php echo $translations['vault_commission']; ?></option>
                    <option value='expenses'<?php echo ($selected_type == 'expenses') ? ' selected' : ''; ?>><?php echo $translations['vault_expenses']; ?></option>
                    <option value='security_deposit'<?php echo ($selected_type == 'security_deposit') ? ' selected' : ''; ?>><?php echo $translations['vault_security_deposit']; ?></option>
                    <option value='sell'<?php echo ($selected_type == 'sell') ? ' selected' : ''; ?>><?php echo $translations['vault_sell']; ?></option>
                    <option value='rent'<?php echo ($selected_type == 'rent') ? ' selected' : ''; ?>><?php echo $translations['vault_rent']; ?></option>
                    <option value='other'<?php echo ($selected_type == 'other') ? ' selected' : ''; ?>><?php echo $translations['vault_other']; ?></option>
                </select>
                </td>
                <td rowspan="2"><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

<?php
if ((!empty($_POST['branch_name']) || !empty($_POST['year']) || !empty($_POST['month']) || !empty($_POST['type'])) && ($_POST['branch_name'] != 'سەرەکی - رئیسي')) {
    $branch_name = $_POST['branch_name'];
    $year = $_POST['year'];
    $month = $_POST['month'];
    $type = $_POST['type'];
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

// Construct the SQL query based on the search parameters
    $query = "SELECT * FROM receipt WHERE 1=1";

if (!empty($branch_name) && $branch_name !== 'all_branches') {
    $query .= " AND branch LIKE '$branch_name%'";
}

if (!empty($year)) {
    $query .= " AND YEAR(date) = $year";
}

if (!empty($month) && $month !== 'all_months') {
    $query .= " AND MONTH(date) = $month";
}

if (!empty($type) && $type !== 'all') {
    $query .= " AND type = '$type'";
}
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

// Display the results if any rows are found
if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['delete_receipt']."</th>";
    echo "<th>".$translations['branch_name']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['time']."</th>";
    echo "<th>".$translations['receipt_employee']."</th>";
    echo "<th>".$translations['phone_number']."</th>";
    echo "<th>".$translations['name']." ".$translations['or']." <br> ".$translations['expenses_receipt_number']."</th>";
    echo "<th>".$translations['receipt_amount']." (".$translations['usd'].")</th>";
    echo "<th>".$translations['receipt_amount']." (".$translations['iqd'].")</th>";
    echo "<th>".$translations['usd_price']."</th>";
    echo "<th>".$translations['receipt_type']."</th>";
    echo "<th>".$translations['receipt_case']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['note']."</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = $result->fetch_assoc()) {
    $branch_name = $row['branch'];
    $receipt_number = $row['receipt_number'];
    $id = $row['id'];
    $date = $row['date'];
    $time = $row['time'];
    $usernamekurdish = $row['username_kurdish'];
    $phone_number = $row['phone_number'];
    $name = $row['name'];
    $amount_usd = $row['amount_usd'];
    $amount_iqd = $row['amount_iqd'];
    $usd_rate = $row['usd_rate'];
    $type = $row['type'];
    $receipt_case = $row['receipt_case'];
    $cause = $row['cause'];
    $note = $row['note'];
    $deleted = $row['deleted'];
    $rowClass = ($deleted == 1) ? 'deleted-row' : ''; // Add 'deleted-row' class if deleted = 1
    
    $formatted_amount = ($amount_usd == floor($amount_usd)) ? number_format($amount_usd, 0) : number_format($amount_usd, 1);

    echo "<tbody>";
    echo "<tr>";
    if ($deleted == 0) {
        echo "<td><button type='button' class='delete_button' onclick='confirmDelete($id)'>".$translations['delete_receipt']."</td>";
    } else {
        echo "<td></td>";
    }
    echo "<td class='$rowClass'>$branch_name</td>";
    echo "<td class='$rowClass'>$receipt_number</td>";
    echo "<td class='$rowClass'>$date</td>";
    echo "<td class='$rowClass'>$time</td>";
    echo "<td class='$rowClass'>$usernamekurdish</td>";
    echo "<td class='$rowClass'>$phone_number</td>";
    echo "<td class='$rowClass'>$name</td>";
    echo "<td class='$rowClass'>$ $formatted_amount</td>";
    echo "<td class='$rowClass'>$amount_iqd</td>";
    echo "<td class='$rowClass'>$usd_rate</td>";
    if ($type === 'sell') {
                echo "<td class='$rowClass'>".$translations['sell_receipt']."</td>";
                      } elseif ($type === 'rent') {
                echo "<td class='$rowClass'>".$translations['rent_receipt']."</td>";
                      } elseif ($type === 'security_deposit') {
                echo "<td class='$rowClass'>".$translations['security_deposit_receipt']."</td>";
                      } elseif ($type === 'commission') {
                echo "<td class='$rowClass'>".$translations['commission_receipt']."</td>";
                      } else {
                echo "<td class='$rowClass'>".$translations['expenses']."</td>";
                      }
                      
                      
    if ($receipt_case === 'receive') {
                echo "<td class='$rowClass'>".$translations['receive']."</td>";
                      } else {
                echo "<td class='$rowClass'>".$translations['give']."</td>";
                      }
    
    
    
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>$cause</td>";
    echo "<td class= 'note $rowClass' style='unicode-bidi: embed; direction: rtl;'>$note</td>";
    echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    } else {
        echo "<p class='search_result_p'>".$translations['no_receipt_found']."</p>";
    }

// Close the database connection
    $conn->close();
} elseif ((!empty($_POST['branch_name']) || !empty($_POST['year']) || !empty($_POST['month']) || !empty($_POST['type'])) && ($_POST['branch_name'] === 'سەرەکی - رئیسي')) {
    $branch_name = $_POST['branch_name'];
    $year = $_POST['year'];
    $month = $_POST['month'];
    $type = $_POST['type'];
        
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

// Construct the SQL query based on the search parameters
    $query = "SELECT * FROM receipt WHERE 1=1";

if (!empty($branch_name) && $branch_name !== 'all_branches') {
    $query .= " AND branch LIKE '$branch_name%'";
}

if (!empty($year)) {
    $query .= " AND YEAR(date) = $year";
}

if (!empty($month) && $month !== 'all_months') {
    $query .= " AND MONTH(date) = $month";
}

if (!empty($type) && $type !== 'all') {
    $query .= " AND type = '$type'";
}
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

// Display the results if any rows are found
if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['delete_receipt']."</th>";
    echo "<th>".$translations['print']."</th>";
    echo "<th>".$translations['branch_name']."</th>";
    echo "<th>".$translations['receipt_number']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['time']."</th>";
    echo "<th>".$translations['name']." ".$translations['or']." <br> ".$translations['expenses_receipt_number']."</th>";
    echo "<th>".$translations['receipt_amount']." (".$translations['usd'].")</th>";
    echo "<th>".$translations['receipt_amount']." (".$translations['iqd'].")</th>";
    echo "<th>".$translations['usd_price']."</th>";
    echo "<th>".$translations['receipt_type']."</th>";
    echo "<th>".$translations['receipt_case']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th>".$translations['note']."</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = $result->fetch_assoc()) {
    $branch_name = $row['branch'];
    $receipt_number = $row['receipt_number'];
    $id = $row['id'];
    $date = $row['date'];
    $time = $row['time'];
    $usernamekurdish = $row['username_kurdish'];
    $phone_number = $row['phone_number'];
    $name = $row['name'];
    $amount_usd = $row['amount_usd'];
    $amount_iqd = $row['amount_iqd'];
    $usd_rate = $row['usd_rate'];
    $type = $row['type'];
    $receipt_case = $row['receipt_case'];
    $cause = $row['cause'];
    $note = $row['note'];
    $deleted = $row['deleted'];
    $rowClass = ($deleted == 1) ? 'deleted-row' : ''; // Add 'deleted-row' class if deleted = 1
    
    $formatted_amount = ($amount_usd == floor($amount_usd)) ? number_format($amount_usd, 0) : number_format($amount_usd, 1);

    echo "<tbody>";
    echo "<tr>";
    echo "<td><button type='button' class='delete_button' onclick='updateDeleted($id)'>".$translations['delete_receipt']."</td>";
    echo "<td><div class='button-container'></button><a class='print_button' href='admin_receipt_print.php?id=$id'>". $translations['print']. "</a></div></td>";
    echo "<td class='$rowClass'>$branch_name</td>";
    echo "<td class='$rowClass'>$receipt_number</td>";
    echo "<td class='$rowClass'>$date</td>";
    echo "<td class='$rowClass'>$time</td>";
    echo "<td class='$rowClass'>$name</td>";
    echo "<td class='$rowClass'>$ $formatted_amount</td>";
    echo "<td class='$rowClass'>$amount_iqd</td>";
    echo "<td class='$rowClass'>$usd_rate</td>";
    if ($type === 'sell') {
                echo "<td class='$rowClass'>".$translations['sell_receipt']."</td>";
                      } elseif ($type === 'rent') {
                echo "<td class='$rowClass'>".$translations['rent_receipt']."</td>";
                      } elseif ($type === 'security_deposit') {
                echo "<td class='$rowClass'>".$translations['security_deposit_receipt']."</td>";
                      } elseif ($type === 'commission') {
                echo "<td class='$rowClass'>".$translations['commission_receipt']."</td>";
                      } else {
                echo "<td class='$rowClass'>".$translations['expenses']."</td>";
                      }
                      
                      
    if ($receipt_case === 'receive') {
                echo "<td class='$rowClass'>".$translations['receive']."</td>";
                      } else {
                echo "<td class='$rowClass'>".$translations['give']."</td>";
                      }
    
    
    
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>$cause</td>";
    echo "<td class= 'note $rowClass' style='unicode-bidi: embed; direction: rtl;'>$note</td>";
    echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    } else {
        echo "<p class='search_result_p'>".$translations['no_receipt_found']."</p>";
    }

// Close the database connection
    $conn->close();
} elseif (empty($_POST['branch_name']) && empty($_POST['start_date']) && empty($_POST['end_date'])) {
    echo "<p class='search_result_p'>".$translations['press_search']."</p>";
}
?>
    
<script>
    function updateDeleted(id) {
        var xhr = new XMLHttpRequest();
        var url = 'update_deleted_receipt.php';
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
    
    function confirmDelete(id) {
        var confirmDelete = confirm("<?php echo $translations['are_you_sure_to_delete_receipt']; ?>");
        if (confirmDelete) {
            // If the user confirms, call the updateDeleted function
            updateDeleted(id);
        }
    }
</script>

</body>
</html>
