<?php
require_once "config.php";
session_start();
header('Content-Type: application/json');

if (empty($_SESSION['userapp'])) { echo json_encode(['success'=>false,'message'=>'Sesi habis, silakan login ulang']); exit; }

// SA hanya boleh melihat, tidak boleh mengubah status
if (isset($_SESSION['role']) && $_SESSION['role'] === 'SA') {
    echo json_encode(['success'=>false,'message'=>'Role SA hanya dapat melihat, tidak dapat mengubah status']);
    exit;
}

$status = isset($_POST['status_barang']) ? $_POST['status_barang'] : '';
$bln    = isset($_POST['bulan']) ? mysqli_real_escape_string($con, trim($_POST['bulan'])) : '';
$thn    = isset($_POST['tahun']) ? intval($_POST['tahun']) : 0;
$itemsJ = isset($_POST['items']) ? $_POST['items'] : '';
$user   = mysqli_real_escape_string($con, $_SESSION['userapp']);

$allowed = ['Ready','Tidak Produksi','Tidak ada Stok','Rencana Produksi','Lewat Jadwal Produksi'];
if (!in_array($status, $allowed, true)) { echo json_encode(['success'=>false,'message'=>'Status tidak valid']); exit; }
if ($bln === '' || $thn === 0)         { echo json_encode(['success'=>false,'message'=>'Bulan/Tahun kosong']); exit; }

$items = json_decode($itemsJ, true);
if (!is_array($items) || count($items) === 0) { echo json_encode(['success'=>false,'message'=>'Tidak ada baris terpilih']); exit; }

$statusE = mysqli_real_escape_string($con, $status);
$affected = 0; $ok = 0; $fail = 0;

foreach ($items as $it) {
    $plant  = mysqli_real_escape_string($con, isset($it['plant'])?$it['plant']:'');
    $motif  = mysqli_real_escape_string($con, isset($it['motif'])?$it['motif']:'');
    $kwal   = mysqli_real_escape_string($con, isset($it['kwalitas'])?$it['kwalitas']:'');
    $warna  = mysqli_real_escape_string($con, isset($it['warna'])?$it['warna']:'');
    $daerah = mysqli_real_escape_string($con, isset($it['daerah'])?$it['daerah']:'');
    $idcust = intval(isset($it['id_customer'])?$it['id_customer']:0);

    if ($plant==='' || $motif==='' || $kwal==='' || $warna==='' || $daerah==='') { $fail++; continue; }

    $sql = "UPDATE tbl_po_transaksi t
            JOIN tbl_po_detail d ON t.id_po_detail = d.id_po_detail
            SET t.status_barang = '$statusE', t.updated_at = now(), t.user_updated = '$user'
            WHERE d.bln_po = '$bln' AND d.thn_po = '$thn' AND d.id_customer = '$idcust' AND d.daerah = '$daerah'
              AND t.plant = '$plant' AND t.motif = '$motif' AND t.kwalitas = '$kwal' AND t.warna = '$warna'
              AND t.user_created = '$user'";
    if (mysqli_query($con, $sql)) { $ok++; $affected += mysqli_affected_rows($con); }
    else { $fail++; }
}

echo json_encode([
    'success'      => true,
    'kombinasi_ok' => $ok,
    'kombinasi_gagal' => $fail,
    'affected'     => $affected,
    'message'      => "$ok kombinasi diproses, $affected baris PO diubah"
]);
