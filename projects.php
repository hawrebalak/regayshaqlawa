<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['projects_add'] !== 1) {
  header("Location: user_database.php");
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


$project_name_query = "SELECT DISTINCT project_name FROM projects WHERE (deleted = 0)";
$result = mysqli_query($conn, $project_name_query);
$projects = array();
while ($row = mysqli_fetch_assoc($result)) {
    $projects[] = $row['project_name'];
}

mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir = 'rtl'>
<head>
    <title><?php echo $translations['projects_add']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/projects_style.css?v=<?php echo $css_version; ?>">
    <meta charset="UTF-8">
</head>

<body>
<div class="header">
    <h1><?php echo $translations['projects_add']; ?></h1>
</div>

<ul class="navbar">
    <li><a href="#" onclick="checkInput(); return false;"><?php echo $translations['add']; ?></a></li>
    <li><a href="user_database.php"><?php echo $translations['back']; ?></a></li>
    <li><a href="logout.php"><?php echo $translations['logout']; ?></a></li>
</ul>


<form class="projects" id="projects_form" action="projects_save.php" method="POST">
    <table class="projects_table">
        <tbody>
            <tr>
                <td class="project_name">
                    <input type="text" name="project_name" id="project_name" list="projects_list" autocomplete="off" placeholder="<?php echo $translations['project_name']; ?>" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('location').focus()">
                    <datalist id="projects_list">
                        <?php
                        foreach ($projects as $project_name): ?>
                        <option value="<?php echo $project_name; ?>"><?php echo $project_name; ?></option>
                        <?php endforeach; ?>
                    </datalist>
                </td>
                <td><input type="text" name="name" placeholder="<?php echo $translations['project_employee_name']; ?>" id="name" autocomplete="off" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number_1').focus()"></td>
            </tr>
            <tr>
                <td><input type="text" name="location" placeholder="<?php echo $translations['project_location']; ?>" id="location" autocomplete="off" style="unicode-bidi: embed;" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('name').focus()"></td>
                <td><input type="text" name="phone_number_1" placeholder="<?php echo $translations['phone_number_1']; ?>" id="phone_number_1" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" onkeydown="javascript:if (event.keyCode == 13) document.getElementById('phone_number_2').focus()"></td>
            </tr>
            <tr>
                <td></td>
                <td><input type="text" name="phone_number_2" placeholder="<?php echo $translations['phone_number_2']; ?>" id="phone_number_2" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')"></td>

                
            </tr>
        </tbody>
    </table>
</form>

<script>
function checkInput() {
    var location = document.getElementById('location').value;
    var project_name = document.getElementById('project_name').value;
    var name = document.getElementById('name').value;
    var phone_number_1 = document.getElementById('phone_number_1').value;


    var emptyInputs = [];
    var selectedCompany = false;
    
    
    if (project_name === '') {
        emptyInputs.push('(<?php echo $translations['project_name']; ?>)');
    }
    
    if (name === '') {
        emptyInputs.push('(<?php echo $translations['project_employee_name']; ?>)');
    }
    
    
    if (location === '') {
        emptyInputs.push('(<?php echo $translations['project_location']; ?>)');
    }
    

    if (phone_number_1 === '') {
        emptyInputs.push('(<?php echo $translations['phone_number_1']; ?>)');
    }

    if (emptyInputs.length === 0) {
        document.getElementById('projects_form').submit();
    } else {
        var alertMessage = '<?php echo $translations['please_fill_these_inputs']; ?>:\n' + emptyInputs.join(', ');
        alert(alertMessage);
    }
}

</script>

</body>
<footer>
</footer>
</html>
