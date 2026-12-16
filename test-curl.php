<?php

$url = 'https://app.sandbox.midtrans.com';

$curl = curl_init($url);

curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 20,
    CURLOPT_TIMEOUT => 30,
]);

$result = curl_exec($curl);

echo "HTTP STATUS: " . curl_getinfo($curl, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "CURL ERROR: " . curl_error($curl) . PHP_EOL;

curl_close($curl);
