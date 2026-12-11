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


$project_name_query = "SELECT DISTINCT project_name FROM projects WHERE (deleted = 0 OR deleted IS NULL)";
$result = mysqli_query($conn, $project_name_query);
$projects = array();
while ($row = mysqli_fetch_assoc($result)) {
    $projects[] = $row['project_name'];
}

$locations_query = "SELECT DISTINCT location FROM projects WHERE (deleted = 0 OR deleted IS NULL)";
$locations_result = mysqli_query($conn, $locations_query);
$locations = array();
while ($row = mysqli_fetch_assoc($locations_result)) {
    $locations[] = $row['location'];
}

?>


<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['projects_search']; ?></title>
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
                <td><?php echo $translations['phone_number']; ?><br><input type="text" id="phone_number" name="phone_number" ></td>
                <td class="locations" colspan='2'><?php echo $translations['project_location']; ?>
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="<?php echo $translations['project_location']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="locations_list">
                        <?php
                        foreach ($locations as $location): ?>
                        <option value="<?php echo $location; ?>"><?php echo $location; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td class="project_name" colspan='2'><?php echo $translations['project_name']; ?>
                    <input type="text" name="project_name" id="project_name" list="projects_list" autocomplete="off" placeholder="<?php echo $translations['project_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="projects_list">
                        <?php
                        foreach ($projects as $project_name): ?>
                        <option value="<?php echo $project_name; ?>"><?php echo $project_name; ?></option>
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
    if (!empty($_POST['project_name']) || !empty($_POST['location']) || !empty($_POST['phone_number'])) {
        // Retrieve the search parameters
        $project_name = $_POST['project_name'];
        $location = $_POST['location'];
        $phone_number = $_POST['phone_number'];
        
        require_once('special/database_connection.php');
        $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
        mysqli_set_charset($conn, "utf8");
        // Check the database connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Construct the SQL query based on the search parameters
        $query = "SELECT * FROM projects WHERE (deleted = 0)";

        if (!empty($project_name)) {
            $query .= " AND project_name LIKE '$project_name%'";
        }

        if (!empty($location)) {
            $query .= " AND location LIKE '$location%'";
        }
        if (!empty($phone_number)) {
            $query .= " AND (phone_number_1 LIKE '$phone_number%' OR phone_number_2 LIKE '$phone_number%')";
        }
        
        
        // Execute the SQL query
        $result = $conn->query($query);

        // Display the results if any rows are found
        if ($result->num_rows > 0) {
            echo "<div class='search_table_result'>";
            echo "<table>";
            echo "<thead>";
            echo "<tr>";
            if ($_SESSION['projects_delete'] === 1){
                echo "<th>".$translations['delete']."</th>";
            }
            echo "<th>".$translations['phone_number_2']."</th>";
            echo "<th>".$translations['phone_number_1']."</th>";
            echo "<th>".$translations['project_employee_name']."</th>";
            echo "<th>".$translations['project_location']."</th>";
            echo "<th>".$translations['project_name']."</th>";
            echo "</tr>";
            echo "</thead>";

            while ($row = $result->fetch_assoc()) {
                $project_name = $row['project_name'];
                $name = $row['name'];
                $location = $row['location'];
                $phone_number_1 = $row['phone_number_1'];
                $phone_number_2 = $row['phone_number_2'];
                $id = $row['id'];
                echo "<tr>";
                if ($_SESSION['projects_delete'] === 1){
                    echo "<td><button class='delete_button' type='button' onclick='updateDeleted(\"$id\")'><i class='fa fa-trash-o'></i></button></td>";
                }
                echo "<td>$phone_number_2</td>";
                echo "<td>$phone_number_1</td>";
                echo "<td>$name</td>";
                echo "<td>$location</td>";
                echo "<td>$project_name</td>";
                echo "</tr>";
            }

            echo "</table>";
            echo "</div>";
        } else {
            echo "<p class='search_result_p'>".$translations['no_project_found']."</p>";
        }

        // Close the database connection
        $conn->close();
    } elseif (empty($_POST['project_name']) && empty($_POST['location'])) {
        echo "<p class='search_result_p'>".$translations['fill_one_input']."</p>";
    }
    ?>
<script>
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
      
      xhr.open('POST', 'update_deleted_projects.php');
      xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
      xhr.send('id=' + encodeURIComponent(id));
    }
  }
    
    
    
</script>
</body>
</html>