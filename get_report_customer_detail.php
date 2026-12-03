<?php
// Koneksi ke database
include 'config.php'; // Pastikan file koneksi Anda sesuai

// Terima input dari POST
$id_po_detail = isset($_POST['id_po_detail']) ? $_POST['id_po_detail'] : '';

// Validasi input
if (empty($id_po_detail)) {
    echo json_encode([]);
    exit;
}

// Ambil bulan, tahun, kode forecast, tujuan, daerah dari id_po_detail
// Diasumsikan ada info ini di tabel tbl_po_detail
$queryInfo = mysqli_query($con, "
    SELECT id_forecast, bln_po, thn_po, tujuan, daerah, id_customer
    FROM tbl_po_detail
    WHERE id_po_detail = '$id_po_detail'
    LIMIT 1
");

if (!$queryInfo || mysqli_num_rows($queryInfo) == 0) {
    echo json_encode([]);
    exit;
}

$info = mysqli_fetch_assoc($queryInfo);

// Variabel dari database
$kode = $info['id_forecast'];
$bln = $info['bln_po'];
$thn = $info['thn_po'];
$tujuan = $info['tujuan'];
$id = $info['daerah'];
$id_customer = $info['id_customer'];

// Ambil nama customer
$queryCustomer = mysqli_query($con, "SELECT a.nama_customer, b.nama_cabang FROM tbl_customer a, tbl_cabang b WHERE a.kode_cabang = b.kode_cabang AND a.id_customer = '$id_customer'");
$rowCustomer = mysqli_fetch_assoc($queryCustomer);
$nama_customer = $rowCustomer ? $rowCustomer['nama_customer'] : 'Unknown';
$nama_cabang = $rowCustomer ? $rowCustomer['nama_cabang'] : 'Unknown';

// Query utama
$query = mysqli_query($con, "WITH ukuran_reference AS (
        SELECT nama_ukuran FROM tbl_ukuran
    )
    SELECT 
        '$nama_customer' AS nama_customer,
        '$nama_cabang' AS nama_cabang,
        IFNULL(a.total_real, 0) AS total_real,
        IFNULL(b.total_po, 0) AS total_po,
        c.nama_ukuran
    FROM ukuran_reference c

    LEFT JOIN (
        SELECT 
            b.ukuran,
            SUM(b.total) AS total_real 
        FROM 
            tbl_po_detail a 
        LEFT JOIN 
            tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
        WHERE 
            a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.daerah = '$id'
            AND a.id_customer = '$id_customer'
        GROUP BY b.ukuran
    ) AS a ON c.nama_ukuran = a.ukuran 

    LEFT JOIN (
        SELECT 
            b.ukuran,
            SUM(b.jml_po) AS total_po
        FROM 
            tbl_po_detail a 
        LEFT JOIN 
            tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
        WHERE 
            a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.daerah = '$id'
            AND a.id_customer = '$id_customer'
        GROUP BY b.ukuran
    ) AS b ON c.nama_ukuran = b.ukuran 

    WHERE
        (IFNULL(a.total_real, 0) > 0 OR IFNULL(b.total_po, 0) > 0)
    ORDER BY c.nama_ukuran ASC
");

// Format output ke array
$result = [];
while ($row = mysqli_fetch_assoc($query)) {
    $result[] = [
        'nama_customer' => $row['nama_customer'],
        'nama_cabang' => $row['nama_cabang'],
        'ukuran' => $row['nama_ukuran'],
        'po_dus' => (int)$row['total_po'],
        'realisasi_dus' => (int)$row['total_real']
    ];
}

// Return JSON
header('Content-Type: application/json');
echo json_encode($result);
?>
