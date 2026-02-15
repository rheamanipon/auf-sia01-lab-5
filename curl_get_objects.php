<?php
$url = "https://api.restful-api.dev/objects";


$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($curl);


if ($response === false) {
    echo "cURL Error: " . curl_error($curl);
} else {
    $objects = json_decode($response, true);
    print_r($objects);
}
curl_close($curl);

?>


