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

$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}
mysqli_close($conn);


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
    <title><?php echo $translations['employee_edit']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/receipt_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
    
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch_name">
                        <?php foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"<?php echo ($selected_branch == $branch) ? ' selected' : ''; ?>><?php echo $branch; ?></option><?php endforeach; ?>
                    </select>
                </td>
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

<?php
if (!empty($_POST['branch_name'])) {
    
    $branch_name = $_POST['branch_name'];
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM credentials WHERE username <> 'admin' AND deleted = 0 AND username != 'accountant' AND shareholder = 0";

    if (!empty($branch_name)) {
    $query .= " AND branch LIKE '$branch_name%'";
    }
        
    $result = $conn->query($query);

if ($result->num_rows > 0) {
    
    
    
    echo "<div class='search_table_result'>";
    echo "<table>";
    echo "<thead>";
    echo "<tr>";
    echo "<th>".$translations['national_id']."</th>";
    echo "<th>".$translations['delete_employee']."</th>";
    echo "<th>".$translations['employee_edit']."</th>";
    echo "<th>".$translations['employee_freeze']." <br> ".$translations['from_login']."</th>";
    echo "<th>".$translations['branch_name']."</th>";
    echo "<th>".$translations['employee_name_one']."</th>";
    echo "<th>".$translations['phone_number']."</th>";
    echo "<th>".$translations['basic_salary']."</th>";
    echo "<th>".$translations['employee_bonus']." <br> ".$translations['from_gross_bonus']."</th>";
    /*echo "<th>".$translations['employee_bonus']." <br> ".$translations['from_net_bonus']."</th>";*/
    echo "<th>".$translations['employee_bonus']." <br> ".$translations['from_self_bonus']."</th>";
    echo "<th>".$translations['employee_national_id']."</th>";
    echo "<th>".$translations['employee_location']."</th>";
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
    $self_income = $row['self_income'];
    $self_bonus_add = $row['self_bonus_add'];
    
    $contractor_national_id_number = $row['contractor_national_id_number'];
    $location = $row['location'];
    $house_number = $row['house_number'];
    $username = $row['username'];
    $password = $row['password'];
    $suspended = $row['suspended'];
    $rowClass = ($suspended == 1) ? 'suspended-row' : '';
    
    $photoFilePath = 'employee_id/' . $username . '.pdf';
    $photoExists = file_exists($photoFilePath);
            
    $cacheBuster = rand();
            
            
    echo "<tbody>";
    echo "<tr>";
    if ($photoExists) {
        echo "<td><button type='button' class='photo_button' onclick='openPhoto(\"$username\", \"$cacheBuster\")'><img src='/image/pdf.png' class='button-icon'></button></td>";
    } else {
        echo "<td></td>";
    }
    echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$username\")'><i class='fa fa-trash-o'></i></button></td>";
    echo "<td><a class='edit_button' href='edit_user.php?username=$username'><i class='fa fa-pencil'></i></a></td>";
    $toggleIcon = ($suspended == 1) ? 'fa-toggle-off' : 'fa-toggle-on'; // Set the appropriate icon
    $toggleClass = ($suspended == 1) ? 'toggle-off' : 'toggle-on'; // Set the appropriate class
    echo "<td><button class='suspend_button $toggleClass' type='button' onclick='updateDeletedRow(\"$username\")'><i class='fa $toggleIcon'></i></button></td>";
    echo "<td>$branch_name</td>";
    echo "<td>$usernamekurdish</td>";
    echo "<td>$phone_number</td>";
    echo "<td>$$salary</td>";
    echo "<td>%$gross_bonus</td>";
    /*echo "<td>%$net_bonus</td>";*/
    echo "<td>%$self_bonus</td>";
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

// Close the database connection
    $conn->close();
} elseif (empty($_POST['branch_name'])) {
    echo "<p class='search_result_p'>".$translations['choose_branch']."</p>";
}
?>
    
<script>
    
    function updateDeleted(username) {
    if (confirm('<?php echo $translations['are_you_sure_to_delete_employee']; ?>')) {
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


function openPhoto(username,cacheBuster) {
        // Assuming the file name is 'photo.jpg' and located in the 'ask_publish_photos' folder
        var photoUrl = 'employee_id/' + username + '.pdf?version=' + cacheBuster;

        // Open the photo in a new tab
        window.open(photoUrl, '_blank');
    }


</script>




</body>
</html>
