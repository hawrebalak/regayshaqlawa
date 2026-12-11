<?php

require 'special/sms_config.php';

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

$client = new Client([
    'base_uri' => "https://qyg22m.api.infobip.com/",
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

$query = "SELECT * FROM rent_system";
$result = $conn->query($query);


if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
    $tenant_name = $row['tenant_name'];
    $tenant_phone_number = $row['tenant_phone_number'];
    $tenant_code = $row['tenant_code'];
    $landlord_name = $row['landlord_name'];
    $landlord_phone_number = $row['landlord_phone_number'];
    $pay_frequency = $row['pay_frequency'];
    $price = $row['price'];
    $paid = $row['paid'];
    $start_date_string = $row['start_date'];
    $end_date_string = $row['end_date'];
    $currency = $row['currency'];
    $sms = $row['sms'];
    $days_remaining = $row['days_remaining'];
    $deleted = $row['deleted'];
                
    $formatted_phone_number = '964' . substr($tenant_phone_number, 1);
    
    if ($days_remaining <= 5 && $days_remaining > 4 && $sms === '1' && $deleted === '0'){
        
        $response = $client->request(
        'POST',
        'sms/2/text/advanced',
        [
        RequestOptions::JSON => [
            'messages' => [
                [
                    'from' => SENDER_ID,
                    'destinations' => [
                        ['to' => "$formatted_phone_number"]
                    ],
                    'text' => KURDISH_TEXT,
                ]
            ]
        ],
        ]
        );

        }
            
    }
}

$conn->close();
        
?>

</body>
</html>