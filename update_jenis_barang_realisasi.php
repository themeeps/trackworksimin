<?php
define('website', true);
include("config.php");

@ini_set('display_errors', 0);
header('Content-Type: application/json');

// Pastikan session user ada (kalau config.php sudah start session, baris ini boleh dihapus)
if(session_status() === PHP_SESSION_NONE) session_start();

if(!isset($_POST['action']) || $_POST['action'] !== 'update_jenis_barang') {
    echo json_encode(['status' => 'error', 'message' => 'Action tidak valid']);
    exit;
}

$id_po_realisasi = mysqli_real_escape_string($con, $_POST['id_po_realisasi'] ?? '');
$jenis_barang    = mysqli_real_escape_string($con, $_POST['jenis_barang'] ?? '');

if(empty($id_po_realisasi)) {
    echo json_encode(['status' => 'error', 'message' => 'ID kosong']);
    exit;
}

if(!in_array($jenis_barang, ['Rimpil', 'Normal'])) {
    echo json_encode(['status' => 'error', 'message' => 'Nilai tidak valid']);
    exit;
}

// ========== SUSUN QUERY UPDATE ==========
if($jenis_barang === 'Rimpil') {
    // Jika Rimpil: set status_point = unchecked, point = 0, total_point = 0
    $sql = "UPDATE tbl_po_realisasi 
            SET jenis_barang = '$jenis_barang',
                status_point = 'unchecked',
                point = 0,
                total_point = 0
            WHERE id_po_realisasi = '$id_po_realisasi'";
} else {
    // Jika Normal: hanya update jenis_barang (nilai point tetap seperti sebelumnya)
    $sql = "UPDATE tbl_po_realisasi 
            SET jenis_barang = '$jenis_barang'
            WHERE id_po_realisasi = '$id_po_realisasi'";
}

$q = mysqli_query($con, $sql);

if($q) {
    echo json_encode(['status' => 'success', 'message' => 'Jenis barang berhasil diupdate']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'DB Error: ' . mysqli_error($con)]);
}
exit;