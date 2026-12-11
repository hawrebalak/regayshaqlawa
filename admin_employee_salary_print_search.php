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

// Get the file path from the query parameter
$file = $_GET['file'];
require_once('css/css_version.php');

echo '
<html>
<head>
    <title>'.$translations['print'].'</title>
    <link rel="stylesheet" href="/css/employee_salary_style.css?v='. $css_version.'">
    <meta charset="UTF-8">
</head>
<body>
<div class="nav">
    <ul class="navbar">
        <li><a href="'.($_GET['from'] === 'accountant' ? 'admin_accountant_salary.php' : 'admin_employee_salary.php').'">'.$translations['back'].'</a></li>
        <li><a href="#" onclick="window.print()">'.$translations['print'].'</a></li>
    </ul>
</div>';

// Display the content of the specified file
if (file_exists($file)) {
    include($file);
} else {
    echo "File not found.";
}

echo '</body></html>';
?>
