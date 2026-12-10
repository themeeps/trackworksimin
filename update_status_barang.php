<?php
include "config.php";

header('Content-Type: application/json');

if(isset($_POST['id_po_transaksi']) && isset($_POST['status_barang'])) {
    $id_po_transaksi = mysqli_real_escape_string($con, $_POST['id_po_transaksi']);
    $status_barang = mysqli_real_escape_string($con, $_POST['status_barang']);
    
    // Validasi status - TAMBAHKAN 'Rencana Produksi'
    $allowed_status = ['Ready', 'Tidak Produksi', 'Tidak ada Stok', 'Rencana Produksi', 'Lewat Jadwal Produksi'];
    if(!in_array($status_barang, $allowed_status)) {
        echo json_encode([
            'success' => false,
            'message' => 'Status tidak valid: ' . $status_barang
        ]);
        exit;
    }
    
    // Update database
    $query = mysqli_query($con, "UPDATE tbl_po_transaksi SET 
        status_barang = '$status_barang',
        updated_at = now() 
        WHERE id_po_transaksi = '$id_po_transaksi'");
    
    if($query) {
        echo json_encode([
            'success' => true,
            'message' => 'Status berhasil diupdate'
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Gagal update database: ' . mysqli_error($con)
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Parameter tidak lengkap'
    ]);
}
?>