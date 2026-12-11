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

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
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

?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['best_employee']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td>
                    <input type="submit" value="<?php echo $translations['search']; ?>">
                </td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
                    </select>
                </td>
                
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
                    <a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a> 
                </td>
            </tr>
        </table>
    </form>
</div>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['month']) && !empty($_POST['year']) && !empty($_POST['branch_name'])) {

    $selected_month = $_POST['month'];
    $selected_year = $_POST['year'];
    $selected_branch = $_POST['branch_name'];
    
    $selected_date = "$selected_year-$selected_month";
    $start_date = "$selected_date-01";
    $end_date = date("Y-m-t", strtotime($start_date));
    

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


echo "<table class='search_table_result_header'>";
            echo "<tr>";
            echo "<td colspan='2' style='direction: rtl;'>";if ($language === 'KU') {echo $type_kurdish;} else {echo $type_arabic;} echo " ";
                                    if ($language === 'KU') {echo $company_name;} else {echo $company_name_arabic;}
            echo "</td>";
            echo "</tr>";
            echo "<tr>";
            echo "<td>".$translations['employee_evaluation_for_branch']." ($selected_branch)</td>";
            echo "<td>".$translations['month_of']." ($selected_month) ".$translations['year_of']." ($selected_year) </td>";
            echo "<tr>";
echo "</table>";

$commission_query = "SELECT username_kurdish, SUM(amount_usd) as total_commission 
                     FROM receipt 
                     WHERE type = 'commission' AND deleted = 0 AND branch = '$selected_branch'
                     AND date BETWEEN '$start_date' AND '$end_date' 
                     GROUP BY username_kurdish 
                     ORDER BY total_commission DESC";
        
$ask_publish_query = "SELECT username_kurdish, COUNT(*) as ask_publish_count
                     FROM ask_publish 
                     WHERE date BETWEEN '$start_date' AND '$end_date' AND branch = '$selected_branch' AND deleted = 0 
                     GROUP BY username_kurdish
                     ORDER BY ask_publish_count DESC";
        
$contracts_query = "SELECT username_kurdish, COUNT(*) as contracts_count
                   FROM (
                       SELECT username_kurdish,branch, date FROM sell_contract WHERE deleted = 0
                       UNION ALL
                       SELECT username_kurdish,branch, date FROM rent_contract WHERE deleted = 0
                   ) combined_contracts
                   WHERE date BETWEEN '$start_date' AND '$end_date' AND branch = '$selected_branch'
                   GROUP BY username_kurdish
                   ORDER BY contracts_count DESC";
       

$commission_result = $conn->query($commission_query);
$ask_publish_result = $conn->query($ask_publish_query);
$contracts_result = $conn->query($contracts_query);

if ($commission_result->num_rows > 0) {
    $usernames = [];
    $commissions = [];
    
    while ($row = $commission_result->fetch_assoc()) {
        $usernames[] = $row["username_kurdish"];
        $commissions[] = $row["total_commission"];
    }
} else {
        
    }
    

if ($ask_publish_result->num_rows > 0) {
    $usernamesAskPublish = [];
    $askPublishCounts = [];
    
    while ($row = $ask_publish_result->fetch_assoc()) {
        $usernamesAskPublish[] = $row["username_kurdish"];
        $askPublishCounts[] = $row["ask_publish_count"];
    }
} else {
        
    }
    
     
if ($contracts_result->num_rows > 0) {
    $usernamesContract = [];
    $contractsCount = [];

    while ($row = $contracts_result->fetch_assoc()) {
        $usernamesContract[] = $row["username_kurdish"];
        $contractsCount[] = $row["contracts_count"];
    }
        
    } else {
        
    }
    
    echo "<div class='user_search_table_result'>";
    echo "<table>";
    echo "<tbody>";
    echo "<tr>";
    echo "<td>".$translations['employee_income']."</td>";
    echo "<td>".$translations['ask_publish']."</td>";
    echo "<td>".$translations['contracts']."</td>";
    echo "</tr>";
    echo "<tr>";
    echo "<td><canvas id='commission_chart'></canvas></td>";
    echo "<td><canvas id='ask_publish_chart'></canvas></td>";
    echo "<td><canvas id='contracts_chart'></canvas></td>";
    echo "</tr>";
    


} else {
    echo "<p class='user_search_result_p'>".$translations['choose_month_year_branch_and_press_search']."</p>";
    echo "<style>#print_button { display: none; }</style>";
}

