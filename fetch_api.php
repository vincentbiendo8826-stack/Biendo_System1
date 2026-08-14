<?php
// THIS IS THE INTEGRATION POINT REQUIRED BY THE TASK:
// script.js calls this file via AJAX, and THIS file calls out to
// System 2 (the microservice, on port 81) to get supplier data.
//
// Doing the call server-side (PHP -> PHP) avoids browser CORS issues
// and keeps the microservice's container network name (nginx:81)
// hidden from the client.

header('Content-Type: application/json');

// Inside the Docker network, both systems are served by the SAME nginx
// container, just on different ports - so we call it by service name.
$microserviceUrl = 'http://nginx:81/api.php?action=list';

$response = @file_get_contents($microserviceUrl);

if ($response === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Could not reach the Microservice API (port 81).']);
    exit;
}

echo $response;
