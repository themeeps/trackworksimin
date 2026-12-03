<?php

require_once "config.php";
header('Content-Type: application/json');

if(isset($_POST['id_po_transaksi']) && isset($_POST['keterangan_status'])) {
    $id_po_transaksi = mysqli_real_escape_string($con, $_POST['id_po_transaksi']);
    $keterangan_status = mysqli_real_escape_string($con, $_POST['keterangan_status']);
    
    // Update database
    $query = mysqli_query($con, "UPDATE tbl_po_transaksi SET 
        keterangan_status = '$keterangan_status',
        updated_at = now() 
        WHERE id_po_transaksi = '$id_po_transaksi'");
    
    if($query) {
        echo json_encode([
            'success' => true,
            'message' => 'Keterangan berhasil diupdate'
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