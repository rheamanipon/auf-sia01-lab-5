<?php
$id = "ff8081819c5368bb019c61fc7e9c1353";

$url = "https://api.restful-api.dev/objects/" . $id;

$jsonData = json_encode([
    "name" => "Updated Student Laptop",
    "data" => [
        "brand" => "Dell",
        "ram" => "32GB",
        "storage" => "1TB SSD"
    ]
]);

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "PUT");
curl_setopt($curl, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($curl, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json"
]);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);
print_r(json_decode($response, true));

curl_close($curl);
?>
