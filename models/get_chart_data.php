<?php
header('Content-Type: application/json');

// Error handler supaya semua error jadi JSON
set_error_handler(function($errno, $errstr, $errfile, $errline) {
    echo json_encode([
        "error" => "$errstr in $errfile on line $errline"
    ]);
    exit;
});

set_exception_handler(function($e) {
    echo json_encode([
        "error" => $e->getMessage()
    ]);
    exit;
});

$dbhost = 'localhost';
	$dbname = 'siminpgk';
	$dbuser = 'root';
	$dbpass = '';
$con 	= mysqli_connect($dbhost,$dbuser,$dbpass,$dbname);

// Pastikan koneksi OK
if (!$con) {
    echo json_encode(["error" => "Koneksi database gagal: " . mysqli_connect_error()]);
    exit;
}

$tujuan      = mysqli_real_escape_string($con, $_POST['tujuan'] ?? '');
$daerah      = mysqli_real_escape_string($con, $_POST['daerah'] ?? '');
$kwalitas    = mysqli_real_escape_string($con, $_POST['kwalitas'] ?? '');
$bulanFilter = (int)($_POST['bulan'] ?? date('n'));
$tahunFilter = (int)($_POST['tahun'] ?? date('Y'));

$sql = "SELECT tpd.ukuran, SUM(tpd.jml_po) AS total_po
        FROM tbl_po_transaksi_detail tpd
        JOIN tbl_po_transaksi tp ON tpd.id_po_transaksi = tp.id_po_transaksi
        JOIN tbl_po_detail pd ON pd.id_po_detail = tpd.id_po_detail
        WHERE pd.bln_poid = $bulanFilter
          AND pd.thn_po = $tahunFilter";

if ($tujuan !== '') $sql .= " AND pd.tujuan = '$tujuan'";
if ($daerah !== '') $sql .= " AND pd.daerah = '$daerah'";
if ($kwalitas !== '') $sql .= " AND tp.kwalitas = '$kwalitas'";

$sql .= " GROUP BY tpd.ukuran ASC";

$result = mysqli_query($con, $sql);
if (!$result) {
    echo json_encode(["error" => "Query gagal: " . mysqli_error($con), "sql" => $sql]);
    exit;
}

$labels = [];
$data   = [];
while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['ukuran'];
    $data[]   = (int)$row['total_po'];
}

echo json_encode([
    "labels" => $labels,
    "data"   => $data
]);
?>