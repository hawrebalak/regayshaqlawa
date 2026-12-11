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

require_once('special/salary_config.php');
require_once('css/css_version.php');

echo '
<html>
        <head>
        <title>'.$translations['print'].'</title>
        <link rel="stylesheet" href="/css/employee_salary_style.css?v='.$css_version.'">
        <meta charset="UTF-8">
        </head>
        

<body>
    
<div class="nav">
      <ul class="navbar">
      <li><a href="'.($_GET['from'] === 'accountant' ? 'admin_database.php' : 'admin_employee_salary.php').'">'.$translations['back'].'</a></li>
      <li><a href="#" onclick="window.print()">'.$translations['print'].'</a></li>
      </ul>
</div>'

?>


<?php
// Define the directory path where your HTML files are stored
$directory = file_path ;

// Get a list of HTML files in the directory
$files = glob($directory . '*.html');

// Check if any HTML files were found
if (count($files) > 0) {
    // Sort the files by modification time (newest first)
    array_multisort(array_map('filemtime', $files), SORT_DESC, $files);

    // Get the latest HTML file
    $latestHTMLFile = $files[0];

    // Set the appropriate content type
    header('Content-Type: text/html');
    
    // Read and output the content of the latest HTML file
    readfile($latestHTMLFile);
} else {
    echo 'No HTML files found in the directory.';
}
?>
