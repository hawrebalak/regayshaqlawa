<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || ($_SESSION['username'] !== 'admin' && $_SESSION['username'] !== 'accountant')){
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

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$username_kurdish_query = "SELECT DISTINCT username_kurdish FROM credentials WHERE (deleted = 0 OR deleted IS NULL) AND (username != 'admin')";
$result = mysqli_query($conn, $username_kurdish_query);
$usernames_kurdish = array();
while ($row = mysqli_fetch_assoc($result)) {
    $usernames_kurdish[] = $row['username_kurdish'];
}

$branches_query = "SELECT DISTINCT branch FROM credentials WHERE (deleted = 0 OR deleted IS NULL) AND (branch != 'سەرەکی - رئیسي')";
$branches_result = mysqli_query($conn, $branches_query);
$branches = array();
while ($row = mysqli_fetch_assoc($branches_result)) {
    $branches[] = $row['branch'];
}
mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir ='rtl'>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['sms_to_employee']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/projects_realestates_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
  
<div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td class="username_kurdish" colspan='2'><?php echo $translations['employee_name_one']; ?><br>
                    <input type="text" name="username_kurdish" id="username_kurdish" list="usernames_kurdish_list" autocomplete="off" placeholder="<?php echo $translations['employee_name_one']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('branch').focus()">
                    <datalist id="usernames_kurdish_list">
                        <?php
                        foreach ($usernames_kurdish as $username_kurdish): ?>
                        <option value="<?php echo $username_kurdish; ?>"><?php echo $username_kurdish; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td class="branches" colspan='2'><?php echo $translations['branch_name']; ?><br>
                    <input type="text" name="branch" id="branch" list="branches_list" autocomplete="off" placeholder="<?php echo $translations['branch_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="branches_list">
                        <?php
                        foreach ($branches as $branch): ?>
                        <option value="<?php echo $branch; ?>"><?php echo $branch; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['username_kurdish']) || !empty($_POST['branch'])) {
        // Retrieve the search parameters
        $username_kurdish = $_POST['username_kurdish'];
        $branch = $_POST['branch'];

        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM credentials WHERE (deleted = 0 OR deleted IS NULL)";

        if (!empty($username_kurdish)) {
            $query .= " AND username_kurdish LIKE '$username_kurdish%'";
        }

        if (!empty($branch)) {
            $query .= " AND branch LIKE '$branch%'";
        }
        
        $result = $conn->query($query);
        
        
        $username_kurdish_data = array();
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $username_kurdish_data[] = $row;
                
            }
            
        }
        
        usort($username_kurdish_data, function ($a, $b) {
            return strcmp($a['username_kurdish'], $b['username_kurdish']);
            
        });

        if (!empty($username_kurdish_data)) {
            echo "<div class='search_table_result'>";
            echo "<form id='smsForm' action='sms_to_employee.php' method='GET'>";
            echo "<table>";
            echo "<thead>";
            echo "<th>".$translations['branch_name']."</th>";
            echo "<th>".$translations['employee_name']."</th>";
            echo "<th>".$translations['phone_number']."</th>";
            
            echo "<th>";
            echo "<button class='sms_button' type='button' onclick='validateAndSubmit()'>".$translations['send_sms']."</button>";
            echo "<div id='messageBox' style='color: red; font-size: 15px; padding-top: 5px;'></div>";
            echo "<label for='select-all' class='checkbox-label'></label>";
            echo "<input type='checkbox' id='select-all' style='margin: 0 10px;'>";
            echo "<span id='checkbox_count'>0</span>";
            echo "</th>";
            echo "</tr>";
            echo "</thead>";

             foreach ($username_kurdish_data as $row) {
            $username_kurdish = $row['username_kurdish'];
            $branch = $row['branch'];
            $phone_number = $row['contractor_phone_number'];
            $id = $row['id'];

            echo "<tr>";
            echo "<td>$branch</td>";
            echo "<td>$username_kurdish</td>";
            echo "<td>$phone_number</td>";
            echo "<td><input class='check_box individual-checkbox' type='checkbox' name='selected_ids[]' value='$id' ></td>";
            echo "</tr>";
            } 

            echo "</table>";
           
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_result_found']."</p>";
        }

        // Close the database connection
        $conn->close();
    } elseif (empty($_POST['username_kurdish']) && empty($_POST['branch'])) {
        echo "<p class='search_result_p'>".$translations['fill_one_input']."</p>";
    }
    ?>


<script>

function validateAndSubmit() {
    // Get all checkboxes with the name 'selected_ids[]'
    var checkboxes = document.querySelectorAll('input[name="selected_ids[]"]');
    var checked = false;

    // Check if at least one checkbox is checked
    checkboxes.forEach(function (checkbox) {
        if (checkbox.checked) {
            checked = true;
        }
    });

    if (checked) {
        // At least one checkbox is checked, submit the form
        document.getElementById("smsForm").submit();
    } else {
                document.getElementById("messageBox").textContent = "<?php echo $translations['select_names_for_sms']; ?>";


    }
}
    
    
    var selectAllCheckbox = document.getElementById('select-all');

// Get all individual checkboxes
var individualCheckboxes = document.querySelectorAll('.individual-checkbox');

// Get the element to display the count
var checkboxCountElement = document.getElementById('checkbox_count');

// Function to update the checkbox count
function updateCheckboxCount() {
    var checkedCount = 0;
    // Loop through individual checkboxes and count the checked ones
    individualCheckboxes.forEach(function (checkbox) {
        if (checkbox.checked) {
            checkedCount++;
        }
    });
    // Update the count displayed in the element
    checkboxCountElement.textContent = '' + checkedCount + '';
}

// Add an event listener to the "Select All" checkbox
selectAllCheckbox.addEventListener('change', function () {
    // Loop through individual checkboxes and set their checked state
    for (var i = 0; i < individualCheckboxes.length; i++) {
        individualCheckboxes[i].checked = selectAllCheckbox.checked;
    }
    // Update the checkbox count when the "Select All" checkbox changes
    updateCheckboxCount();
});

// Add event listeners to individual checkboxes to update the count when they change
individualCheckboxes.forEach(function (checkbox) {
    checkbox.addEventListener('change', function () {
        updateCheckboxCount();
    });
});

</script>
</body>
</html>