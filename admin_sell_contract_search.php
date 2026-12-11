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

$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}
mysqli_close($conn);

if (!isset($_SESSION['current_year'])) {
    // If not, store the current year in the session
    $_SESSION['current_year'] = date('Y');
}

if (!isset($_SESSION['current_month'])) {
    // If not, store the current month in the session
    $_SESSION['current_month'] = date('m');
}

if (!isset($_SESSION['current_branch'])) {
    // If not, store the current branch in the session
    $_SESSION['current_branch'] = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected month and year from the form
    $selected_month = isset($_POST['month']) ? $_POST['month'] : '';
    $selected_year = isset($_POST['year']) ? $_POST['year'] : '';
    $selected_branch = isset($_POST['branch_name']) ? $_POST['branch_name'] : '';
    
    // Store the selected values in the session
    $_SESSION['selected_month'] = $selected_month;
    $_SESSION['selected_year'] = $selected_year;
    $_SESSION['selected_branch'] = $selected_branch;
} else {
    // If the form is not submitted, check if there are stored values in the session
    $selected_month = isset($_SESSION['selected_month']) ? $_SESSION['current_month'] : '';
    $selected_year = isset($_SESSION['selected_year']) ? $_SESSION['current_year'] : '';
    $selected_branch = isset($_SESSION['selected_branch']) ? $_SESSION['current_branch'] : '';
}

?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['sell_contracts']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/contract_search_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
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
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a> </td>
            </tr>
        </table>
    </form>
</div>

<?php
if (!empty($_POST['branch_name']) || !empty($_POST['year']) || !empty($_POST['month'])) {
    $branch_name = $_POST['branch_name'];
    $year = $_POST['year'];
    $month = $_POST['month'];
        
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

// Construct the SQL query based on the search parameters
    $query = "SELECT * FROM sell_contract WHERE 1=1";

if (!empty($branch_name) && $branch_name !== 'all_branches') {
    $query .= " AND branch LIKE '$branch_name%'";
}

if (!empty($year)) {
    $query .= " AND YEAR(date) = $year";
}

if (!empty($month) && $month !== 'all_months') {
    $query .= " AND MONTH(date) = $month";
}
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

// Display the results if any rows are found
if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['delete_contract']."</th>";
    echo "<th>".$translations['branch_name']."</th>";
    echo "<th>".$translations['contract_number']."</th>";
    echo "<th>".$translations['date']."</th>";
    echo "<th>".$translations['time']."</th>";
    echo "<th>".$translations['receipt_employee']."</th>";
    echo "<th>".$translations['seller_name_one']."</th>";
    echo "<th>".$translations['buyer_name_one']."</th>";
    echo "<th>".$translations['seller_phone_number']."</th>";
    echo "<th>".$translations['buyer_phone_number']."</th>";
    echo "<th>".$translations['seller_national_id']."</th>";
    echo "<th>".$translations['buyer_national_id']."</th>";
    echo "<th>".$translations['location']."</th>";
    echo "<th>".$translations['type']."</th>";
    echo "<th>".$translations['realestate_number']."</th>";
    echo "<th>".$translations['area']."</th>";
    echo "<th>".$translations['price']."</th>";
    echo "<th>".$translations['sell_paid']."</th>";
    echo "<th>".$translations['cancelation_fine']."</th>";
    echo "<th>".$translations['late_payment_fine']."</th>";
    echo "<th>".$translations['providing_date']."</th>";
    echo "<th>".$translations['lawyer_name']."</th>";
    echo "<th>".$translations['note']."</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = $result->fetch_assoc()) {
    $contract_number = $row['contract_number'];
    $id = $row['id'];
    $date = $row['date'];
    $time = $row['time'];
    $contractor_name = $row['username_kurdish'];
    $branch_name = $row['branch'];
    $sellername = $row['seller_name'];
    $buyername = $row['buyer_name'];
    $seller_phone_number = $row['seller_phone_number'];
    $buyer_phone_number = $row['buyer_phone_number'];
    $seller_national_id_Number = $row['seller_national_id_number'];
    $buyer_national_id_Number = $row['buyer_national_id_number'];
    $location = $row['location'];
    $type = $row['type'];
    $realestate_number = $row['realestate_number'];
    $area = $row['area'];
    $price = $row['price'];
    $paid = $row['paid'];
    $cancelation_fine = $row['cancelation_fine'];
    $late_payment_fine = $row['late_payment_fine'];
    $providing_date = $row['providing_date'];
    $lawyer_name = $row['lawyer_name'];
    $note = $row['note'];
    $deleted = $row['deleted'];
    $rowClass = ($deleted == 1) ? 'deleted-row' : '';
    $money_type = $row['currency'] === 'usd' ? '$' : 'دینار';
    
    
    echo "<tbody>";
    echo "<tr>";
    
    if ($deleted == 0) {
        echo "<td><button type='button' class='delete_button' onclick='confirmDelete($id)'>".$translations['delete_contract']."</td>";
    } else {
        echo "<td></td>";
    }
    
    echo "<td class='$rowClass'>$branch_name</td>";
    echo "<td class='$rowClass'>$contract_number</td>";
    echo "<td class='$rowClass'>$date</td>";
    echo "<td class='$rowClass'>$time</td>";
    echo "<td class='$rowClass'>$contractor_name</td>";
    echo "<td class='$rowClass'>$sellername</td>";
    echo "<td class='$rowClass'>$buyername</td>";
    echo "<td class='$rowClass'>$seller_phone_number</td>";
    echo "<td class='$rowClass'>$buyer_phone_number</td>";
    echo "<td class='$rowClass'>$seller_national_id_Number</td>";
    echo "<td class='$rowClass'>$buyer_national_id_Number</td>";
    echo "<td class='$rowClass'>$location</td>";
    echo "<td class='$rowClass'>$type</td>";
    echo "<td class='$rowClass'>$realestate_number</td>";
    echo "<td class='$rowClass'>$area</td>";
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>" .number_format($price). " $money_type</td>";
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>" .number_format($paid). " $money_type</td>";
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>" .number_format($cancelation_fine). " $money_type</td>";
    echo "<td class='$rowClass' style='unicode-bidi: embed; direction: rtl;'>" .number_format($late_payment_fine). " $money_type</td>";
    echo "<td class='$rowClass'>$providing_date</td>";
    echo "<td class='$rowClass'>$lawyer_name</td>";
    echo "<td class= 'note $rowClass'>$note</td>";
    echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    } else {
        echo "<p class='search_result_p'>".$translations['no_contract_found']."</p>";
    }

// Close the database connection
    $conn->close();
} elseif (empty($_POST['branch_name']) && empty($_POST['start_date']) && empty($_POST['end_date'])) {
    echo "<p class='search_result_p'>".$translations['choose_branch']."</p>";
}
?>
    
<script>
    function updateDeleted(id) {
        var xhr = new XMLHttpRequest();
        var url = 'update_deleted_sell.php';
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
        var confirmDelete = confirm("<?php echo $translations['are_you_sure_to_delete_contract']; ?>");
        if (confirmDelete) {
            // If the user confirms, call the updateDeleted function
            updateDeleted(id);
        }
    }
</script>

</body>
</html>
