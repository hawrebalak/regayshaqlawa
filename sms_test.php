<?php

/**
 * Send an SMS message directly by calling HTTP endpoint.
 *
 * For your convenience, environment variables are already pre-populated with your account data
 * like authentication, base URL and phone number.
 *
 * Please find detailed information in the readme file.
 */

require '/home/realestate/vendor/autoload.php';

use GuzzleHttp\Client;
use GuzzleHttp\RequestOptions;

$client = new Client([
    'base_uri' => "https://qyg22m.api.infobip.com/",
    'headers' => [
        'Authorization' => "App 9567ae2f7c204bfdb70e1dc86dd0a62a-275eb9f7-5fae-49f2-af6c-418a9b44e90b",
        'Content-Type' => 'application/json',
        'Accept' => 'application/json',
    ]
]);

$response = $client->request(
    'POST',
    'sms/2/text/advanced',
    [
        RequestOptions::JSON => [
            'messages' => [
                [
                    'from' => 'RegaySh-Co',
                    'destinations' => [
                        ['to' => "9647507001818"]
                    ],
                    'text' => 'This is a sample message from Regay Shaqlawa',
                ]
            ]
        ],
    ]
);

echo("HTTP code: " . $response->getStatusCode() . PHP_EOL);
echo("Response body: " . $response->getBody()->getContents() . PHP_EOL);
