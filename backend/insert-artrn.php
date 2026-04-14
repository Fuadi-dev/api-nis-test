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

$sql = "INSERT INTO Artrn (
            KodeLgn,
            NoFaktur,
            TypeTrn,
            NoBukti,
            TglTrn,
            TglJthTmp,
            TglTrnFaktur,
            TglJtpFaktur,
            BankGiro,
            Nogiro,
            Statusgiro,
            KodeSales,
            Keterangan,
            JumlahTrn,
            TglEntry,
            Kodeuser,
            Kodesumber,
            KodeJurnal,
            DelIndex,
            TrfFlag,
            BayarFlag,
            HapusFlag,
            TutupBukuFlag,
            UangMukaFlag,
            NoWo,
            NoPolisi,
            OriginalName
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = [
    $data['kodeLgn'] ?? null,
    $data['noFaktur'] ?? null,
    $data['typeTrn'] ?? null,
    $data['noBukti'] ?? null,
    $data['tglTrn'] ?? null,
    $data['tglJthTmp'] ?? null,
    $data['tglTrnFaktur'] ?? null,
    $data['tglJtpFaktur'] ?? null,
    $data['bankGiro'] ?? null,
    $data['nogiro'] ?? null,
    $data['statusgiro'] ?? null,
    $data['kodeSales'] ?? null,
    $data['keterangan'] ?? null,
    $data['jumlahTrn'] ?? null,
    $data['tglEntry'] ?? null,
    $data['kodeuser'] ?? null,
    $data['kodesumber'] ?? null,
    $data['kodeJurnal'] ?? null,
    $data['delIndex'] ?? null,
    $data['trfFlag'] ?? null,
    $data['bayarFlag'] ?? null,
    $data['hapusFlag'] ?? null,
    $data['tutupBukuFlag'] ?? null,
    $data['uangMukaFlag'] ?? null,
    $data['noWo'] ?? null,
    $data['noPolisi'] ?? null,
    $data['originalName'] ?? null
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
    'message'   => 'Data Artrn created successfully'
]);