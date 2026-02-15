<?php 
$id = 1;
$url = "https://api.restful-api.dev/objects/" . $id;

$curl = curl_init($url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($curl);

    if ($response === false) {
        echo "cURL Error: " . curl_error($curl);
    } else {
        $object = json_decode($response, true);
        print_r($object);
    }

curl_close($curl);
?>
