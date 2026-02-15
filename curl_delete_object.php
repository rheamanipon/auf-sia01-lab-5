<?php
$id = "ff8081819c5368bb019c61fc7e9c1353";

$url = "https://api.restful-api.dev/objects/" . $id;

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_CUSTOMREQUEST, "DELETE");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
print_r(json_decode($response, true));

curl_close($curl);
?>
