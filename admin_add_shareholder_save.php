<?php
session_start();
ob_start();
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

$check_query = "SELECT username FROM credentials WHERE deleted = 0";
$result = mysqli_query($conn, $check_query);

while(mysqli_num_rows($result) > 0) {
    // If the generated code already exists, generate a new one
    $username = rand(10, 99); // Generates a random number between 10 and 99
    $check_query = "SELECT username FROM credentials WHERE username = '$username' AND deleted = 0";
    $result = mysqli_query($conn, $check_query);
}

    
$branch = $_SESSION['branch'];
$name = $_POST['name'];
$phone_number = $_POST['phone_number'];
$net_bonus = $_POST['net_bonus'];
$house_number = $_POST['house_number'];
$location = $_POST['location'];
$contractor_national_id_number = $_POST['contractor_national_id_number'];
$net_bonus = str_replace('%', '', $net_bonus);
$shareholder = '1';




// Prepare and execute the SQL query
$query = "INSERT INTO credentials (branch, username_kurdish, contractor_phone_number, net_bonus, username, house_number, location, contractor_national_id_number, shareholder) 
                           VALUES ('$branch', '$name', '$phone_number', '$net_bonus', '$username', '$house_number', '$location', '$contractor_national_id_number', '$shareholder')";

// Execute the SQL query
if (mysqli_query($conn, $query)) {
  echo "<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
            <div class='nav'>
                <ul class='navbar'>
                    <li><a href='admin_database.php'>".$translations['back']."</a></li>
                </ul>
            </div>
            <div class='success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['shareholder_add_successfull']."</div>
        </body>
    </html>";
} else {
  echo "Error: " . $query . "<br>" . mysqli_error($conn);
}
// Close the database connection
mysqli_close($conn);
?>
