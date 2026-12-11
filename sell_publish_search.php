<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
  header("Location: index.php");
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

$locations_query = "SELECT DISTINCT location FROM ask_publish WHERE (deleted = 0) AND (`case` = 'sell_publish')";
$locations_result = mysqli_query($conn, $locations_query);
$locations = array();
while ($row = mysqli_fetch_assoc($locations_result)) {
    $locations[] = $row['location'];
}


mysqli_close($conn);
?>


<!DOCTYPE html>
<html dir="rtl">
<head>
    <meta charset="UTF-8">
    <title><?php echo $translations['search']; ?></title>
    <?php require_once('css/css_version.php'); ?>
    <link rel="stylesheet" href="/css/ask_publish_search_style.css?v=<?php echo $css_version; ?>">
    <script src="https://kit.fontawesome.com/10e2a3439d.js" crossorigin="anonymous"></script>
</head>
<body>
<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['location']) || isset($_POST['type']) || isset($_POST['code']))) {
    
    $location = $_POST['location'];
    $type = $_POST['type'];
    $branch = $_SESSION['branch'];
    $code = $_POST['code'];

    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = "SELECT * FROM ask_publish WHERE `case` = 'sell_publish' AND deleted = 0 AND provided = 0";

    if (!empty($location)) {
        $query .= " AND location LIKE '$location%'";
    }
    
    if (!empty($type)) {
        $query .= " AND type LIKE '$type%'";
    }
    
    if (!empty($code)) {
        $query .= " AND code LIKE '$code%'";
    }
    
    $query .= " ORDER BY id DESC";
    
    $result = $conn->query($query);
    
    echo '
    <div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="' . $translations['search'] . '"></td>
                <td>' . $translations['code'] . '<br><input type="text" id="code" name="code"></td>
                <td>' . $translations['type'] . '<br><input type="text" id="type" name="type"></td>
                <td class="location">' . $translations['location'] . '
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="' . $translations['location'] . '" onkeydown="javascript:if (event.keyCode == 13) document.getElementById(\'exact_location\').focus()">
                    <datalist id="locations_list">';
                        foreach ($locations as $location) {
                            echo '<option value="' . $location . '">' . $location . '</option>';
                        }
                    echo '</datalist>
                </td>
                <td><a class="back_button" href="admin_database.php">' . $translations['back'] . '</a></td>
            </tr>
        </table>
    </form>
    </div>';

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
        echo "<th>".$translations['sell_price']."</th>";
        echo "<th>".$translations['exact_location']."</th>";
        echo "<th>".$translations['receipt_employee']."</th>";
        echo "<th>".$translations['employee_phone_number']."</th>";
        echo "<th>".$translations['seller_name_one']."</th>";
        echo "<th>".$translations['seller_phone_number']."</th>";
        echo "<th>".$translations['realestate_number']."</th>";
        echo "<th>".$translations['condition']."</th>";
        echo "<th>".$translations['date']."</th>";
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
            echo "<form method='POST' action='sell_publish_search.php'>";
            if ($photoExists) {
                echo "<td class = 'photo_container'>";
                
                if ($username === $_SESSION['username']) {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code'>".$translations['change_photo']."</button>";
                } else {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' disabled value='$code' style='opacity: 0.3;'>".$translations['change_photo']."</button>";
                }
                
                echo "</td>";
                
            } else {
                echo "<td class = 'photo_container'>";
                
                if ($username === $_SESSION['username']) {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")' disabled style='opacity: 0.3;'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code'>".$translations['change_photo']."</button>";
                } else {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")' disabled style='opacity: 0.3;'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code' disabled style='opacity: 0.3;'>".$translations['change_photo']."</button>";
                }
                
                echo "</td>";
            }
            
            echo "</form>";
            echo "<td>$branch</td>";
            echo "<td>$code</td>";
            echo "<td>$type</td>";
            echo "<td>$apartment_type</td>";
            echo "<td>$location</td>";
            echo "<td>$area</td>";
            echo "<td>$$price</td>";
            echo "<td>$exact_location</td>";
            echo "<td>$username_kurdish</td>";
            echo "<td>$contractor_phone_number</td>";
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
            
            echo "<td>$realestate_number</td>";
            echo "<td>$condition</td>";
            echo "<td>$date</td>";
            echo "<td>$note</td>";
            if ($_SESSION['username'] === $username) {
                echo "<td><button type='button' class='provided_button' onclick='updateProvided(\"$id\")'>".$translations['sold']."</button></td>";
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
        echo "<p class='user_search_result_p'>".$translations['no_publish_found']."</p>";
        echo "</div>";
    }
    
    $conn->close();
    
} elseif (isset($_POST['photo_code']) && !isset($_FILES['photo'])) {
    $code = $_POST['photo_code'];

    echo '
    <div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td style="padding: 10px;"><a class="back_button" href="sell_publish_search.php">' . $translations['back'] . '</a></td>
            </tr>
        </table>
    </form>
    </div>';

    echo '
    <form class="sell_publish" id="sell_publish_form" action="sell_publish_search.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="photo_code" value="' . $code . '">
    <table class="ask_publish_table">
        <tbody>
            <tr>
                <td>
                    <label for="photo" class="custom-upload-btn"><img src="/image/camera.png" class="button-icon-new"></label>
                    <input type="file" name="photo" id="photo" accept="image/*" onchange="displayFileInfo(this); validateFile(this);">
                    <div id="file-info" style="direction: rtl;"></div>
                    <div id="file-error"></div>
                </td>
            </tr>
            <tr id="submit-row" style="display: none;">
                <td>
                    <input type="submit" value="' . $translations['upload_photo'] . '" onclick = "please_wait()">
                </td>
            </tr>
            <td>
                <p id = "please_wait" style="display: none;"> ' . $translations['please_wait'] . ' </p>
            </td>
        </tbody>
    </table>
    </form>
    ';

    echo '
    <script>
        document.getElementById("photo").addEventListener("change", function () {
            validateFile(this);
        });

        function validateFile(input) {
            var fileInput = input;
            var fileSize = fileInput.files[0].size;

            var maxSize = 5 * 1024 * 1024; // 5 megabytes

            var fileInfo = document.getElementById("file-info");
            var fileError = document.getElementById("file-error");
            var submitRow = document.getElementById("submit-row");

            if (fileSize > maxSize) {
                fileInfo.innerHTML = "";
                fileError.innerHTML = "' . $translations['photo_size_limit'] . '";
                // Clear the file input
                fileInput.value = "";
                // Hide the submit button
                submitRow.style.display = "none";
            } else {
                fileError.innerHTML = "";
                fileInfo.innerHTML = "File size: " + (fileSize / 1024 / 1024).toFixed(2) + " MB";
                // Show the submit button
                submitRow.style.display = "table-row";
            }
        }
        
        function please_wait(){
            var please_wait = document.getElementById("please_wait");
            please_wait.style.display = "block";
        }
    </script>
    ';

} elseif (isset($_POST['photo_code']) && isset($_FILES['photo'])){
    $code = $_POST['photo_code'];

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $uploadDir = 'ask_publish_photos/';
        
        // Construct paths for the existing and new files
        $existingFile = $uploadDir . $code . '.jpg';
        $uploadFile = $existingFile; // Keep the same name for the new file
        
        // Check if the file exists before unlinking
        if (file_exists($existingFile)) {
            // Unlink the existing file
            if (unlink($existingFile)) {
                echo 'File successfully unlinked.';
            } else {
                echo 'Error unlinking file.';
            }
        }

        // Move the uploaded file to the destination folder
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
            header('Location: sell_publish_search.php');
            exit();
        } else {
            echo 'Error uploading file.';
        }
    } else {
        echo 'No file uploaded or an error occurred.';
    }
} else {
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    // Check the database connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    
    $query = "SELECT * FROM ask_publish WHERE `case` = 'sell_publish' AND deleted = 0 AND provided = 0";
    $query .= " ORDER BY id DESC";
    $result = $conn->query($query);

    echo '
    <div class="search_container">
    <form method="POST" action="">
        <table class="seach_table">
            <tr class="search_table_input">
                <td><input type="submit" value="' . $translations['search'] . '"></td>
                <td>' . $translations['code'] . '<br><input type="text" id="code" name="code"></td>
                <td>' . $translations['type'] . '<br><input type="text" id="type" name="type"></td>
                <td class="location">' . $translations['location'] . '
                    <input type="text" name="location" id="location" list="locations_list" autocomplete="off" placeholder="' . $translations['location'] . '" onkeydown="javascript:if (event.keyCode == 13) document.getElementById(\'exact_location\').focus()">
                    <datalist id="locations_list">';
                        foreach ($locations as $location) {
                            echo '<option value="' . $location . '">' . $location . '</option>';
                        }
                    echo '</datalist>
                </td>
                <td><a class="back_button" href="admin_database.php">' . $translations['back'] . '</a></td>
            </tr>
        </table>
    </form>
    </div>';
    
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
        echo "<th>".$translations['sell_price']."</th>";
        echo "<th>".$translations['exact_location']."</th>";
        echo "<th>".$translations['receipt_employee']."</th>";
        echo "<th>".$translations['employee_phone_number']."</th>";
        echo "<th>".$translations['seller_name_one']."</th>";
        echo "<th>".$translations['seller_phone_number']."</th>";
        echo "<th>".$translations['realestate_number']."</th>";
        echo "<th>".$translations['condition']."</th>";
        echo "<th>".$translations['date']."</th>";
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
            echo "<form method='POST' action='sell_publish_search.php'>";
            if ($photoExists) {
                echo "<td class = 'photo_container'>";
                
                if ($username === $_SESSION['username']) {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code'>".$translations['change_photo']."</button>";
                } else {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' disabled value='$code' style='opacity: 0.3;'>".$translations['change_photo']."</button>";
                }
                
                echo "</td>";
                
            } else {
                echo "<td class = 'photo_container'>";
                
                if ($username === $_SESSION['username']) {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")' disabled style='opacity: 0.3;'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code'>".$translations['change_photo']."</button>";
                } else {
                    echo "<button type='button' class='photo_button' onclick='openPhoto(\"$code\", \"$cacheBuster\")' disabled style='opacity: 0.3;'><img src='/image/camera.png' class='button-icon'></button>";
                    echo "<button type='submit' class='photo_button' name='photo_code' value='$code' disabled style='opacity: 0.3;'>".$translations['change_photo']."</button>";
                }
                
                echo "</td>";
            }
            
            echo "</form>";
            echo "<td>$branch</td>";
            echo "<td>$code</td>";
            echo "<td>$type</td>";
            echo "<td>$apartment_type</td>";
            echo "<td>$location</td>";
            echo "<td>$area</td>";
            echo "<td>$$price</td>";
            echo "<td>$exact_location</td>";
            echo "<td>$username_kurdish</td>";
            echo "<td>$contractor_phone_number</td>";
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
            
            echo "<td>$realestate_number</td>";
            echo "<td>$condition</td>";
            echo "<td>$date</td>";
            echo "<td>$note</td>";
            if ($_SESSION['username'] === $username) {
                echo "<td><button type='button' class='provided_button' onclick='updateProvided(\"$id\")'>".$translations['sold']."</button></td>";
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
        echo "<p class='user_search_result_p'>".$translations['no_publish_found']."</p>";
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
        
        function openPhoto(code,cacheBuster) {
        // Assuming the file name is 'photo.jpg' and located in the 'ask_publish_photos' folder
        var photoUrl = 'ask_publish_photos/' + code + '.jpg?version=' + cacheBuster;

        // Open the photo in a new tab
        window.open(photoUrl, '_blank');
    }
</script>
    
</body>
</html>