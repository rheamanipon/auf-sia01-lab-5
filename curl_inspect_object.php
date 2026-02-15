<?php

$url = "https://api.restful-api.dev/objects";

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HEADER, true);
$response = curl_exec($curl);
print_r($response);

curl_close($curl);
?>
