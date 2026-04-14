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

$sql = "INSERT INTO Cltrn (
            KodeBank,
            TglEfektif,
            TypeTrn,
            NoBukti,
            NoFaktur,
            TglTrn,
            TglJthTmp,
            BankGiro,
            BankRekening,
            NoGiro,
            Statusgiro,
            KodeLgn,
            Keterangan,
            JumlahTrn,
            Kodesumber,
            TypeBayar,
            KodeJurnal,
            DelIndex,
            TglEntry,
            KodeUser,
            TrfFlag,
            HapusFlag,
            CairFlag,
            TutupBukuFlag,
            UangMukaFlag,
            BankTarget
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

$params = [
    $data['kodeBank'] ?? null,
    $data['tglEfektif'] ?? null,
    $data['typeTrn'] ?? null,
    $data['noBukti'] ?? null,
    $data['noFaktur'] ?? null,
    $data['tglTrn'] ?? null,
    $data['tglJthTmp'] ?? null,
    $data['bankGiro'] ?? null,
    $data['bankRekening'] ?? null,
    $data['noGiro'] ?? null,
    $data['statusgiro'] ?? null,
    $data['kodeLgn'] ?? null,
    $data['keterangan'] ?? null,
    $data['jumlahTrn'] ?? null,
    $data['kodesumber'] ?? null,
    $data['typeBayar'] ?? null,
    $data['kodeJurnal'] ?? null,
    $data['delIndex'] ?? null,
    $data['tglEntry'] ?? null,
    $data['kodeUser'] ?? null,
    $data['trfFlag'] ?? null,
    $data['hapusFlag'] ?? null,
    $data['cairFlag'] ?? null,
    $data['tutupBukuFlag'] ?? null,
    $data['uangMukaFlag'] ?? null,
    $data['bankTarget'] ?? null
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
    'message'   => 'Data Cltrn created successfully'
]);