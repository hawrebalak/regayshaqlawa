<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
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


<?php
require_once('css/css_version.php');
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM rent_system WHERE username = '" . $_SESSION['username'] . "' ORDER BY id DESC LIMIT 1";

$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
           $tenant_code = $row['tenant_code'];
}

           

echo '
<html>
        <head>
        <title>'.$translations['tenant_code'].'</title>
        <link rel="stylesheet" href="css/error_message_style.css?v='.$css_version.'">
        <meta charset="UTF-8">
        </head>
<body>
    
    

    
<div class="nav">
      <ul class="navbar">
      <li><a href="rent_system_add.php">'.$translations['back'].'</a></li>
      </ul>
</div>

<p class = "success_message" style="unicode-bidi: embed; direction: rtl;"> '.$translations['added_successfully'].'</p>




    ';

} else {
    echo "No records found.";
}

$conn->close();
?>