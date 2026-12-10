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

$req = ['plant','motif','kwalitas','warna','daerah','id_customer','status_barang','bulan','tahun'];
foreach ($req as $k) { if (!isset($_POST[$k]) || $_POST[$k] === '') { echo json_encode(['success'=>false,'message'=>"Parameter '$k' kosong"]); exit; } }

$plant   = mysqli_real_escape_string($con, $_POST['plant']);
$motif   = mysqli_real_escape_string($con, $_POST['motif']);
$kwal    = mysqli_real_escape_string($con, $_POST['kwalitas']);
$warna   = mysqli_real_escape_string($con, $_POST['warna']);
$daerah  = mysqli_real_escape_string($con, $_POST['daerah']);
$idcust  = intval($_POST['id_customer']);
$status  = mysqli_real_escape_string($con, $_POST['status_barang']);
$bln     = mysqli_real_escape_string($con, $_POST['bulan']);
$thn     = intval($_POST['tahun']);
$ket     = isset($_POST['keterangan_status']) ? mysqli_real_escape_string($con, $_POST['keterangan_status']) : null;
$user    = mysqli_real_escape_string($con, $_SESSION['userapp']);

$allowed = ['Ready','Tidak Produksi','Tidak ada Stok','Rencana Produksi','Lewat Jadwal Produksi'];
if (!in_array($_POST['status_barang'], $allowed, true)) { echo json_encode(['success'=>false,'message'=>'Status tidak valid']); exit; }

$setKet = ($ket !== null && $ket !== '') ? ", t.keterangan_status = '$ket'" : "";

$sql = "UPDATE tbl_po_transaksi t
        JOIN tbl_po_detail d ON t.id_po_detail = d.id_po_detail
        SET t.status_barang = '$status'$setKet, t.updated_at = now(), t.user_updated = '$user'
        WHERE d.bln_po = '$bln' AND d.thn_po = '$thn' AND d.id_customer = '$idcust' AND d.daerah = '$daerah'
          AND t.plant = '$plant' AND t.motif = '$motif' AND t.kwalitas = '$kwal' AND t.warna = '$warna' AND t.user_created = '$user'";

if (mysqli_query($con, $sql)) {
    echo json_encode(['success'=>true,'affected'=>mysqli_affected_rows($con),'message'=>'Status diperbarui']);
} else {
    echo json_encode(['success'=>false,'message'=>'Gagal update: '.mysqli_error($con)]);
}
