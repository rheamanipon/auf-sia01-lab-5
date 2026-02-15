<?php
$id = "99999999";
$url = "https://api.restful-api.dev/objects/" . $id;

$curl = curl_init($url);

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);
$httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    echo "HTTP Status Code: " . $httpCode . "\n";
    
    $result = json_decode($response, true);
    print_r($result);
}

curl_close($curl);
?>
