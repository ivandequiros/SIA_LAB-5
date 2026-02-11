<?php
$id = "ff8081819782e69e019c4b7fcf634f2b"; 
$url = "https://api.restful-api.dev/objects/" . $id;

$ch = curl_init($url);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");

$response = curl_exec($ch);
curl_close($ch);

echo $response;
?>
