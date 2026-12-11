<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

require_once('css/css_version.php');
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
  die('Connection failed: ' . mysqli_connect_error());
}

?>


<?php
require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}
$sql = "SELECT * FROM police WHERE username = '" . $_SESSION['username'] . "' ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    // Output the records in HTML format
    while ($row = $result->fetch_assoc()) {
        
             
echo '
<html>
        <head>
        <title>چاپ کردن</title>
        <link rel="stylesheet" href="/css/police_print_style.css?v='.$css_version.'">
        <meta charset="UTF-8">
        </head>
        

<body>

<div class="nav">
      <ul class="navbar">
      <li><a href="user_database.php">گەڕانەوە</a></li>
      <li><a href="#" onclick="window.print()">چاپ کردن</a></li>
      </ul>
</div>

<div class="contract_show">
<table class="contract_header">
<tbody>
    <tr>
        <td style = "height: 300px;"></td>
    </tr>
    <tr  class="dashed">
        <td></td>
        <td class="c_date" style="unicode-bidi: embed; direction: rtl;">بەروار: <span>' . $row['date'] . '</span></td>
    </tr>
    <tr>
        <td colspan = "2" class="c_police_station" style="unicode-bidi: embed; direction: rtl; text-align: center;">بۆ بنکەی ئاسایشی: <span>' . $row['police_station'] . '</span></td>
    </tr>
    <tr  class="dashed">
        <td colspan = "2" class="c_police_station" style="unicode-bidi: embed; direction: rtl; text-align: center;">بابەت: ڕێپێدان</td>
    </tr>
    <tr>
        <td colspan = "2" class="c_location" style="unicode-bidi: embed; direction: rtl;">ناوی پڕۆژە_گەڕەک: <span>' .$row['location'] .'</span></td>
    </tr>
    <tr>
        <td colspan = "2" class="c_type" style="unicode-bidi: embed; direction: rtl;">جۆری موڵک: <span>'. $row['type'] .'</span></td>
    </tr>
    <tr class="dashed">
        <td colspan = "2" class="c_realestate_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی موڵک: <span>'.$row['realestate_number'].'</span></td>
    </tr>
    <tr>
        <td class="c_tenant_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span>'. $row['tenant_nationality'] .'</span></td>
        <td class="c_tenant_name" style="unicode-bidi: embed; direction: rtl;">ناوی کرێچی: <span>'. $row['tenant_name'] .'</span></td>
    </tr>
    <tr class="dashed">
        <td class="c_tenant_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span>'. $row['tenant_phone_number'] .'</span></td>
        <td class="c_tenant_location" style="unicode-bidi: embed; direction: rtl;">شوێنی دانیشتنی: <span>'. $row['tenant_location'] .'</span></td>
    </tr>
    <tr>
        <td class="c_old_tenant_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span>'. $row['old_tenant_nationality'] .'</span></td>
        <td class="c_old_tenant_name" style="unicode-bidi: embed; direction: rtl;">ناوی کرێچی پێشوو: <span>'. $row['old_tenant_name'] .'</span></td>
    </tr>
    <tr class="dashed">
        <td class="c_old_tenant_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span>'. $row['old_tenant_phone_number'] .'</span></td>
        <td class="c_old_tenant_new_location" style="unicode-bidi: embed; direction: rtl;">شوێنی ڕۆیشتنی: <span>'. $row['old_tenant_new_location'] .'</span></td>
    </tr>
    <tr>
        <td class="c_landlord_nationality" style="unicode-bidi: embed; direction: rtl;">نەتەوە: <span>'. $row['landlord_nationality'] .'</span></td>
        <td class="c_landlord_name" style="unicode-bidi: embed; direction: rtl;">ناوی خاوەن موڵک: <span>'. $row['landlord_name'] .'</span></td>
    </tr>
    <tr class="dashed">
        <td class="c_landlord_phone_number" style="unicode-bidi: embed; direction: rtl;">ژمارەی مۆبایل: <span>'. $row['landlord_phone_number'] .'</span></td>
        <td class="c_landlord_location" style="unicode-bidi: embed; direction: rtl;">شوێنی دانیشتنی: <span>'. $row['landlord_location'] .'</span></td>
    </tr>
    <tr>
        <td colspan = "2" class="c_note" style="unicode-bidi: embed; direction: rtl;">تێبینی: <span>'. $row['note'] .'</span></td>
    </tr>
    <tr>
        <td style = "height: 200px;"></td>
    </tr>
  </tbody>
</table>

</body>     
        
        
        
        
        
      ';
    }
} else {
    echo "No records found.";
}

$conn->close();
?>
