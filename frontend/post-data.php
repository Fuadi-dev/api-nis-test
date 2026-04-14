<?php
header('Content-Type: application/json');

$fliename = isset($_GET['filename']) ? $_GET['filename'] : '';
$branchCode = isset($_GET['branchCode']) ? $_GET['branchCode'] : '';
$data = $_POST;

// Encode the data to JSON
$jsonData = json_encode($data);

// Prepare query parameters
$queryParams = [
    'branchCode' => $branchCode,
];

// Build the query string
$queryString = http_build_query($queryParams);

// Create a stream context with HTTP headers and payload
$options = [
    'http' => [
        'method'    => 'POST',
        'header'    => "Content-Type: application/json\r\n" . "Content-Length: " . strlen($jsonData) . "\r\n",
        'content'   => $jsonData
    ]
];

// Create the context resource
$context = stream_context_create($options);

$apiUrl = getenv('URL_API_NIS') . $fliename . '?' . $queryString;

// Use file_get_contents with the context to make the POST request
$response = file_get_contents($apiUrl, false, $context);

// Check if the request was successful
if ($response === false) {
    http_response_code(500);

    echo json_encode([
        'status'    => 'error',
        'code'      => 500,
        'message'   => 'Unable to send data'
    ]);
} else {
    echo $response;
}