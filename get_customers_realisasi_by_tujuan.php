<?php
// File: get_customers_realisasi_by_tujuan.php

// Matikan semua error reporting untuk output JSON
error_reporting(0);
ini_set('display_errors', 0);

// Header JSON harus pertama kali dikirim
header('Content-Type: application/json');

// Include koneksi database
require_once("config.php"); // Sesuaikan dengan file koneksi Anda

// Cek apakah data POST tersedia
if(!isset($_POST['bulan']) || !isset($_POST['tahun']) || !isset($_POST['tujuan'])) {
    echo json_encode(['error' => 'Parameter tidak lengkap']);
    exit;
}

$bln = mysqli_real_escape_string($con, $_POST['bulan']);
$thn = mysqli_real_escape_string($con, $_POST['tahun']);
$tujuan = mysqli_real_escape_string($con, $_POST['tujuan']);

$query = mysqli_query($con, "SELECT * FROM (
    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan,
        a.plant
    FROM tbl_p1 a
    INNER JOIN tbl_p1_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn' 
    AND a.tujuan = '$tujuan'
    GROUP BY a.nm_customer, a.alamat, a.plant

    UNION ALL

    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan,
        a.plant
    FROM tbl_p2 a
    INNER JOIN tbl_p2_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn'
    AND a.tujuan = '$tujuan'
    GROUP BY a.nm_customer, a.alamat, a.plant

    UNION ALL

    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan,
        a.plant
    FROM tbl_p3 a
    INNER JOIN tbl_p3_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn'
    AND a.tujuan = '$tujuan'
    GROUP BY a.nm_customer, a.alamat, a.plant

    UNION ALL

    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan,
        a.plant
    FROM tbl_p4 a
    INNER JOIN tbl_p4_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn'
    AND a.tujuan = '$tujuan'
    GROUP BY a.nm_customer, a.alamat, a.plant

    UNION ALL

    SELECT 
        a.nm_customer,
        a.status_customer,
        a.alamat,
        a.tujuan,
        a.plant
    FROM tbl_p5 a
    INNER JOIN tbl_p5_detail b ON a.no_sj = b.no_sj
    WHERE MONTH(a.tgl_sj) = '$bln' AND YEAR(a.tgl_sj) = '$thn'
    AND a.tujuan = '$tujuan'
    GROUP BY a.nm_customer, a.alamat, a.plant
) AS v 
GROUP BY v.nm_customer, v.alamat, v.plant
ORDER BY v.nm_customer ASC");

if(!$query) {
    echo json_encode(['error' => 'Query error: ' . mysqli_error($con)]);
    exit;
}

$data = array();
while($row = mysqli_fetch_assoc($query)) {
    $data[] = array(
        'nm_customer' => $row['nm_customer'],
        'alamat' => $row['alamat'],
        'status_customer' => $row['status_customer'],
        'tujuan' => $row['tujuan'],
        'plant' => $row['plant']
    );
}

echo json_encode($data);
?>