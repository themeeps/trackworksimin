<?php
require '../config.php'; // koneksi database
$tujuan = isset($_POST['tujuan']) ? $_POST['tujuan'] : '';
$daerah = isset($_POST['daerah']) ? $_POST['daerah'] : '';
$kwalitas = $_POST['kwalitas'];
$bulanFilter = isset($_POST['bulan']) ? (int)$_POST['bulan'] : date('n');
$tahunFilter = isset($_POST['tahun']) ? (int)$_POST['tahun'] : date('Y');

if ($kwalitas == 'Exp') {
    $tot_real = "SUM(tr.exp) AS total_po";
} else if ($kwalitas == 'Eco') {
    $tot_real = "SUM(tr.eco) AS total_po";
} else {
    $tot_real = "SUM(tr.exp) + SUM(tr.eco) AS total_po";
}

$sql = "SELECT tr.ukuran, {$tot_real} FROM
tbl_po_detail pd
JOIN tbl_po_realisasi tr ON pd.id_po_detail = tr.id_po_detail
WHERE pd.bln_poid = '{$bulanFilter}'
  AND pd.thn_po = '{$tahunFilter}'";

if ($tujuan != '') {
    $sql .= " AND pd.tujuan = '$tujuan'";
}
if ($daerah != '') {
    $sql .= " AND pd.daerah = '$daerah'";
}

$sql .= " GROUP BY tr.ukuran ASC";
$result = mysqli_query($con, $sql);

$labelsReal = [];
$dataReal = [];
while ($row = mysqli_fetch_assoc($result)) {
    $labelsReal[] = $row['ukuran'];
    $dataReal[]   = (int)$row['total_po']; // ✅ diperbaiki
}

// Kirim data JSON ke JavaScript
echo json_encode([
    'labels_real' => $labelsReal,
    'data_real'   => $dataReal
]);
