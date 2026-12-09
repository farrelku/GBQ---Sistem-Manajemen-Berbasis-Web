<?php

$ch = curl_init('https://api.sandbox.midtrans.com');

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CAINFO => 'C:/laragon/etc/ssl/cacert.pem',
    CURLOPT_TIMEOUT => 20,
]);

$response = curl_exec($ch);

echo "HTTP Status: " . curl_getinfo($ch, CURLINFO_HTTP_CODE) . PHP_EOL;
echo "SSL Error: " . curl_error($ch) . PHP_EOL;

curl_close($ch);