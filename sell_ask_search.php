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
<html dir='rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/ask_publish_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>

</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td colspan="3"><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td><?php echo $translations['type']; ?><br><input type="text" id="type" name="type"></td>
                <td><?php echo $translations['location']; ?><br><input type="text" id="location" name="location"></td>
                <td rowspan="2"><a class='back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>



<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $location = $_POST['location'];
    $type = $_POST['type'];
    $branch = $_SESSION['branch'];

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    // Check the database connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Construct the SQL query based on the search parameters
    $query = "SELECT * FROM ask_publish WHERE `case` = 'sell_ask' AND deleted = 0 AND provided = 0";
    
    mysqli_query($conn, $sql);

    if (!empty($location)) {
        $query .= " AND location LIKE '$location%'";
    }
    
    if (!empty($type)) {
        $query .= " AND type LIKE '$type%'";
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
       echo "<th>".$translations['branch_name']."</th>";
       echo "<th>".$translations['date']."</th>";
       echo "<th>".$translations['receipt_employee']."</th>";
       echo "<th>".$translations['employee_phone_number']."</th>";
       echo "<th>".$translations['location']."</th>";
       echo "<th>".$translations['exact_location']."</th>";
       echo "<th>".$translations['type']."</th>";
       echo "<th>".$translations['area']."</th>";
       echo "<th>".$translations['apartment_type']."</th>";
       echo "<th>".$translations['requestor_name']."</th>";
       echo "<th>".$translations['requestor_phone_number']."</th>";
       echo "<th>".$translations['price']."</th>";
       echo "<th>".$translations['note']."</th>";
       echo "<th></th>";
       echo "<th>".$translations['delete']."</th>";
       echo "</tr>";
       echo "</thead>";

        while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $branch = $row['branch'];
            $date = $row['date'];
            $username_kurdish = $row['username_kurdish'];
            $name = $row['name'];
            $phone_number = $row['phone_number'];
            $type = $row['type'];
            $apartment_type = $row['apartment_type'];
            $contractor_phone_number = $row['contractor_phone_number'];
            $location = $row['location'];
            $exact_location = $row['exact_location'];
            $condition= $row['condition'];
            $area = $row['area'];
            $price = $row['price'];
            $note = $row['note'];
            $username = $row['username'];
            
            echo "<tr>";
    echo "<td>$branch</td>";
    echo "<td>$date</td>";
    echo "<td>$username_kurdish</td>";
    echo "<td>$contractor_phone_number</td>";
    echo "<td>$location</td>";
    echo "<td>$exact_location</td>";
    echo "<td>$type</td>";
    echo "<td>$area</td>";
    echo "<td>$apartment_type</td>";
    if ($username === $_SESSION['username']) {
        echo "<td>$name</td>";
    } else {
        echo "<td></td>";
    }
    if ($username === $_SESSION['username']) {
        echo "<td>$phone_number</td>";
    } else {
        echo "<td></td>";
    }
    echo "<td>$$price</td>";
    echo "<td>$note</td>";
    if ($_SESSION['username'] === $username) {
        echo "<td><button type='button' class='provided_button' onclick='updateProvided(\"$id\")'>".$translations['provided']."</button></td>";
    } else {
        echo "<td></td>";
    }
    if ($_SESSION['username'] === $username) {
        echo "<td><button type='button' class='delete_button' onclick='updateDeleted(\"$id\")'><i class='fa fa-trash-o'></i></button></td>";
    } else {
        echo "<td></td>";
    }
echo "</tr>";

        }

        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='user_search_table_result'>";
        echo "<p class='user_search_result_p'>".$translations['no_ask_found']."</p>";
        echo "</div>";
    }

    // Close the database connection
    $conn->close();
} else {
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    // Check the database connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Construct the SQL query based on the search parameters
    $query = "SELECT * FROM ask_publish WHERE `case` = 'sell_ask' AND deleted = 0 AND provided = 0";
    

    $query .= " ORDER BY id DESC";
    
    // Execute the SQL query
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        echo "<div class='user_search_table_result'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
       echo "<th>".$translations['branch_name']."</th>";
       echo "<th>".$translations['date']."</th>";
       echo "<th>".$translations['receipt_employee']."</th>";
       echo "<th>".$translations['employee_phone_number']."</th>";
       echo "<th>".$translations['location']."</th>";
       echo "<th>".$translations['exact_location']."</th>";
       echo "<th>".$translations['type']."</th>";
       echo "<th>".$translations['area']."</th>";
       echo "<th>".$translations['apartment_type']."</th>";
       echo "<th>".$translations['requestor_name']."</th>";
       echo "<th>".$translations['requestor_phone_number']."</th>";
       echo "<th>".$translations['price']."</th>";
       echo "<th>".$translations['note']."</th>";
       echo "<th></th>";
       echo "<th>".$translations['delete']."</th>";
       echo "</tr>";
       echo "</thead>";

        while ($row = $result->fetch_assoc()) {
            $id = $row['id'];
            $branch = $row['branch'];
            $date = $row['date'];
            $username_kurdish = $row['username_kurdish'];
            $name = $row['name'];
            $phone_number = $row['phone_number'];
            $type = $row['type'];
            $apartment_type = $row['apartment_type'];
            $contractor_phone_number = $row['contractor_phone_number'];
            $location = $row['location'];
            $exact_location = $row['exact_location'];
            $condition= $row['condition'];
            $area = $row['area'];
            $price = $row['price'];
            $note = $row['note'];
            $username = $row['username'];
            
            
    
    
            echo "<tr>";
    echo "<td>$branch</td>";
    echo "<td>$date</td>";
    echo "<td>$username_kurdish</td>";
    echo "<td>$contractor_phone_number</td>";
    echo "<td>$location</td>";
    echo "<td>$exact_location</td>";
    echo "<td>$type</td>";
    echo "<td>$area</td>";
    echo "<td>$apartment_type</td>";
    if ($username === $_SESSION['username']) {
        echo "<td>$name</td>";
    } else {
        echo "<td></td>";
    }
    if ($username === $_SESSION['username']) {
        echo "<td>$phone_number</td>";
    } else {
        echo "<td></td>";
    }
    echo "<td>$$price</td>";
    echo "<td>$note</td>";
    if ($_SESSION['username'] === $username) {
        echo "<td><button type='button' class='provided_button' onclick='updateProvided(\"$id\")'>".$translations['provided']."</button></td>";
    } else {
        echo "<td></td>";
    }
    if ($_SESSION['username'] === $username) {
        echo "<td><button type='button' class='delete_button' onclick='updateDeleted(\"$id\")'><i class='fa fa-trash-o'></i></button></td>";
    } else {
        echo "<td></td>";
    }
echo "</tr>";

        }

        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='user_search_table_result'>";
        echo "<p class='user_search_result_p'>".$translations['no_ask_found']."</p>";
        echo "</div>";
    }
    $conn->close();
}


?>

<script>
        function updateDeleted(id) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'update_deleted_ask_publish.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // The request was successful, you can handle any response here if needed.
                    // For example, you can update the table without a page reload.
                    // Here, we will just reload the page to reflect the changes.
                    location.reload();
                }
            };
            xhr.send('id=' + encodeURIComponent(id));
        }
        
        function updateProvided(id) {
            var xhr = new XMLHttpRequest();
            xhr.open('POST', 'update_provided_ask_publish.php', true);
            xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    // The request was successful, you can handle any response here if needed.
                    // For example, you can update the table without a page reload.
                    // Here, we will just reload the page to reflect the changes.
                    location.reload();
                }
            };
            xhr.send('id=' + encodeURIComponent(id));
        }
</script>

</body>
</html>