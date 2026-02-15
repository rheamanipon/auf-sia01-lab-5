<?php
$url = "https://api.restful-api.dev/objects";

$jsonData = json_encode([
    "name" => "AUF Student Laptop",
    "data" => [
        "brand" => "Apple",
        "ram" => "32GB",
        "storage" => "1TB SSD"
    ]
]);

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);

curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
print_r(json_decode($response, true));

curl_close($curl);
?>
