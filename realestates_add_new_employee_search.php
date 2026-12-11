<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
  header("Location: index.php");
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


$query = "SELECT DISTINCT realestate_name FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $query);
$realestates = array();
while ($row = mysqli_fetch_assoc($result)) {
    $realestates[] = $row['realestate_name'];
}
mysqli_close($conn);
?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['realestates_search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/projects_realestates_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
                <td class="realestate_name" colspan='2'><?php echo $translations['realestate_name']; ?><br>
                    <input type="text" name="realestate_name" id="realestate_name" list="realestates_list" autocomplete="off" placeholder="<?php echo $translations['realestate_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="realestates_list">
                        <?php
                        foreach ($realestates as $realestate_name): ?>
                        <option value="<?php echo $realestate_name; ?>"><?php echo $realestate_name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
            </tr>
        </table>
    </form>
</div>

    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['realestate_name'])) {
        // Retrieve the search parameters
        $realestate_name = $_POST['realestate_name'];
        $location = $_POST['location'];
        
        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT DISTINCT location, exact_location, company, realestate_name FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";

        if (!empty($realestate_name)) {
            $query .= " AND realestate_name LIKE '$realestate_name%'";
        }
        
        
        // Execute the SQL query
        $result = $conn->query($query);

        // Display the results if any rows are found
        if ($result->num_rows > 0) {
            echo "<div class='search_table_result'>";
            echo "<table>";
            echo "<tr>";
            echo "<th>".$translations['realestate_add_new_employee']."</th>";
            echo "<th>".$translations['exact_location']."</th>";
            echo "<th>".$translations['location']."</th>";
            echo "<th>".$translations['realestate_name']."</th>";
            echo "<th>".$translations['realestate_type']."</th>";
            echo "</tr>";

            while ($row = $result->fetch_assoc()) {
                $realestate_name = $row['realestate_name'];
                $location = $row['location'];
                $exact_location = $row['exact_location'];
                $company = $row['company'];
                echo "<tr>";
                echo "<td><a class='edit_button' href='realestate_add.php?realestate_name=$realestate_name&location=$location&exact_location=$exact_location&company=$company'><i class='fa fa-pencil'></i></a></td>";
                echo "<td>$exact_location</td>";
                echo "<td>$location</td>";
                echo "<td>$realestate_name</td>";
                if ( $company === 'yes'){
                    echo "<td>".$translations['company']."</td>";
                }else{
                    echo "<td>".$translations['agency']."</td>";
                }
                
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_realestate_found']."</p>";
        }

        // Close the database connection
        $conn->close();
    } elseif (empty($_POST['realestate_name']) && empty($_POST['location'])) {
        echo "<p class='search_result_p'>".$translations['fill_one_input']."</p>";
    }
    ?>

</body>
</html>