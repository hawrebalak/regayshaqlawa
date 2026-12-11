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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected type from the form
    $selectedType = isset($_POST['type']) ? $_POST['type'] : 'all';

    // Store the selected type in the session
    $_SESSION['selectedType'] = $selectedType;
} else {
    // If the form is not submitted, check if there's a stored value in the session
    $selectedType = isset($_SESSION['selectedType']) ? $_SESSION['selectedType'] : 'all';
}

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
                <td><?php echo $translations['receipt_number']; ?><br><input type="text" id="receipt_number" name="receipt_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                <td style="unicode-bidi: embed; direction: rtl; font-size: 14px;">(<?php echo $translations['name']; ?>) <?php echo $translations['or']; ?> (<?php echo $translations['expenses_receipt_number']; ?>)<br><input type="text" id="name" name="name"></td>
                <td class="type"><?php echo $translations['type_vault']; ?><br>
                    <select name="type" id="type">
                        <option value="all" <?php echo ($selectedType === 'all') ? 'selected' : ''; ?>><?php echo $translations['vault_all']; ?></option>
                        <option value="sell" <?php echo ($selectedType === 'sell') ? 'selected' : ''; ?>><?php echo $translations['vault_sell']; ?></option>
                        <option value="rent" <?php echo ($selectedType === 'rent') ? 'selected' : ''; ?>><?php echo $translations['vault_rent']; ?></option>
                        <option value="commission" <?php echo ($selectedType === 'commission') ? 'selected' : ''; ?>><?php echo $translations['vault_commission']; ?></option>
                        <option value="security_deposit" <?php echo ($selectedType === 'security_deposit') ? 'selected' : ''; ?>><?php echo $translations['vault_security_deposit']; ?></option>
                        <option value="expenses" <?php echo ($selectedType === 'expenses') ? 'selected' : ''; ?>><?php echo $translations['vault_expenses']; ?></option>
                        <option value="other" <?php echo ($selectedType === 'other') ? 'selected' : ''; ?>><?php echo $translations['vault_other']; ?></option>
                    </select>
                </td>
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td class="export_button" ><a  href="receipt_excel.php?from=user_receipt_search&type=<?php echo $selected_type; ?>"><?php echo $translations['generate_excel']; ?><img src="image/excel.png" alt="Generate Excel"></a></td>
            </tr>
        </table>
    </form>
</div>



    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['receipt_number']) || !empty($_POST['name'])) {
        // Retrieve the search parameters
        $receiptnumber = $_POST['receipt_number'];
        $name = $_POST['name'];
        $branch = $_SESSION['branch'];
        $selectedtype = isset($_POST['type']) ? $_POST['type'] : "";
        
        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM receipt WHERE branch = '$branch' AND (deleted = '0' OR deleted IS NULL)";

        if (!empty($receiptnumber)) {
            $query .= " AND receipt_number = '$receiptnumber'";
        }

        if (!empty($name)) {
            $query .= " AND name LIKE '$name%'";
        }
        
        if ($selectedtype !== 'all') {
            $query .= " AND type LIKE '$selectedtype%'";
        }
        
        $query .= " ORDER BY id DESC";
        
        // Execute the SQL query
        $result = $conn->query($query);

        // Display the results if any rows are found
        if ($result->num_rows > 0) {
            echo "<div class='user_search_table_result'>";
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            echo "<th></th>";
            echo "<th>". $translations['receipt_case']. "</th>";
            echo "<th>". $translations['receipt_type']. "</th>";
            echo "<th style='unicode-bidi: embed; direction: rtl; font-size: 13px;'>(". $translations['name']. ") ". $translations['or']. " (". $translations['expenses_receipt_number']. ")</th>";
            echo "<th>". $translations['year']. "</th>";
            echo "<th>". $translations['receipt_number']. "</th>";
            echo "</tr>";
            echo "</thead>";

            while ($row = $result->fetch_assoc()) {
                $receiptnumber = $row['receipt_number'];
                $type = $row['type'];
                $receipt_case = $row['receipt_case'];
                $name = $row['name'];
                $year = $row['year'];
                $id = $row['id'];
                
                if($receipt_case === 'receive'){
                    $receipt_case = $translations['receive'];
                } else {
                    $receipt_case = $translations['give'];
                }
                
                $deleted = $row['deleted'];
                $rowClass = ($deleted == 1) ? 'deleted-row' : ''; // Add 'deleted-row' class if deleted = 1
                echo "<tr class='$rowClass'>";
                echo "<td><div class='button-container'></button><a class='print_button' href='receipt_print.php?id=$id'>". $translations['print']. "</a></div></td>";
                echo "<td>$receipt_case</td>";
                if ($type === 'sell') {
                echo "<td>". $translations['sell_receipt']. "</td>";
                      } elseif ($type === 'rent') {
                echo "<td>". $translations['rent_receipt']. "</td>";
                      } elseif ($type === 'security_deposit') {
                echo "<td>". $translations['security_deposit_receipt']. "</td>";
                      } elseif ($type === 'other') {
                echo "<td>". $translations['other_receipt']. "</td>";
                      } elseif ($type === 'commission') {
                echo "<td>". $translations['commission_receipt']. "</td>";
                      } else {
                echo "<td>". $translations['expenses']. "</td>";
                      }
                echo "<td>$name</td>";
                echo "<td>$year</td>";
                echo "<td>$receiptnumber</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>". $translations['no_receipt_found']. "</p>";
        }

        // Close the database connection
        $conn->close();
    } elseif (empty($_POST['receipt_number']) && empty($_POST['name'])) {
        echo "<p class='search_result_p'>". $translations['fill_one_input']. "</p>";
    }
    ?>

</body>
</html>