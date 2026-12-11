
<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])){
  header("Location: index.php");
  exit();
}

require 'special/sms_config.php';

use GuzzleHttp\Client;

use GuzzleHttp\RequestOptions;

include_once 'languages.php';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
$language = isset($_SESSION['language']) ? $_SESSION['language'] : 'KU';
if (isset($_GET['lang'])) {
    $language = ($_GET['lang'] === 'AR' || $_GET['lang'] === 'KU') ? $_GET['lang'] : 'KU';
    $_SESSION['language'] = $language;
}
$translations = $languages[$language];


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $smsText = $_POST['sms'];
    $selected_ids = $_POST['selected_ids'];
    
$client = new Client([
    'base_uri' => "https://1v2yj9.api.infobip.com/",
    'headers' => [
        'Authorization' => "App " . API_KEY,
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ]
]);

require_once('special/database_connection.php');
$conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
mysqli_set_charset($conn, "utf8");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$query = "SELECT * FROM company_details";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $type_kurdish = $row['type_kurdish'];
    $type_arabic = $row['type_arabic'];
    $company_name = $row['company_name'];
    $company_name_arabic = $row['company_name_arabic'];
    $company_website = $row['company_website'];
    $company_phone_number = $row['company_phone_number'];
    $company_job_kurdish = $row['company_job_kurdish'];
    $company_job_arabic = $row['company_job_arabic'];
}

foreach ($selected_ids as $id) {
     $query = "SELECT * FROM realestates WHERE id = $id AND (deleted = 0 OR deleted IS NULL)";
     $result = $conn->query($query);
     
     if ($result->num_rows > 0) {
         while ($row = $result->fetch_assoc()) {
             $phone_number = $row['phone_number_1'];
             $formatted_phone_number = '964' . substr($phone_number, 1);
             $response = $client->request('POST','sms/2/text/advanced',
             [RequestOptions::JSON => ['messages' => [
                 [
                     'from' => SENDER_ID,
                     'destinations' => [
                         ['to' => "$formatted_phone_number"]
                      ],
                         'text' => $smsText . "
{$company_website}",
                ]
                ]
                ],
                ]
                );



                
            }
        }
        
        $branch = $_SESSION['branch'];
    $date = date("Y-m-d");
    $time = date("H:i:s");
    $username_kurdish = $_SESSION['username_kurdish'];
    $username = $_SESSION['username'];
    require_once('special/database_connection.php');
    $conn = mysqli_connect($config['db']['host'], $config['db']['username'], $config['db']['password'], $config['db']['database']);
    mysqli_set_charset($conn, "utf8");
    
    if ($conn->connect_error) {
       die("Connection failed: " . $conn->connect_error);
    }
    
    $sql = "INSERT INTO sms (
    branch, date, time, username_kurdish, phone_number, username,
    sms_text)
  VALUES (
    '$branch', '$date', '$time', '$username_kurdish', '$phone_number', '$username', '$smsText')";
    
    $conn->query($sql);
    }
    
    

    $conn->close();
}

if ($response->getStatusCode() == 200) {
    
    
    
    $successMessage .= "<p class='success_message' style='unicode-bidi: embed; direction: rtl;'>".$translations['send_successfully']."</p>";
}

echo "<html>
        <head>
        <title>Success!</title>
        <link rel='stylesheet' href='/css/error_message_style.css'>
        <meta charset='UTF-8'>
        </head>
        <body>
            <div class='nav'>
                <ul class='navbar'>
                    <li><a href='user_database.php'>".$translations['back']."</a></li>
                </ul>
            </div>
            <div class='success_message' style='unicode-bidi: embed; direction: rtl;'>$successMessage</div>
        </body>
    </html>";
?>