<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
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
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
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
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
            </tr>
        </table>
    </form>
</div>

<?php

$session_username = $_SESSION['username'];
$selected_year = isset($_POST['year']) ? $_POST['year'] : $selected_year;
        
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM sms WHERE username = '$session_username' AND YEAR(date) = '$selected_year'";
        
$query .= " ORDER BY id DESC";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    echo "<div class='user_search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>". $translations['sms_text']. "</th>";
    echo "<th>". $translations['phone_number']. "</th>";
    echo "<th>". $translations['time']. "</th>";
    echo "<th>". $translations['date']. "</th>";
    echo "</tr>";
    echo "</thead>";
    
    while ($row = $result->fetch_assoc()) {
        $phone_number = $row['phone_number'];
        $sms_text = $row['sms_text'];
        $date = $row['date'];
        $time = $row['time'];
        $username = $row['username'];

                echo "<td>$sms_text</td>";
                echo "<td>$phone_number</td>";
                echo "<td>$time</td>";
                echo "<td>$date</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>". $translations['no_sms_found']. "</p>";
        }

        // Close the database connection
        $conn->close();
    ?>

</body>
</html>