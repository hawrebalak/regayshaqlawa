
<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin'){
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

if (isset($_POST['username'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);

    $query = "SELECT COUNT(*) as count FROM credentials WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

        $row = mysqli_fetch_assoc($result);
        if ($row['count'] > 0) {
        $message = $translations['username_duplicate'];
              echo $message;
         }
    }

mysqli_close($conn);
?>
