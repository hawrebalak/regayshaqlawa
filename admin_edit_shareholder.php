<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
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

mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['shareholder_edit']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td style = 'padding: 20px;'><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

<?php

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM credentials WHERE shareholder = '1' AND deleted = 0";
        
    $result = $conn->query($query);

if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table style = 'width: 100vw;'>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['shareholder_delete']."</th>";
    echo "<th>".$translations['edit']."</th>";
    echo "<th>".$translations['shareholder_name_one']."</th>";
    echo "<th>".$translations['phone_number']."</th>";
    echo "<th>".$translations['shareholder_net_bonus']."</th>";
    echo "<th>".$translations['national_id']."</th>";
    echo "<th>".$translations['place']."</th>";
    echo "<th>".$translations['employee_house_number']."</th>";
    echo "<th>Username</th>";
    echo "</tr>";
    echo "</thead>";

    while ($row = $result->fetch_assoc()) {
    $branch_name = $row['branch'];
    $usernamekurdish = $row['username_kurdish'];
    $phone_number = $row['contractor_phone_number'];
    $salary = $row['salary'];
    $gross_bonus = $row['gross_bonus'];
    $net_bonus = $row['net_bonus'];
    $self_bonus = $row['self_bonus'];
    $contractor_national_id_number = $row['contractor_national_id_number'];
    $location = $row['location'];
    $house_number = $row['house_number'];
    $username = $row['username'];
    $password = $row['password'];
    $suspended = $row['suspended'];
    $rowClass = ($suspended == 1) ? 'suspended-row' : '';
    echo "<tbody>";
    echo "<tr>";
    
    echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$username\")'><i class='fa fa-trash-o'></i></button></td>";
    echo "<td><a class='edit_button' href='edit_shareholder.php?username=$username'><i class='fa fa-pencil'></i></a></td>";
    echo "<td>$usernamekurdish</td>";
    echo "<td>$phone_number</td>";
    echo "<td>%$net_bonus</td>";
    echo "<td>$contractor_national_id_number</td>";
    echo "<td>$location</td>";
    echo "<td>$house_number</td>";
    echo "<td>$username</td>";
    echo "</tr>";
    }
    echo "</tbody>";
    echo "</table>";
    echo "</div>";
    } else {
        echo "<p class='search_result_p'>".$translations['no_branch_found']."</p>";
    }


$conn->close();
?>
    
<script>
    
    function updateDeleted(username) {
    if (confirm('<?php echo $translations['are_you_sure_to_delete_name']; ?>')) {
      // Create an XMLHttpRequest object
      var xhr = new XMLHttpRequest();
      xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
          if (xhr.status === 200) {
            // Row deleted successfully, reload the page or perform any other action
            location.reload();
          } else {
            // Handle error
            console.error('Delete request failed.');
          }
        }
      };
      
      // Send a POST request to the PHP script
      xhr.open('POST', 'update_deleted_employee.php');
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.send('username=' + encodeURIComponent(username));
    }
  }
  
  
  
function updateDeletedRow(username) {
        var xhr = new XMLHttpRequest();
        var url = 'update_suspended_employee.php';
        var params = 'username=' + username;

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
