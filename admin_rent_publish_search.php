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


$query = "SELECT DISTINCT branch FROM credentials WHERE branch != 'سەرەکی - رئیسي'";
$result = mysqli_query($conn, $query);
$branches = array();
while ($row = mysqli_fetch_assoc($result)) {
    $branches[] = $row['branch'];
}
mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir ='rtl'>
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
                <td><input type="submit" value="<?php echo $translations['search']; ?>"></td>
                <td><?php echo $translations['code']; ?><br><input type="text" id="code" name="code"></td>
                <td class="branch"><?php echo $translations['branch_name']; ?><br><select name="branch">
                        <option value="" disabled selected hidden><?php echo $translations['branch_name']; ?></option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo $branch; ?>"><?php echo $branch; ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td><?php echo $translations['type']; ?><br><input type="text" id="type" name="type"></td>
                <td><?php echo $translations['location']; ?><br><input type="text" id="location" name="location"></td>
                <td><a class = 'back_button' href="admin_database.php"><?php echo $translations['back']; ?></a></td>
            </tr>
        </table>
    </form>
</div>

<script>
        function openPhoto(code,cacheBuster) {
            var photoUrl = 'ask_publish_photos/' + code + '.jpg?version=' + cacheBuster;
            window.open(photoUrl, '_blank');
        }
</script>

<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $location = $_POST['location'];
    $type = $_POST['type'];
    $branch = $_POST['branch'];
    $code = $_POST['code'];
    
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM ask_publish WHERE (`case` = 'rent_publish') AND deleted = 0 AND provided = 0";

    if (!empty($location)) {
        $query .= " AND location LIKE '$location%'";
    }
    
    if (!empty($type)) {
        $query .= " AND type LIKE '$type%'";
    }
    
    if (!empty($branch)) {
        $query .= " AND branch LIKE '$branch%'";
    }
    
    if (!empty($code)) {
        $query .= " AND code LIKE '$code%'";
    }
    
    $query .= " ORDER BY id DESC";
    
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        echo "<div class='user_search_table_result'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>".$translations['photo']."</th>";
        echo "<th>".$translations['branch_name']."</th>";
        echo "<th>".$translations['code']."</th>";
        echo "<th>".$translations['type']."</th>";
        echo "<th>".$translations['apartment_type']."</th>";
        echo "<th>".$translations['location']."</th>";
        echo "<th>".$translations['area']."</th>";
        echo "<th>".$translations['price']."</th>";
        echo "<th>".$translations['exact_location']."</th>";
        echo "<th>".$translations['receipt_employee']."</th>";
        echo "<th>".$translations['employee_phone_number']."</th>";
        echo "<th>".$translations['landlord_name_one']."</th>";
        echo "<th>".$translations['landlord_phone_number']."</th>";
        echo "<th>".$translations['realestate_number']."</th>";
        echo "<th>".$translations['condition']."</th>";
        echo "<th>".$translations['date']."</th>";
        echo "<th>".$translations['note']."</th>";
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
            $realestate_number = $row['realestate_number'];
            $area = $row['area'];
            $price = $row['price'];
            $note = $row['note'];
            $username = $row['username'];
            $exact_location = $row['exact_location'];
            $condition = $row['condition'];
            $code = $row['code'];
            
            $photoFilePath = 'ask_publish_photos/' . $code . '.jpg';
            $photoExists = file_exists($photoFilePath);
            
            $cacheBuster = rand();

            echo "<tr>";
            if ($photoExists) {
                echo "<td class = 'photo_container'>";
                echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                echo "</td>";
            } else {
                echo "<td></td>";
            }
            echo "<td>$branch</td>";
            echo "<td>$code</td>";
            echo "<td>$type</td>";
            echo "<td>$apartment_type</td>";
            echo "<td>$location</td>";
            echo "<td>$area</td>";
            echo "<td>$" .number_format($price). "</td>";
            echo "<td>$exact_location</td>";
            echo "<td>$username_kurdish</td>";
            echo "<td>$contractor_phone_number</td>";
            echo "<td>$name</td>";
            echo "<td>$phone_number</td>";
            echo "<td>$realestate_number</td>";
            echo "<td>$condition</td>";
            echo "<td>$date</td>";
            echo "<td>$note</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='user_search_table_result'>";
        echo "<p class='user_search_result_p'>".$translations['no_publish_found']."</p>";
        echo "</div>";
    }
    $conn->close();
} else {
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $query = "SELECT * FROM ask_publish WHERE (`case` = 'rent_publish') AND deleted = 0 AND provided = 0";
    $query .= " ORDER BY id DESC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        echo "<div class='user_search_table_result'>";
        echo "<table>";
        echo "<thead>";
        echo "<tr>";
        echo "<th>".$translations['photo']."</th>";
        echo "<th>".$translations['branch_name']."</th>";
        echo "<th>".$translations['code']."</th>";
        echo "<th>".$translations['type']."</th>";
        echo "<th>".$translations['apartment_type']."</th>";
        echo "<th>".$translations['location']."</th>";
        echo "<th>".$translations['area']."</th>";
        echo "<th>".$translations['price']."</th>";
        echo "<th>".$translations['exact_location']."</th>";
        echo "<th>".$translations['receipt_employee']."</th>";
        echo "<th>".$translations['employee_phone_number']."</th>";
        echo "<th>".$translations['landlord_name_one']."</th>";
        echo "<th>".$translations['landlord_phone_number']."</th>";
        echo "<th>".$translations['realestate_number']."</th>";
        echo "<th>".$translations['condition']."</th>";
        echo "<th>".$translations['date']."</th>";
        echo "<th>".$translations['note']."</th>";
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
            $realestate_number = $row['realestate_number'];
            $area = $row['area'];
            $price = $row['price'];
            $note = $row['note'];
            $username = $row['username'];
            $exact_location = $row['exact_location'];
            $condition = $row['condition'];
            $code = $row['code'];
            
            $photoFilePath = 'ask_publish_photos/' . $code . '.jpg';
            $photoExists = file_exists($photoFilePath);
            
            $cacheBuster = rand();

            echo "<tr>";
            if ($photoExists) {
                echo "<td class = 'photo_container'>";
                echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                echo "</td>";
            } else {
                echo "<td></td>";
            }
            echo "<td>$branch</td>";
            echo "<td>$code</td>";
            echo "<td>$type</td>";
            echo "<td>$apartment_type</td>";
            echo "<td>$location</td>";
            echo "<td>$area</td>";
            echo "<td>$" .number_format($price). "</td>";
            echo "<td>$exact_location</td>";
            echo "<td>$username_kurdish</td>";
            echo "<td>$contractor_phone_number</td>";
            echo "<td>$name</td>";
            echo "<td>$phone_number</td>";
            echo "<td>$realestate_number</td>";
            echo "<td>$condition</td>";
            echo "<td>$date</td>";
            echo "<td>$note</td>";
            echo "</tr>";
        }
        echo "</table>";
        echo "</div>";
    } else {
        echo "<div class='user_search_table_result'>";
        echo "<p class='user_search_result_p'>".$translations['no_publish_found']."</p>";
        echo "</div>";
    }
}

$conn->close();
?>
</body>
</html>