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

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $company_name = $row['company_name'];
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
    // Get the selected month and year from the form
    $selected_month = isset($_POST['month']) ? $_POST['month'] : '';
    $selected_year = isset($_POST['year']) ? $_POST['year'] : '';
    $selected_branch = isset($_POST['branch_name']) ? $_POST['branch_name'] : '';
    $selected_type = isset($_POST['type']) ? $_POST['type'] : ''; // Add a type for the selected month

    
    // Store the selected values in the session
    $_SESSION['selected_month'] = $selected_month;
    $_SESSION['selected_year'] = $selected_year;
    $_SESSION['selected_branch'] = $selected_branch;
    $_SESSION['selected_type'] = $selected_type;
} else {
    // If the form is not submitted, check if there are stored values in the session
    $selected_month = isset($_SESSION['selected_month']) ? $_SESSION['current_month'] : '';
    $selected_year = isset($_SESSION['selected_year']) ? $_SESSION['current_year'] : '';
    $selected_branch = isset($_SESSION['selected_branch']) ? $_SESSION['current_branch'] : '';
    $selected_type = isset($_SESSION['selected_type']) ? $_SESSION['selected_type'] : '';
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['profit_loss']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/profit_loss_style.css?v=<?php echo $css_version; ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="search_container">
    <form method="POST" action="">
        <table class="search_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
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
                
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                    <option value='all_branches'><?php echo $translations['all_branches']; ?></option>
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
                    </select>
                </td>
                
                <td>
                    <input type="submit" value="<?php echo $translations['search']; ?>">
                </td>
                <td>
                    <a href="#" onclick="window.print(); return false;"><?php echo $translations['print']; ?></a>
                </td>
            </tr>
        </table>
    </form>
    
</div>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year']) && $_POST['month'] === 'all_months' && $_POST['branch_name'] === 'all_branches') {

    $year = $_POST['year'];
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $searchResults = array();
    $totalSumRevenue = 0;
    $totalSumExpenses = 0;
    $totalSumProfit = 0;
    
    $query = "SELECT MONTH(date) AS month,
                     SUM(CASE WHEN type = 'commission' THEN amount_usd ELSE 0 END) AS total_revenue,
                     SUM(CASE WHEN type = 'expenses' THEN amount_usd ELSE 0 END) AS total_expenses
                 FROM receipt 
                     WHERE (deleted = 0 OR deleted IS NULL) AND (type = 'commission' OR type = 'expenses') AND branch != 'سەرەکی - رئیسي'
                 AND YEAR(date) = '$year'
                 GROUP BY month";

    $result = $conn->query($query);
    
    $months = [1,2,3,4,5,6,7,8,9,10,11,12];
    $revenue = [];
    $expenses = [];
    $profit = [];

    if ($result->num_rows > 0) {
        echo "<table class='search_table_result_header'>";
        echo "<tr>";
        echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>$type_kurdish $company_name</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>($year) ".$translations['year_of']."</td>";
        echo "<td>".$translations['all_branches']."</td>";
        echo "<td>".$translations['profit_loss']."</td>";
        echo "<tr>";
        echo "</table>";

        echo "<div class='user_search_table_result'>";
        echo "<table  style = 'margin: auto;'>";
        echo "<thead >";
        echo "<tr>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['profit']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_expenses']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_revenue']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['month_of']."</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        
        
        while ($row = $result->fetch_assoc()) {
            
            $branch = $row['branch'];
            $month = $row['month'];
            
            $index = array_search($month, $months) + 1;
            
            $totalRevenue = $row['total_revenue'];
            $totalExpenses = $row['total_expenses'];
            $profitMinusExpenses = $totalRevenue - $totalExpenses;
            $totalSumRevenue += $totalRevenue;
            $totalSumExpenses += $totalExpenses;
            $totalSumProfit += $profitMinusExpenses;
            
            $revenue[$index] = $totalRevenue;
            $expenses[$index] = $totalExpenses;
            $profit[$index] = $profitMinusExpenses;

            echo "<tr>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($profitMinusExpenses, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($totalExpenses, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($totalRevenue, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$month</td>";  // Add this line to display the month
            echo "</tr>";
        }
        
        echo "<tr>";
        echo "<td colspan = '4' style = 'font-size: 20px; height: 20px;'></td>";
        echo "</tr>";

        echo "<tr>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumProfit, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumExpenses, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumRevenue, 2) . "</td>";
        echo "<td style = 'font-size: 20px; '>".$translations['total']."</td>";
        echo "</tr>";
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        echo "<canvas style = 'margin: auto' id='branches_months' width='1000' height='300'></canvas>";

    } else {
        echo "<p class='user_search_result_p'>".$translations['no_result_found']."</p>";
    }
    
echo '<script>
    var months = ' . json_encode($months) . ';
    var revenue = ' . json_encode($revenue) . ';
    var expenses = ' . json_encode($expenses) . ';
    var profit = ' . json_encode($profit) . ';

    var branches_months = document.getElementById("branches_months").getContext("2d");
    var branches_months_chart = new Chart(branches_months, {
        type: "bar",
        data: {
            labels: months.map(String),
            datasets: [
                {
                    label: "' . $translations['profit'] . '",
                    data: profit,
                    borderColor: "#6cc25b",
                    backgroundColor: "#6cc25b", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                },
                {
                    label: "' . $translations['expenses'] . '",
                    data: expenses,
                    borderColor: "#fa7a6e",
                    backgroundColor: "#fa7a6e", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                },
                {
                    label: "' . $translations['revenue'] . '",
                    data: revenue,
                    borderColor: "#7db5fa",
                    backgroundColor: "#7db5fa", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                }
            ]
        },
        options: {
            scales: {
                x: {
                    grid: {
                        color: "rgba(0, 0, 0, 0.5)", // Color of the grid lines
                        zeroLineBorderDash: [5, 5], // Dash pattern for the zero line
                        borderWidth: 2, // Width of the y-axis grid lines
                    },
                    type: "category",
                    position: "bottom",
                    title: {
                        display: true,
                        text: "' . $translations['months'] . '",
                        font: {
                            size: 15
                        }
                    }
                },
                y: {
                    
                    ticks: {
                        // Include a dollar sign in the ticks
                        callback: function(value, index, ticks) {
                            return "$ " + value;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: "top",
                    align: "center", // Align the legend to the start of the legend area
                    labels: {
                        font: {
                            size: 25 // Set the desired font size in pixels
                        },
                        padding: 20,
                        boxWidth: 20, // Set the width of the legend box
                        usePointStyle: true, // Use a square point style
                    }
                }
            }
        }
    });
</script>';

    
    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year']) && $_POST['month'] !== 'all_months' && $_POST['branch_name'] === 'all_branches') {
    
    $year = $_POST['year'];
    $month = $_POST['month'];
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $searchResults = array();
    $totalSumRevenue = 0;
    $totalSumExpenses = 0;
    $totalSumProfit = 0;
    
    $query = "SELECT branch , SUM(CASE WHEN type = 'commission' THEN amount_usd ELSE 0 END) AS profit,
                 SUM(CASE WHEN type = 'expenses' THEN amount_usd ELSE 0 END) AS expenses
              FROM receipt  
                 WHERE YEAR(date) = '$year' AND MONTH(date) = '$month' AND (deleted = 0 OR deleted IS NULL) AND branch != 'سەرەکی - رئیسي'
              GROUP BY branch";
          
              $result = mysqli_query($conn, $query);
    
        $branches = [];
        $total_revenue = [];
        $total_expenses = [];
        $total_profit = [];
        
    if ($result->num_rows > 0) {
        echo "<table class='search_table_result_header'>";
        echo "<tr>";
        echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>$type_kurdish $company_name</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>($year) ".$translations['year_of']."</td>";
        echo "<td>($month) ".$translations['month_of']."</td>";
        echo "<td>".$translations['profit_loss']." ".$translations['branches']."</td>";
        echo "<tr>";
        echo "</table>";

        echo "<div class='user_search_table_result'>";
        echo "<table  style = 'margin: auto;'>";
        echo "<thead >";
        echo "<tr>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['profit']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_expenses']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_revenue']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['branch_name']."</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        
    
        while ($row = $result->fetch_assoc()) {
            $branch = $row['branch'];
            $profit = $row['profit'];
            $expenses = $row['expenses'];
            $netProfit = $profit - $expenses;
            $totalSumRevenue += $profit;
            $totalSumExpenses += $expenses;
            $totalSumProfit += $netProfit;
            
            $branches[] = $branch;
            $total_revenue[] = $profit;
            $total_expenses[] = $expenses;
            $total_profit[] = $netProfit;
            
            echo "<tr>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($netProfit, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($expenses, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($profit, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$branch</td>";  // Add this line to display the month
            echo "</tr>";
        }
        
        echo "<tr>";
        echo "<td colspan = '4' style = 'font-size: 20px; height: 20px;'></td>";
        echo "</tr>";
        
        echo "<tr>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumProfit, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumExpenses, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumRevenue, 2) . "</td>";
        echo "<td style = 'font-size: 20px; '>".$translations['total']."</td>";
        echo "</tr>";
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        echo "<canvas style = 'margin: auto' id='branches_month' width='1000' height='300'></canvas>";
    } else {
        echo "<p class='user_search_result_p'>".$translations['no_result_found']."</p>";
    }
    
echo '<script>
    var branches = ' . json_encode($branches) . ';
    var total_revenue = ' . json_encode($total_revenue) . ';
    var total_expenses = ' . json_encode($total_expenses) . ';
    var total_profit = ' . json_encode($total_profit) . ';
    
    var branches_month = document.getElementById("branches_month").getContext("2d");
    var branches_month_chart = new Chart(branches_month, {
        type: "bar",
        data: {
            labels: branches.map(String),
            datasets: [
                {
                    label: "' . $translations['profit'] . '",
                    data: total_profit,
                    borderColor: "#6cc25b",
                    backgroundColor: "#6cc25b", 
                    borderWidth: 2,
                    fill: false
                },
                {
                    label: "' . $translations['expenses'] . '",
                    data: total_expenses,
                    borderColor: "#fa7a6e",
                    backgroundColor: "#fa7a6e", 
                    borderWidth: 2,
                    fill: false
                },
                {
                    label: "' . $translations['revenue'] . '",
                    data: total_revenue,
                    borderColor: "#7db5fa",
                    backgroundColor: "#7db5fa", 
                    borderWidth: 2,
                    fill: false
                }
            ]
        },
        options: {
            scales: {
                x: {
                    grid: {
                        color: "rgba(0, 0, 0, 0.5)", // Color of the grid lines
                        zeroLineBorderDash: [5, 5], // Dash pattern for the zero line
                        borderWidth: 2, // Width of the y-axis grid lines
                    },
                    type: "category",
                    position: "bottom",
                    title: {
                        display: true,
                        text: "' . $translations['branch_name'] . '",
                        font: {
                            size: 15
                        }
                    }
                },
                y: {
                    ticks: {
                        // Include a dollar sign in the ticks
                        callback: function(value, index, ticks) {
                            return "$ " + value;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: "top",
                    align: "center", // Align the legend to the start of the legend area
                    labels: {
                        font: {
                            size: 25 // Set the desired font size in pixels
                        },
                        padding: 20,
                        boxWidth: 20, // Set the width of the legend box
                        usePointStyle: true, // Use a square point style
                    }
                }
            }
        }
    });
</script>';

    
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year']) && $_POST['month'] === 'all_months' && $_POST['branch_name'] !== 'all_branches') {
    
    $year = $_POST['year'];
    $branch = $_POST['branch_name'];
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $searchResults = array();
    $totalSumRevenue = 0;
    $totalSumExpenses = 0;
    $totalSumProfit = 0;
    
    $query = "SELECT branch, 
                 MONTH(date) AS month,
                 SUM(CASE WHEN type = 'commission' THEN amount_usd ELSE 0 END) AS total_revenue,
                 SUM(CASE WHEN type = 'expenses' THEN amount_usd ELSE 0 END) AS total_expenses
              FROM receipt 
                 WHERE branch = '$branch' AND (deleted = 0 OR deleted IS NULL) AND (type = 'commission' OR type = 'expenses') 
              AND YEAR(date) = '$year'
              GROUP BY branch, month";

    $result = $conn->query($query);
    
    $months = [1,2,3,4,5,6,7,8,9,10,11,12];
    $revenue = [];
    $expenses = [];
    $profit = [];
    
    if ($result->num_rows > 0) {
        echo "<table class='search_table_result_header'>";
        echo "<tr>";
        echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>$type_kurdish $company_name</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>($year) ".$translations['year_of']."</td>";
        echo "<td>($branch)".$translations['branch_of']."</td>";
        echo "<td>".$translations['profit_loss']."</td>";
        echo "<tr>";
        echo "</table>";

        echo "<div class='user_search_table_result'>";
        echo "<table  style = 'margin: auto;'>";
        echo "<thead >";
        echo "<tr>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['profit']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_expenses']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['total_revenue']."</th>";
        echo "<th style='max-width: 300px; font-size: 25px;'>".$translations['month_of']."</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        
        while ($row = $result->fetch_assoc()) {
            $branch = $row['branch'];
            $month = $row['month'];
            
            $index = array_search($month, $months) + 1;
            
            $totalRevenue = $row['total_revenue'];
            $totalExpenses = $row['total_expenses'];
            $profitMinusExpenses = $totalRevenue - $totalExpenses;
            $totalSumRevenue += $totalRevenue;
            $totalSumExpenses += $totalExpenses;
            $totalSumProfit += $profitMinusExpenses;
            
            $revenue[$index] = $totalRevenue;
            $expenses[$index] = $totalExpenses;
            $profit[$index] = $profitMinusExpenses;
            
            echo "<tr>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($profitMinusExpenses, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($totalExpenses, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$" . number_format($totalRevenue, 2) . "</td>";
            echo "<td style = 'font-size: 20px;'>$month</td>";  // Add this line to display the month
            echo "</tr>";
        }
        
        echo "<tr>";
        echo "<td colspan = '4' style = 'font-size: 20px; height: 20px;'></td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumProfit, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumExpenses, 2) . "</td>";
        echo "<td style = 'font-size: 20px; background-color: #faffde;'>$" . number_format($totalSumRevenue, 2) . "</td>";
        echo "<td style = 'font-size: 20px; '>".$translations['total']."</td>";
        echo "</tr>";
        echo "</tbody>";
        echo "</table>";
        echo "</div>";
        echo "<canvas style = 'margin: auto' id='branches_months' width='1000' height='300'></canvas>";
    } else {
        echo "<p class='user_search_result_p'>".$translations['no_result_found']."</p>";
    }
    
echo '<script>
    var months = ' . json_encode($months) . ';
    var revenue = ' . json_encode($revenue) . ';
    var expenses = ' . json_encode($expenses) . ';
    var profit = ' . json_encode($profit) . ';

    var branches_months = document.getElementById("branches_months").getContext("2d");
    var branches_months_chart = new Chart(branches_months, {
        type: "bar",
        data: {
            labels: months.map(String),
            datasets: [
                {
                    label: "' . $translations['profit'] . '",
                    data: profit,
                    borderColor: "#6cc25b",
                    backgroundColor: "#6cc25b", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                },
                {
                    label: "' . $translations['expenses'] . '",
                    data: expenses,
                    borderColor: "#fa7a6e",
                    backgroundColor: "#fa7a6e", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                },
                {
                    label: "' . $translations['revenue'] . '",
                    data: revenue,
                    borderColor: "#7db5fa",
                    backgroundColor: "#7db5fa", 
                    borderWidth: 2,
                    fill: false,
                    lineTension: 0.1
                    
                }
            ]
        },
        options: {
            scales: {
                x: {
                    grid: {
                        color: "rgba(0, 0, 0, 0.5)", // Color of the grid lines
                        zeroLineBorderDash: [5, 5], // Dash pattern for the zero line
                        borderWidth: 2, // Width of the y-axis grid lines
                    },
                    type: "category",
                    position: "bottom",
                    title: {
                        display: true,
                        text: "' . $translations['months'] . '",
                        font: {
                            size: 15
                        }
                    }
                },
                y: {
                    ticks: {
                        // Include a dollar sign in the ticks
                        callback: function(value, index, ticks) {
                            return "$ " + value;
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: "top",
                    align: "center", // Align the legend to the start of the legend area
                    labels: {
                        font: {
                            size: 25 // Set the desired font size in pixels
                        },
                        padding: 20,
                        boxWidth: 20, // Set the width of the legend box
                        usePointStyle: true, // Use a square point style
                    }
                }
            }
        }
    });
</script>';
    

} elseif ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['year']) && $_POST['month'] !== 'all_months' && $_POST['branch_name'] !== 'all_branches') {
    
    $branch = $_POST['branch_name'];
    $year = $_POST['year'];
    $month = $_POST['month'];
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $searchResults = array();
    $netamountUSD = $totalcommission = $totalexpenses = 0;
    
    $query = "SELECT * FROM receipt WHERE branch = '$branch' AND (deleted = 0 OR deleted IS NULL) AND (type = 'commission' OR type = 'expenses')";
    $query .= " AND YEAR(date) = '$year' AND MONTH(date) = '$month' ORDER BY CASE WHEN type = 'commission' THEN 1 ELSE 2 END, id";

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
        
        echo "<table class='search_table_result_header'>";
        echo "<tr>";
        echo "<td colspan = '3' style='unicode-bidi: embed; direction: rtl;'>$type_kurdish $company_name</td>";
        echo "</tr>";
        echo "<tr>";
        echo "<td>($year) ".$translations['year_of']."</td>";
        echo "<td>($month) ".$translations['month_of']."</td>";
        echo "<td>($branch) ".$translations['profit_loss_for_branch']."</td>";
        echo "<tr>";
        echo "</table>";

        echo "<div class='user_search_table_result'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th style='max-width: 100px;'>".$translations['amount_usd']."</th>";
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
            } else {
                echo "<td style = 'color: #ad021b;'>-$" . $row['formatted_amount'] . "</td>";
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
        echo "<tr>";
        echo "<td colspan = '6' style = 'font-size: 20px; height: 20px;'></td>";
        echo "</tr>";
        echo "<td colspan='1'></td>";
        echo "<td colspan='1' style = 'background-color: #faffde;'>($" . number_format($netamountUSD, 2) . ") ".$translations['profit']."</td>";
        echo "<td colspan='2' style = 'background-color: #faffde;'>($" . number_format(abs($totalexpenses), 2) . ") ".$translations['total_expenses']."</td>";
        echo "<td colspan='2' style = 'background-color: #faffde;'>($" . number_format($totalcommission, 2) . ") ".$translations['total_revenue']."</td>";
        echo "</table>";
        echo "</div>";
    } else {
        echo "<p class='user_search_result_p'>" . $translations['no_result_found'] . "</p>";
    }
    
} else {
    echo "<p class='user_search_result_p'>".$translations['press_search']."</p>";
}

?>



</body>





</html>