<?php
// Koneksi ke database
include "../../config.php";
include "../../fungsi.php";

// Cek koneksi
if ($db->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

// Ambil bulan dan tahun saat ini
$currentMonth = date('m');
$currentYear = date('Y');

if(!empty($_SESSION['userAdmin'])){
    $fltradm = "AND a.user_created IN (".$_SESSION['userAdmin'].")";
    $fltradm2 = "AND user_created IN (".$_SESSION['userAdmin'].")";
}

// Query untuk total poin bulan ini
$queryMonth = "WITH LatestPoDetail AS (
    SELECT 
        a.id_customer,
        b.nama_cabang, 
        f.nama_customer,
        a.bln_poid,
        c.total_point
    FROM tbl_po_detail a
    JOIN tbl_cabang b ON a.daerah = b.kode_cabang
    JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
    JOIN tbl_barang d ON c.id_barang = d.id_barang
    JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
    JOIN tbl_customer f ON a.id_customer = f.id_customer
    WHERE a.id_customer = '$_SESSION[cusId]'
      AND a.bln_poid = '".$currentMonth."'
      AND a.thn_po = '".$currentYear."'
      $fltradm
),
MaxPoid AS (
    SELECT 
	MAX(id_po_detail) AS id_po_detail, 
        id_customer, 
        MAX(bln_poid) AS max_bln_poid
    FROM tbl_po_detail
    WHERE id_customer = '$_SESSION[cusId]'
      AND bln_poid = '".$currentMonth."'
      AND thn_po = '".$currentYear."'
      $fltradm2
    GROUP BY id_customer
)
SELECT 
    max_poid.id_po_detail,
    a.id_customer, 
    a.nama_cabang, 
    a.nama_customer, 
    COALESCE(SUM(CASE WHEN a.bln_poid = '".$currentMonth."' THEN a.total_point ELSE 0 END), 0) AS total_point
FROM LatestPoDetail a
JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
ORDER BY a.id_customer";
$resultMonth = $db->query($queryMonth);
$totalMonth = 0;
if ($resultMonth->num_rows > 0) {
    $row = $resultMonth->fetch_assoc();
    $totalMonth = $row['total_point'];
}

// Query untuk total poin tahun ini
$queryYear = "WITH LatestPoDetail AS (
    SELECT 
        a.id_customer,
        b.nama_cabang, 
        f.nama_customer,
        a.thn_po,
        c.total_point
    FROM tbl_po_detail a
    JOIN tbl_cabang b ON a.daerah = b.kode_cabang
    JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
    JOIN tbl_barang d ON c.id_barang = d.id_barang
    JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
    JOIN tbl_customer f ON a.id_customer = f.id_customer
    WHERE a.id_customer = '$_SESSION[cusId]'
      AND a.thn_po = '".$currentYear."'
      $fltradm
),
MaxPoid AS (
    SELECT 
	MAX(id_po_detail) AS id_po_detail, 
        id_customer
    FROM tbl_po_detail
    WHERE id_customer = '$_SESSION[cusId]'
      AND thn_po = '".$currentYear."'
      $fltradm2
    GROUP BY id_customer
)
SELECT 
    max_poid.id_po_detail,
    a.id_customer, 
    a.nama_cabang, 
    a.nama_customer, 
    COALESCE(SUM(CASE WHEN a.thn_po = '".$currentYear."' THEN a.total_point ELSE 0 END), 0) AS total_point
FROM LatestPoDetail a
JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
ORDER BY a.id_customer";
$resultYear = $db->query($queryYear);
$totalYear = 0;
if ($resultYear->num_rows > 0) {
    $row = $resultYear->fetch_assoc();
    $totalYear = $row['total_point'];
}

// Mengembalikan data dalam format JSON
echo json_encode([
    'totalMonth' => rupiah($totalMonth),
    'totalYear' => rupiah($totalYear)
]);

// Tutup koneksi
$con->close();
?>
