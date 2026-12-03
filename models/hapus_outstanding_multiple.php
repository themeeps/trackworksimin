<?php
require_once "../config.php";
require_once "../fungsi.php";

header('Content-Type: application/json');

if (!isset($_POST['ids']) || empty($_POST['ids'])) {
    echo json_encode(['success' => false, 'message' => 'Tidak ada data yang dipilih']);
    exit;
}

$ids = json_decode($_POST['ids'], true);

if (!is_array($ids) || empty($ids)) {
    echo json_encode(['success' => false, 'message' => 'Format data tidak valid']);
    exit;
}

// Sanitize IDs
$sanitizedIds = array();
foreach ($ids as $id) {
    $sanitizedIds[] = mysqli_real_escape_string($con, $id);
}

$idList = "'" . implode("','", $sanitizedIds) . "'";

// Mulai transaction
mysqli_begin_transaction($con);

try {
    // 1. Hapus dari tbl_po_transaksi_detail
    $deleteDetail = "DELETE FROM tbl_po_transaksi_detail WHERE id_po_transaksi IN ($idList)";
    $resultDetail = mysqli_query($con, $deleteDetail);
    
    if (!$resultDetail) {
        throw new Exception('Gagal menghapus detail transaksi: ' . mysqli_error($con));
    }
    $affectedDetail = mysqli_affected_rows($con);
    
    // 2. Hapus dari tbl_po_transaksi
    $deleteHeader = "DELETE FROM tbl_po_transaksi WHERE id_po_transaksi IN ($idList)";
    $resultHeader = mysqli_query($con, $deleteHeader);
    
    if (!$resultHeader) {
        throw new Exception('Gagal menghapus transaksi: ' . mysqli_error($con));
    }
    $affectedHeader = mysqli_affected_rows($con);
    
    // Commit transaction
    mysqli_commit($con);
    
    echo json_encode([
        'success' => true,
        'message' => "Berhasil menghapus $affectedHeader PO dan $affectedDetail detail terkait",
        'deleted_header' => $affectedHeader,
        'deleted_detail' => $affectedDetail
    ]);
    
} catch (Exception $e) {
    mysqli_rollback($con);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>