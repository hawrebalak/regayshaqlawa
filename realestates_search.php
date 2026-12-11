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

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}


$realestate_name_query = "SELECT DISTINCT realestate_name FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $realestate_name_query);
$realestates = array();
while ($row = mysqli_fetch_assoc($result)) {
    $realestates[] = $row['realestate_name'];
}

$locations_query = "SELECT DISTINCT location FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";
$locations_result = mysqli_query($conn, $locations_query);
$locations = array();
while ($row = mysqli_fetch_assoc($locations_result)) {
    $locations[] = $row['location'];
}
mysqli_close($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the selected month and year from the form
    $realestate_type = isset($_POST['realestate_type']) ? $_POST['realestate_type'] : '';
    
    // Store the selected values in the session
    $_SESSION['realestate_type'] = $realestate_type;

} else {
    // If the form is not submitted, check if there are stored values in the session
    $realestate_type = isset($_SESSION['realestate_type']) ? $_SESSION['realestate_type'] : '';

}
?>


<!DOCTYPE html>
<html dir ='rtl'>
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
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                
                <td class="branch"><?php echo $translations['company_or_agency']; ?><br><select name="realestate_type">
                    <option value='yes' <?php echo ($realestate_type == 'yes') ? ' selected' : ''; ?>><?php echo $translations['company']; ?></option>
                    <option value='no' <?php echo ($realestate_type == 'no') ? ' selected' : ''; ?>><?php echo $translations['agency']; ?></option>
                    </select>
                </td>
                
                <td class="realestate_name" colspan='2'><?php echo $translations['realestate_name']; ?>
                    <input type="text" name="realestate_name" id="realestate_name" list="realestates_list" autocomplete="off" placeholder="<?php echo $translations['realestate_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="realestates_list">
                        <?php
                        foreach ($realestates as $realestate_name): ?>
                        <option value="<?php echo $realestate_name; ?>"><?php echo $realestate_name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td class="locations" colspan='2'><?php echo $translations['location']; ?>
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="<?php echo $translations['location']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="locations_list">
                        <?php
                        foreach ($locations as $location): ?>
                        <option value="<?php echo $location; ?>"><?php echo $location; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                
                <td><?php echo $translations['phone_number']; ?><br><input type="text" id="phone_number" name="phone_number" ></td>
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

    <?php
    // Check if at least one search parameter is provided
    if (!empty($_POST['realestate_name']) || !empty($_POST['location']) || !empty($_POST['phone_number']) || !empty($_POST['realestate_type'])) {
        // Retrieve the search parameters
        $realestate_name = $_POST['realestate_name'];
        $location = $_POST['location'];
        $phone_number = $_POST['phone_number'];
        $realestate_type = $_POST['realestate_type'];
        
        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM realestates WHERE (deleted = 0 OR deleted IS NULL)";

        if (!empty($realestate_name)) {
            $query .= " AND realestate_name LIKE '$realestate_name%'";
        }

        if (!empty($location)) {
            $query .= " AND location LIKE '$location%'";
        }
        
        if (!empty($realestate_type)) {
            $query .= " AND company LIKE '$realestate_type%'";
        }
        
        if (!empty($phone_number)) {
            $query .= " AND (phone_number_1 LIKE '$phone_number%' OR phone_number_2 LIKE '$phone_number%')";
        }
        
        
        // Execute the SQL query
        $result = $conn->query($query);
        
        
        $realestateData = array();
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $realestateData[] = $row;
                
            }
            
        }
        
        usort($realestateData, function ($a, $b) {
            return strcmp($a['realestate_name'], $b['realestate_name']);
            
        });

        if (!empty($realestateData)) {
            echo "<div class='search_table_result'>";
            echo "<form id='smsForm' action='realestates_send_sms.php' method='GET'>";
            echo "<table>";
            echo "<thead>";
            echo "<th>".$translations['realestate_type']."</th>";
            echo "<th>".$translations['realestate_name']."</th>";
            echo "<th>".$translations['location']."</th>";
            echo "<th>".$translations['exact_location']."</th>";
            echo "<th>".$translations['realestate_employee_name']."</th>";
            echo "<th>".$translations['phone_number_1']."</th>";
            echo "<th>".$translations['phone_number_2']."</th>";
            if ($_SESSION['realestates_sms'] === 1){
            echo "<th>";
            echo "<button class='sms_button' type='button' onclick='validateAndSubmit()'>".$translations['send_sms']."</button>";
            echo "<div id='messageBox' style='color: red; font-size: 15px; padding-top: 5px;'></div>";
            echo "<label for='select-all' class='checkbox-label'></label>";
            echo "<input type='checkbox' id='select-all' style='margin: 0 10px;'>";
            echo "<span id='checkbox_count'>0</span>";
            echo "</th>";
            }
            
            if ($_SESSION['realestates_delete'] === 1){
                echo "<th>".$translations['delete']."</th>";
            }
            echo "</tr>";
            echo "</thead>";

             foreach ($realestateData as $row) {
            $realestate_name = $row['realestate_name'];
            $location = $row['location'];
            $exact_location = $row['exact_location'];
            $name = $row['name'];
            $phone_number_1 = $row['phone_number_1'];
            $phone_number_2 = $row['phone_number_2'];
            $company = $row['company'];
            $id = $row['id'];

            echo "<tr>";
            if ($company === 'yes') {
                echo "<td>".$translations['company']."</td>";
            } else {
                echo "<td>".$translations['agency']."</td>";
            }
            echo "<td>$realestate_name</td>";
            echo "<td>$location</td>";
            echo "<td>$exact_location</td>";
            echo "<td>$name</td>";
            echo "<td>$phone_number_1</td>";
            echo "<td>$phone_number_2</td>";
            if ($_SESSION['realestates_sms'] === 1) {
            echo "<td><input class='check_box individual-checkbox' type='checkbox' name='selected_ids[]' value='$id' ></td>";
            }
            if ($_SESSION['realestates_delete'] === 1) {
                echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$id\")'><i class='fa fa-trash-o'></i></button></td>";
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


function updateDeleted(id) {
    if (confirm('<?php echo $translations['are_you_sure_to_delete_name']; ?>')) {

      var xhr = new XMLHttpRequest();
      xhr.onreadystatechange = function() {
        if (xhr.readyState === XMLHttpRequest.DONE) {
          if (xhr.status === 200) {

            location.reload();
          } else {

            console.error('Delete request failed.');
          }
        }
      };
      
      xhr.open('POST', 'update_deleted_realestates.php');
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.send('id=' + encodeURIComponent(id));
    }
  }
</script>
</body>
</html>