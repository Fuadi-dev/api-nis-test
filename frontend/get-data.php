<?php
header('Content-Type: application/json');

$fliename = isset($_GET['filename']) ? $_GET['filename'] : '';
$branchCode = isset($_GET['branchCode']) ? $_GET['branchCode'] : '';
$limit = isset($_GET['limit']) ? $_GET['limit'] : '';
$offset = isset($_GET['offset']) ? $_GET['offset'] : '';
$vendorId = isset($_GET['vendorId']) ? $_GET['vendorId'] : '';
$customerId = isset($_GET['customerId']) ? $_GET['customerId'] : '';
$kodeLgn = isset($_GET['kodeLgn']) ? $_GET['kodeLgn'] : ''; 
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null; 

// Prepare query parameters
$queryParams = [
    'branchCode' => $branchCode,
    'limit' => $limit,
    'offset' => $offset,
    'vendorId' => $vendorId,
    'customerId' => $customerId,
    'kodeLgn' => $kodeLgn,
    'kategori' => $kategori
];

// Build the query string
$queryString = http_build_query($queryParams);

$apiUrl = getenv('URL_API_NIS') . $fliename . '?' . $queryString;

$response = file_get_contents($apiUrl);

// Check if the request was successful
if ($response === false) {
    http_response_code(500);

    echo json_encode([
        'status'    => 'error',
        'code'      => 500,
        'message'   => 'Unable to fetch data'
    ]);
} else {
    echo $response;
}