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
?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/contract_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td><span><?php echo $translations['contract_number']; ?></span><br><input style="max-width: 300px;" type="text" id="contract_number" name="contract_number" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>
                <td><span><?php echo $translations['seller_name_one']; ?></span><br><input style="max-width: 300px;" type="text" id="seller_name" name="seller_name"></td>
                <td><span><?php echo $translations['buyer_name_one']; ?></span><br><input style="max-width: 300px;" type="text" id="buyer_name" name="buyer_name"></td>
                <!--<td class = "export_button" style = "width: 100px;"><a href="/export_sell.php"><img  src="/image/excel.png" alt="Excel Logo"></a></td>-->
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['contract_number']) || !empty($_POST['seller_name']) || !empty($_POST['buyer_name'])) {
        // Retrieve the search parameters
        $contractNumber = $_POST['contract_number'];
        $sellerName = $_POST['seller_name'];
        $buyerName = $_POST['buyer_name'];
        $branch = $_SESSION['branch'];

        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM sell_contract WHERE branch = '$branch'";

        if (!empty($contractNumber)) {
            $query .= " AND contract_number = '$contractNumber'";
        }

        if (!empty($sellerName)) {
            $query .= " AND seller_name LIKE '$sellerName%'";
        }
        
        if (!empty($buyerName)) {
            $query .= " AND buyer_name LIKE '$buyerName%'";
        }
        
        $query .= " ORDER BY id DESC";
        // Execute the SQL query
        $result = $conn->query($query);

        // Display the results if any rows are found
        if ($result->num_rows > 0) {
            echo "<div class='search_table_result'>";
            echo "<table>";
            echo "<tr>";
            echo "<th>".$translations['contract_number']."</th>";
            echo "<th>".$translations['year']."</th>";
            echo "<th>".$translations['buyer_name_one']."</th>";
            echo "<th>".$translations['buyer_phone_number']."</th>";
            echo "<th>".$translations['seller_name_one']."</th>";
            echo "<th>".$translations['seller_phone_number']."</th>";
            echo "<th>".$translations['contract_reprint']."</th>";
            
            if ($_SESSION['contract_edit'] === 1){
                echo "<th>".$translations['contract_edit']."</th>";
                
            }
            echo "<th>".$translations['delete_contract']."</th>";
            echo "</tr>";

            while ($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $username = $row['username'];
                $contractnumber = $row['contract_number'];
                $year = $row['year'];
                $sellerName = $row['seller_name'];
                $sellerphonenumber = $row['seller_phone_number'];
                $buyerName = $row['buyer_name'];
                $buyerphonenumber = $row['buyer_phone_number'];
                $deleted = $row['deleted'];
                $last_edit = $row['last_edit'];
                $rowClass = ($deleted == 1) ? 'deleted-row' : ''; // Add 'deleted-row' class if deleted = 1
                echo "<tr class='$rowClass'>";
                echo "<td>$contractnumber</td>";
                echo "<td>$year</td>";
                echo "<td>$buyerName</td>";
                if ($username === $_SESSION['username']) {
                    echo "<td>$buyerphonenumber</td>";
                } else {
                    echo "<td></td>";
                }
                echo "<td>$sellerName</td>";
                if ($username === $_SESSION['username']) {
                    echo "<td>$sellerphonenumber</td>";
                } else {
                    echo "<td></td>";
                }
                
                
                echo "<td><div class='button-container'></button><a class='print_button' href='sell_contract_print_search.php?id=$id'>".$translations['print']."</a></div></td>";
                if ($_SESSION['contract_edit'] === 1 && $_SESSION['username'] == $username) {
                    if ($deleted != 1) {
                        echo "<td><a class='edit_button' href='edit_sell_contract.php?id=$id'><i class='fa fa-pencil'></i></a></td>";
                    } else {
                        echo "<td></td>"; // Empty cell when $deleted is equal to 1
                        }
                } else {
                    echo "<td></td>";
                }
                if ($deleted == 0 && $_SESSION['username'] == $username) {
                    echo "<td><button type='button' class='delete_button' onclick='confirmDelete($id)'>".$translations['delete_contract']."</td>";
                } else {
                    echo "<td></td>";
                }
                
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_contract_found']."</p>";
        }

        // Close the database connection
        $conn->close();
    } elseif (empty($_POST['contract_number']) && empty($_POST['seller_name']) && empty($_POST['buyer_name'])) {
        echo "<p class='search_result_p'>".$translations['fill_one_input']."</p>";
    }
    ?>

<script>
    
    function confirmDelete(id) {
        var confirmDelete = confirm("<?php echo $translations['are_you_sure_to_delete_contract']; ?>");
        if (confirmDelete) {
            // If the user confirms, call the updateDeleted function
            updateDeleted(id);
        }
    }
    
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
    
</script>
</body>
</html>