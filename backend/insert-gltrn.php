<?php
header('Content-Type: application/json');

$config = include 'config/database.php';

$branchCode = isset($_GET['branchCode']) ? $_GET['branchCode'] : '';

if (empty($branchCode) || !array_key_exists($branchCode, $config)) {
    http_response_code(400);

    echo json_encode([
        'status'  => 'error',
        'code'    => 400,
        'message' => 'Invalid or missing branch code'
    ]);

    exit;
}

// Database credentials
$serverName = $config[$branchCode]['dbHost'] . ',' . $config[$branchCode]['dbPort'];
$database = 'ACC' . $config[$branchCode]['branchCode'] . '-' . date('Ym');
$username = $config[$branchCode]['username'];
$password = $config[$branchCode]['password'];

// Connection options
$connectionOptions = [
    "Database"      => $database,
    "UID"           => $username,
    "PWD"           => $password,
    "CharacterSet"  => "UTF-8"
];

// Connect to SQL Server
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    http_response_code(500);

    echo json_encode([
        'status'    => 'error',
        'code'      => 500,
        'message'   => 'Connection to database failed' . sqlsrv_errors()
    ]);

    exit;
}

$data = json_decode(file_get_contents("php://input"), true);

$sql = "INSERT INTO Gltrn (
            NoBukti,
            KodeGl,
            TglTrn,
            KodeSumber,
            TypeTrn,
            KodeRekl,
            Keterangan,
            JlhDebit,
            JlhKredit,
            KodeCc,
            NoBatch,
            DelIndex,
            CfFlag,
            HapusFlag,
            TrfFlag,
            TutupBukuFlag,
            LastUpdated,
            KodeUser,
            KodeLgn,
            SumberForm,
            NoWo,
            NoFPS
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = [
    $data['noBukti'] ?? null,
    $data['kodeGl'] ?? null,
    $data['tglTrn'] ?? null,
    $data['kodeSumber'] ?? null,
    $data['typeTrn'] ?? null,
    $data['kodeRekl'] ?? null,
    $data['keterangan'] ?? null,
    $data['jlhDebit'] ?? null,
    $data['jlhKredit'] ?? null,
    $data['kodeCc'] ?? null,
    $data['noBatch'] ?? null,
    $data['delIndex'] ?? null,
    $data['cfFlag'] ?? null,
    $data['hapusFlag'] ?? null,
    $data['trfFlag'] ?? null,
    $data['tutupBukuFlag'] ?? null,
    $data['lastUpdated'] ?? null,
    $data['kodeUser'] ?? null,
    $data['kodeLgn'] ?? null,
    $data['sumberForm'] ?? null,
    $data['noWo'] ?? null,
    $data['noFPS'] ?? null
];

$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    http_response_code(500);

    echo json_encode([
        'status'    => 'error',
        'code'      => 500,
        'message'   => 'Query failed' . sqlsrv_errors()
    ]);

    exit;
}

// Free resources
sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);

// Return data as JSON
echo json_encode([
    'status'    => 'success',
    'code'      => 200,
    'message'   => 'Data Gltrn created successfully'
]);