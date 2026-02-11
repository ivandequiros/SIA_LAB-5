<?php
// Define the API endpoint
$url = "https://api.restful-api.dev/objects";

// Initialize cURL session
$ch = curl_init($url);

// Set options: return the transfer as a string and follow redirects
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Execute the request
$response = curl_exec($ch);

// Check for errors
if(curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    // Output the JSON response
    echo $response;
}

// Close cURL session
curl_close($ch);
?>
