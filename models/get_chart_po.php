<?php
require '../config.php'; // koneksi database
$tujuan = isset($_POST['tujuan']) ? $_POST['tujuan'] : '';
$daerah = isset($_POST['daerah']) ? $_POST['daerah'] : '';
$kwalitas = isset($_POST['kwalitas']) ? $_POST['kwalitas'] : '';
$bulanFilter = isset($_POST['bulan']) ? (int)$_POST['bulan'] : date('n');
$tahunFilter = isset($_POST['tahun']) ? (int)$_POST['tahun'] : date('Y');

$sql = "SELECT tpd.ukuran, SUM(tpd.jml_po) AS total_po
        FROM tbl_po_transaksi_detail tpd
        JOIN tbl_po_transaksi tp ON tpd.id_po_transaksi = tp.id_po_transaksi
        JOIN tbl_po_detail pd ON pd.id_po_detail = tpd.id_po_detail
        WHERE pd.bln_poid = '{$bulanFilter}'
          AND pd.thn_po = '{$tahunFilter}'";

if ($tujuan != '') {
    $sql .= " AND pd.tujuan = '$tujuan'";
}
if ($daerah != '') {
    $sql .= " AND pd.daerah = '$daerah'";
}
if ($kwalitas != '') {
    $sql .= " AND tp.kwalitas = '$kwalitas'";
}

$sql .= " GROUP BY tpd.ukuran ASC";
$result = mysqli_query($con, $sql);

$labels = [];
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['ukuran'];
    $data[]   = (int)$row['total_po'];
}

// Kirim data JSON ke JavaScript
echo json_encode([
    'labels' => $labels,
    'data'   => $data
]);
