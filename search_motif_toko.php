<?php
include "config.php";

$motif = mysqli_real_escape_string($con, $_POST['motif']);
$id_forecast = mysqli_real_escape_string($con, $_POST['id_forecast']);

if(empty($motif)) {
    echo json_encode(['success' => false, 'message' => 'Motif tidak boleh kosong']);
    exit;
}

// Query untuk mencari toko yang memiliki motif tertentu
$query = "
    SELECT 
        pd.nama_customer,
        c.nama_cabang as daerah,
        SUM(ptd.jml_po) as total_po,
        COUNT(DISTINCT pd.id_po_detail) as jumlah_toko
    FROM tbl_po_transaksi pt
    INNER JOIN tbl_po_detail pd ON pt.id_po_detail = pd.id_po_detail
    INNER JOIN tbl_cabang c ON pd.daerah = c.kode_cabang
    INNER JOIN tbl_po_transaksi_detail ptd ON pt.id_po_transaksi = ptd.id_po_transaksi
    WHERE pt.motif = '$motif'
    AND pd.id_forecast = '$id_forecast'
    GROUP BY pd.id_po_detail, pd.nama_customer, c.nama_cabang
    ORDER BY total_po DESC
";

$result = mysqli_query($con, $query);

if(!$result) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . mysqli_error($con)]);
    exit;
}

$data = [];
$totalToko = 0;

while($row = mysqli_fetch_assoc($result)) {
    $data[] = [
        'nama_customer' => $row['nama_customer'],
        'daerah' => $row['daerah'],
        'total_po' => number_format($row['total_po'], 0, ',', '.')
    ];
    $totalToko++;
}

if($totalToko > 0) {
    echo json_encode([
        'success' => true,
        'count' => $totalToko,
        'data' => $data
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Motif tidak ditemukan di toko manapun'
    ]);
}

mysqli_close($con);
?>