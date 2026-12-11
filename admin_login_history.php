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


$names_query = "SELECT DISTINCT username_kurdish FROM credentials WHERE (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $names_query);
$names = array();
while ($row = mysqli_fetch_assoc($result)) {
    $names[] = $row['username_kurdish'];
}
mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title>مێژووی داخل بوونی کارمەند</title>
    <link rel="stylesheet" href="/css/admin_search_style.css">
</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="گەڕان"></td>
                <td class="name" colspan='2'>ناوی کارمەند
                    <input type="text" name="name" id="name" list="names_list" autocomplete="off" placeholder="ناوی کارمەند">
                    <datalist id="names_list">
                        <?php
                        foreach ($names as $name): ?>
                        <option value="<?php echo $name; ?>"><?php echo $name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td><a class = 'back_button' href="admin_database.php">گەڕانەوە</a></td>
            </tr>
        </table>
    </form>
</div>

<?php
if (!empty($_POST['name'])) {
    
    $name = $_POST['name'];
        
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

// Construct the SQL query based on the search parameters
    $query = "SELECT * FROM login_history WHERE 1=1";
    
mysqli_query($conn, "DELETE FROM login_history WHERE date < DATE_SUB(NOW(), INTERVAL 3 MONTH)");


if (!empty($name)) {
    $query .= " AND username_kurdish LIKE '$name%'";
    }
        
    $query .= " ORDER BY id DESC";

    $result = $conn->query($query);

// Display the results if any rows are found
if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>لق</th>";
    echo "<th>ناوی کارمەند</th>";
    echo "<th>ژ. مۆبایلی کارمەند</th>";
    echo "<th>بەروار</th>";
    echo "<th>کات</th>";
    echo "<th>IP ADDRESS</th>";
    echo "<th>ئامێر</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = $result->fetch_assoc()) {
    $branch = $row['branch'];
    $name = $row['username_kurdish'];
    $phone_number = $row['contractor_phone_number'];
    $date = $row['date'];
    $time = $row['time'];
    $ip_address = $row['ip_address'];
    $device = $row['user_agent'];
    
    
    echo "<tbody>";
    echo "<tr>";
    echo "<td>$branch</td>";
    echo "<td>$name</td>";
    echo "<td>$phone_number</td>";
    echo "<td>$date</td>";
    echo "<td>$time</td>";
    echo "<td>$ip_address</td>";
    echo "<td>$device</td>";
    echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    } else {
        echo "<p class='search_result_p'>هیچ ئەنجامێک نەدۆزرایەوە</p>";
    }

// Close the database connection
    $conn->close();
} elseif (empty($_POST['name'])) {
    echo "<p class='search_result_p'>ناوی کارمەند هەڵبژێرە</p>";
}
?>


</body>
</html>