$conn->close();
?>
    
<script>
    var ctx = document.getElementById('commission_chart').getContext('2d');
    $usernames = [];
    $commissions = [];
    var usernames = <?php echo json_encode($usernames); ?>;
    var commissions = <?php echo json_encode($commissions); ?>;
    if (usernames && commissions) {
    var myChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: usernames.slice(-10),
            datasets: [{
                label: '<?php echo $translations['employee_income']; ?>',
                data: commissions.slice(-10),
                backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 206, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)',
                'rgba(255, 159, 64, 0.5)',
                'rgba(128, 0, 0, 0.5)',
                'rgba(0, 128, 0, 0.5)',
                'rgba(0, 0, 128, 0.5)',
                'rgba(128, 128, 0, 0.5)',
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(128, 0, 0, 1)',
                'rgba(0, 128, 0, 1)',
                'rgba(0, 0, 128, 1)',
                'rgba(128, 128, 0, 1)',
            ],
                borderWidth: 1,
                maxBarThickness: 40
            }]
        },
        options: {
            
            animation: {
                duration: 1500, // Set the duration of the animation in milliseconds
                },
                aspectRatio: 1,
                    
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 25
                                
                            }
                            
                        }
                        
                    }
                    
                }
        }
        
    });
    }
    
    
    $usernames = [];
    $commissions = [];
    var ctx = document.getElementById('ask_publish_chart').getContext('2d');
    var usernames = <?php echo json_encode($usernamesAskPublish); ?>;
    var commissions = <?php echo json_encode($askPublishCounts); ?>;
    if (usernames && commissions) {
    var myChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: usernames.slice(-10),
            datasets: [{
                label: '<?php echo $translations['ask_publish']; ?>',
                data: commissions.slice(-10),
                backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 206, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)',
                'rgba(255, 159, 64, 0.5)',
                'rgba(128, 0, 0, 0.5)',
                'rgba(0, 128, 0, 0.5)',
                'rgba(0, 0, 128, 0.5)',
                'rgba(128, 128, 0, 0.5)',
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(128, 0, 0, 1)',
                'rgba(0, 128, 0, 1)',
                'rgba(0, 0, 128, 1)',
                'rgba(128, 128, 0, 1)',
            ],
                borderWidth: 1,
                maxBarThickness: 40
            }]
        },
        options: {
            
            animation: {
                duration: 1500, // Set the duration of the animation in milliseconds
                },
                aspectRatio: 1,
                
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 25
                                
                            }
                            
                        }
                        
                    }
                    
                }
        }
        
    });
    }
    
     $usernames = [];
    $commissions = [];
    var ctx = document.getElementById('contracts_chart').getContext('2d');
    var usernames = <?php echo json_encode($usernamesContract); ?>;
    var commissions = <?php echo json_encode($contractsCount); ?>;
    if (usernames && commissions) {
    var myChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: usernames.slice(-10),
            datasets: [{
                label: '<?php echo $translations['contracts']; ?>',
                data: commissions.slice(-10),
                backgroundColor: [
                'rgba(255, 99, 132, 0.5)',
                'rgba(54, 162, 235, 0.5)',
                'rgba(255, 206, 86, 0.5)',
                'rgba(75, 192, 192, 0.5)',
                'rgba(153, 102, 255, 0.5)',
                'rgba(255, 159, 64, 0.5)',
                'rgba(128, 0, 0, 0.5)',
                'rgba(0, 128, 0, 0.5)',
                'rgba(0, 0, 128, 0.5)',
                'rgba(128, 128, 0, 0.5)',
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(128, 0, 0, 1)',
                'rgba(0, 128, 0, 1)',
                'rgba(0, 0, 128, 1)',
                'rgba(128, 128, 0, 1)',
            ],
                borderWidth: 1,
                maxBarThickness: 40
            }]
        },
        options: {
            
            animation: {
                duration: 1500, // Set the duration of the animation in milliseconds
                },
                aspectRatio: 1,
                
                plugins: {
                    legend: {
                        labels: {
                            font: {
                                size: 25
                                
                            }
                            
                        }
                        
                    }
                    
                }
        }
        
    });
    }
    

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
