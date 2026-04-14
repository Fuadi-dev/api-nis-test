<?php
header('Content-Type: application/json');

$config = include 'config/database.php';

$branchCode = isset($_GET['branchCode']) ? $_GET['branchCode'] : '';
$vendorId = isset($_GET['vendorId']) ? $_GET['vendorId'] : '';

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

$sql = "SELECT DISTINCT a.KodeLgn, a.NoFaktur,
    (SELECT TOP 1 DelIndex FROM Aptrn WHERE a.kodelgn = kodelgn AND nofaktur = a.nofaktur ORDER BY Kounter) AS DelIndex,
    Sum(a.JumlahTrn) AS JumlahTrn,
    (SELECT TOP 1 Typetrn3 FROM Aptypesu  WHERE  typetrn = (SELECT TOP 1 TypeTrn FROM Aptrn  WHERE a.KOdelgn =kodelgn))  AS TypeTrn,
    (SELECT TOP 1 TglTrnFaktur FROM Aptrn  WHERE a.kodelgn =kodelgn AND a.Nofaktur =Nofaktur ) AS TglTrnFaktur,
    (SELECT TOP 1 TglJthTmp FROM Aptrn  WHERE a.Kodelgn =kodelgn AND a.Kodelgn =kodelgn AND a.Nofaktur =nofaktur) AS TglJthTmp,
    (SELECT TOP 1 cast(Keterangan as varchar(1000))  FROM Aptrn  WHERE a.kodelgn=kodelgn AND a.Kodelgn =kodelgn AND a.Nofaktur=nofaktur) AS Keterangan,
    (SELECT TOP 1 Left(Delindex,2) FROM Aptrn WHERE kodelgn = a.kodelgn AND nofaktur = a.nofaktur ORDER BY Kounter) AS Sumber,
    (SELECT TOP 1 Kodejurnal FROM Aptrn  WHERE a.kodelgn=kodelgn AND a.Kodelgn =kodelgn AND a.Nofaktur=nofaktur ORDER BY Kounter ) AS Kodejurnal
    FROM Aptrn A
    GROUP BY a.KodeLgn, a.NoFaktur
    HAVING ( (A.KodeLgn=?) AND (Sum(a.JumlahTrn)>0) )
    ORDER BY a.KodeLgn, TglTrnFaktur, a.NoFaktur, TypeTrn";

$params = [
    $vendorId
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

// Fetch the results
$data = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $data[] = $row;
}

// Free resources
sqlsrv_free_stmt($stmt);
sqlsrv_close($conn);

// Return data as JSON
echo json_encode([
    'status'    => 'success',
    'code'      => 200,
    'data'      => $data
]);