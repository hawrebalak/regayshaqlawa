<?php
session_start();
date_default_timezone_set('Asia/Baghdad');
if (!isset($_SESSION['username'])) {
  header("Location: index.php");
  exit();
}

require 'special/sms_config.php';

$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://qyg22m.api.infobip.com/account/1/balance',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',
    CURLOPT_HTTPHEADER => array(
        'Authorization: App ' . API_KEY,
        'Accept: application/json',
    ),
));

$balance = curl_exec($curl);

if ($balance) {
    $data = json_decode($balance, true);

    if (isset($data['balance'])) {
        $formattedBalance = number_format($data['balance'], 2, '.', ''); 
        echo $formattedBalance;
    }
}

curl_close($curl);

?>
