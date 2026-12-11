<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['vault'] !== 1) {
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

if (!isset($_SESSION['current_year'])) {
    // If not, store the current year in the session
    $_SESSION['current_year'] = date('Y');
}

if (!isset($_SESSION['current_month'])) {
    // If not, store the current month in the session
    $_SESSION['current_month'] = date('m');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected month and year from the form
    $selected_month = isset($_POST['month']) ? $_POST['month'] : '';
    $selected_year = isset($_POST['year']) ? $_POST['year'] : '';

    // Store the selected values in the session
    $_SESSION['selected_month'] = $selected_month;
    $_SESSION['selected_year'] = $selected_year;
} else {
    // If the form is not submitted, check if there are stored values in the session
    $selected_month = isset($_SESSION['selected_month']) ? $_SESSION['current_month'] : '';
    $selected_year = isset($_SESSION['selected_year']) ? $_SESSION['current_year'] : '';
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['profit_loss']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/profit_loss_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="user_database.php"><?php echo $translations['back']; ?></a></td>
                
                <td class="type"><?php echo $translations['month']; ?><br>
                    <select name="month" id="month">
                        <?php
                        for ($month = 1; $month <= 12; $month++) {
                            echo "<option value=\"$month\"";
                            echo ($selected_month == $month) ? ' selected' : '';
                            echo ">$month</option>";
                        }
                        ?>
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
                
                <td>
                    <input type="submit" value="<?php echo $translations['search']; ?>">
                </td>
                <td>
                    <a class = 'save_button' href="#" onclick="window.print(); return false;"><?php echo $translations['print']; ?></a>
                </td>
            </tr>
        </table>
    </form>
</div>

<?php

$year = $month = '';



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year']) && isset($_POST['month'])) {
    $year = $_POST['year'];
    $month = $_POST['month'];
}

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $company_name = $row['company_name'];
}

$searchResults = array();
$netamountUSD = $totalcommission = $totalexpenses = 0;

if ($year !== '' && $month !== '') {
    $branch = $_SESSION['branch'];
    
    $query = "SELECT * FROM receipt WHERE branch = '$branch' AND (deleted = 0 OR deleted IS NULL) AND (type = 'commission' OR type = 'expenses')";
    $query .= " AND YEAR(date) = $year AND MONTH(date) = $month ORDER BY CASE WHEN type = 'commission' THEN 1 ELSE 2 END, id";

    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $type = $row['type'];
            $amount_usd = $row['amount_usd'];
            $amount_iqd = $row['amount_iqd'];

            if ($row['receipt_case'] === 'receive') {
                if ($type === 'commission') {
                    $netamountUSD += $amount_usd;
                    $totalcommission += $amount_usd;
                }
            } elseif ($row['receipt_case'] === 'give') {
                if ($type === 'expenses') {
                    $netamountUSD -= $amount_usd;
                    $totalexpenses -= $amount_usd;
                }
            }

            $formatted_amount = ($amount_usd == floor($amount_usd)) ? number_format($amount_usd, 0) : number_format($amount_usd, 1);
            $searchResults[] = array(
                'formatted_amount' => $formatted_amount,
                'amount_iqd' => $amount_iqd,
                'cause' => $row['cause'],
                'type' => $row['type'],
                'receipt_case' => $row['receipt_case'],
                'name' => $row['name'],
                'date' => $row['date'],
                'receipt_number' => $row['receipt_number']
            );
        }
    }
}

if (!empty($searchResults)) {



    echo "<table class='search_table_result_header'>";
    echo "<tr>";
    echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>$type_kurdish $company_name</td>";
    echo "</tr>";
    echo "<tr>";
    echo "<td>($month) ".$translations['month_of']."</td>";
    echo "<td>($year) ".$translations['year_of']."</td>";
    echo "<td>(" . $_SESSION['branch'] . ") ".$translations['profit_loss_for_branch']."</td>";
    echo "<tr>";
    echo "</table>";

    echo "<div class='user_search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th style='max-width: 100px;'>".$translations['amount_usd']."</th>";
    echo "<th style='max-width: 100px;'>".$translations['amount_iqd']."</th>";
    echo "<th>".$translations['receipt_cause']."</th>";
    echo "<th style='max-width: 80px;'>".$translations['type_vault']."</th>";
    echo "<th style='max-width: 180px;'>".$translations['name']." ".$translations['or']."<br> ".$translations['expenses_receipt_number']."</th>";
    echo "<th style='max-width: 150px;'>".$translations['date']."</th>";
    echo "<th style='max-width: 120px;'>".$translations['receipt_number']."</th>";
    echo "</tr>";
    echo "</thead>";
    echo "<tbody>";

    foreach ($searchResults as $row) {
        echo "<tr>";
        if ($row['receipt_case'] === 'receive') {
            echo "<td>$" . $row['formatted_amount'] . "</td>";
            echo "<td>" . $row['amount_iqd'] . "</td>";
        } else {
            echo "<td style = 'color: #ad021b;'>-$" . $row['formatted_amount'] . "</td>";
            echo "<td style = 'color: #ad021b;'>-" . $row['amount_iqd'] . "</td>";
        }

        echo "<td style='unicode-bidi: embed; direction: rtl;'>" . $row['cause'] . "</td>";

        if ($row['type'] === 'commission') {
            echo "<td>".$translations['revenue']."</td>";
        } else {
            echo "<td>".$translations['expenses']."</td>";
        }

        echo "<td>" . $row['name'] . "</td>";
        echo "<td>" . $row['date'] . "</td>";
        echo "<td>" . $row['receipt_number'] . "</td>";
        echo "</tr>";
    }

    echo "</tbody>";
    echo "<td colspan='2'></td>";
    echo "<td colspan='1' class='netamountUSD'>($" . $netamountUSD . ") ".$translations['profit']."</td>";
    echo "<td colspan='2' class='totalexpenses'>($" . $totalexpenses . ") ".$translations['total_expenses']."</td>";
    echo "<td colspan='2' class='totalcommission'>($" . $totalcommission . ") ".$translations['total_revenue']."</td>";
    echo "</table>";
    echo "</div>";
} else {
    echo "<p class='user_search_result_p'>".$translations['no_result_found']."</p>";
}

?>

<script>
    function updateDate() {
        const inputDate = document.getElementById('year_month').value;
        const [year, month] = inputDate.split('-');
        const monthElement = document.getElementById('month');
        const yearElement = document.getElementById('year');

        monthElement.textContent = month;
        yearElement.textContent = year;
    }

    // Call the function on page load if the input has a value
    updateDate();
</script>
</body>
</html>
