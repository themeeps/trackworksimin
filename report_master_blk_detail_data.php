<?php
require_once "config.php";

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length']; // Rows display per page
$columnIndex        = $_POST['order'][0]['column']; // Column index
$columnName         = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder    = $_POST['order'][0]['dir']; // asc or desc
$searchValue        = $_POST['search']['value']; // Search value

// Pastikan nilai default diatur jika $_POST['kategori'] tidak ada atau kosong
$satuan = isset($_POST['satuan']) ? $_POST['satuan'] : ''; // Pastikan variabel $satuan tetap ada
$total_by = isset($_POST['kategori']) && !empty($_POST['kategori']) ? (array) $_POST['kategori'] : ['Arwana', 'UNO', 'ARNA']; // Gunakan default jika kosong

// Bangun filter SQL
$fltr_total_by = "AND e.kategori IN ('" . implode("','", $total_by) . "')";

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " and plant like '%".$searchValue."%' or 
        user_created like '%".$searchValue."%' ";
}

$fltr = '';
if($_SESSION['role'] == 'USER') {
    $fltr.= "AND user_created='$_SESSION[userapp]'";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_detail) AS jmlData FROM(SELECT a.id_po_detail, b.`nama_cabang` FROM tbl_po_detail a, tbl_cabang b WHERE a.`daerah` = b.`kode_cabang` AND a.`tujuan` = 'BLK' AND a.id_forecast = '".$_GET['id']."' AND a.`user_created` = '".$_GET['usr']."' GROUP BY b.`nama_cabang`) AS v");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_detail) AS jmlData FROM(SELECT a.id_po_detail, b.`nama_cabang` FROM tbl_po_detail a, tbl_cabang b WHERE a.`daerah` = b.`kode_cabang` AND a.`tujuan` = 'BLK' AND a.id_forecast = '".$_GET['id']."' AND a.`user_created` = '".$_GET['usr']."' ".$searchQuery." GROUP BY b.`nama_cabang`) AS v");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

if($satuan == 'Dus'){
    $query_sum = "SUM(c.total) AS tot_ukuran_1,";
    $sql_satuan = "IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ADI 40x40' THEN c.`total` ELSE 0 END),0) AS ukuran_1,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ARW 40x40' THEN c.total ELSE 0 END),0) AS ukuran_2,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ADR 40x40' THEN c.total ELSE 0 END),0) AS ukuran_3,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ARR 40x40' THEN c.total ELSE 0 END),0) AS ukuran_4,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 50x50' THEN c.total ELSE 0 END),0) AS ukuran_5,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 40x40' THEN c.total ELSE 0 END),0) AS ukuran_6,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 30x60' THEN c.total ELSE 0 END),0) AS ukuran_7,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 60x60' THEN c.total ELSE 0 END),0) AS ukuran_8,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 40x40' THEN c.total ELSE 0 END),0) AS ukuran_9,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 25x40' THEN c.total ELSE 0 END),0) AS ukuran_10,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 25x25' THEN c.total ELSE 0 END),0) AS ukuran_11,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 50x50' THEN c.total ELSE 0 END),0) AS ukuran_12,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 40x40' THEN c.total ELSE 0 END),0) AS ukuran_13,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 30x60' THEN c.total ELSE 0 END),0) AS ukuran_14,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x50' THEN c.total ELSE 0 END),0) AS ukuran_15,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x40' THEN c.total ELSE 0 END),0) AS ukuran_16,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x25' THEN c.total ELSE 0 END),0) AS ukuran_17,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANS 60x60' THEN c.total ELSE 0 END),0) AS ukuran_18,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANR 60x60' THEN c.total ELSE 0 END),0) AS ukuran_19,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 25x40' THEN c.total ELSE 0 END),0) AS ukuran_20,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 50x50' THEN c.total ELSE 0 END),0) AS ukuran_21,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 60x60' THEN c.total ELSE 0 END),0) AS ukuran_22,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANS 60x120' THEN c.total ELSE 0 END),0) AS ukuran_23,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 60x60' THEN c.total ELSE 0 END),0) AS ukuran_24";

}else{
    $query_sum = "SUM(c.total_meter) AS tot_ukuran_1,";
    $sql_satuan = "IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ADI 40x40' THEN c.`total_meter` ELSE 0 END),0) AS ukuran_1,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ARW 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_2,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ADR 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_3,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ARR 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_4,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 50x50' THEN c.total_meter ELSE 0 END),0) AS ukuran_5,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_6,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 30x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_7,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 60x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_8,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_9,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 25x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_10,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UNO 25x25' THEN c.total_meter ELSE 0 END),0) AS ukuran_11,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 50x50' THEN c.total_meter ELSE 0 END),0) AS ukuran_12,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 40x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_13,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 30x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_14,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x50' THEN c.total_meter ELSE 0 END),0) AS ukuran_15,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_16,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UND 25x25' THEN c.total_meter ELSE 0 END),0) AS ukuran_17,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANS 60x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_18,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANR 60x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_19,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 25x40' THEN c.total_meter ELSE 0 END),0) AS ukuran_20,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 50x50' THEN c.total_meter ELSE 0 END),0) AS ukuran_21,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'UDR 60x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_22,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'ANS 60x120' THEN c.total_meter ELSE 0 END),0) AS ukuran_23,
    IFNULL(SUM(CASE WHEN e.nama_ukuran = 'GLO 60x60' THEN c.total_meter ELSE 0 END),0) AS ukuran_24";
}



$query_bln = mysqli_query($con,"SELECT bln_poid, thn_po FROM tbl_po_detail WHERE id_forecast = '".$_GET['id']."' GROUP BY id_forecast");
$data_bln = mysqli_fetch_array($query_bln);

## Fetch records
// $empQuery = "SELECT 
//     a.id_po_detail, 
//     a.bln_poid, 
//     b.nama_cabang, 
//     a.daerah, 
//     $sql_satuan
// FROM 
//     tbl_po_detail a
// JOIN 
//     tbl_cabang b ON a.daerah = b.kode_cabang
// JOIN 
//     tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
// JOIN 
//     tbl_barang d ON c.id_barang = d.id_barang
// JOIN 
//     tbl_ukuran e ON d.id_ukuran = e.id_ukuran
// WHERE 
//     a.tujuan = 'BLK'
//     AND a.user_created = '".$_GET['usr']."'
//     AND a.bln_poid <= '".$data_bln['bln_poid']."'
//     AND a.thn_po = '".$data_bln['thn_po']."'
// GROUP BY 
//     b.nama_cabang, 
//     a.daerah
// ORDER BY 
//     b.nama_cabang ASC";
$empQuery = "SELECT 
    a.id_po_detail, 
    a.bln_poid, 
    b.nama_cabang, 
    a.daerah, 
    $sql_satuan,
    IFNULL(g.target_blk, 0) AS target_blk
FROM 
    tbl_po_detail a
JOIN 
    tbl_cabang b ON a.daerah = b.kode_cabang
JOIN 
    tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
JOIN 
    tbl_barang d ON c.id_barang = d.id_barang
JOIN 
    tbl_ukuran e ON d.id_ukuran = e.id_ukuran
JOIN
    tbl_customer f ON a.id_customer = f.id_customer
LEFT JOIN 
    (SELECT a.id_customer, c.nama_cabang, SUM(ROUND(a.qty, 0)) AS target_blk FROM tbl_target_blk a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang WHERE a.bulan <= '".$data_bln['bln_poid']."' AND a.tahun = '".$data_bln['thn_po']."' GROUP BY c.nama_cabang) g ON f.`id_customer` = g.id_customer
WHERE 
    a.tujuan = 'BLK'
    AND a.user_created = '".$_GET['usr']."'
    AND a.bln_poid <= '".$data_bln['bln_poid']."'
    AND a.thn_po = '".$data_bln['thn_po']."'
GROUP BY 
    b.nama_cabang, 
    a.daerah
ORDER BY 
    b.nama_cabang ASC";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = 1;
while ($row = mysqli_fetch_array($empRecords)) {

//     $empQuery2 = mysqli_query($con,"SELECT 
//     b.id_customer, 
//     b.nama_cabang, 
//     b.nama_customer, 
//     SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_1,
//     SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_2,
//     SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_3,
//     SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_4,
//     SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_5,
//     SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_6,
//     SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_7,
//     SUM(CASE WHEN a.nama_ukuran = 'UNO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_8,
//     SUM(CASE WHEN a.nama_ukuran = 'UNO 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_9,
//     SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_10,
//     SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_11,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_12,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_13,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_14,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_15,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_16,
//     SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_17,
//     SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_18,
//     SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_19,
//     SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_20,
//     SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_21,
//     SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_22,
//     SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_23
// FROM 
//     (
//         SELECT * 
//         FROM tbl_ukuran 
//         ORDER BY nama_ukuran, kategori ASC
//     ) AS a
// LEFT JOIN 
//     (
//         SELECT 
//             a.id_customer,
//             b.nama_cabang, 
//             f.nama_customer,
//             $query_sum
//             e.nama_ukuran
//         FROM tbl_po_detail a
//         JOIN tbl_cabang b ON a.daerah = b.kode_cabang
//         JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
//         JOIN tbl_barang d ON c.id_barang = d.id_barang
//         JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
//         JOIN tbl_customer f ON a.id_customer = f.id_customer
//         WHERE a.tujuan = 'BLK'
//           AND a.`user_created` = '".$_GET['usr']."'
//           AND a.bln_poid <= '".$data_bln['bln_poid']."'
//           AND a.thn_po = '".$data_bln['thn_po']."'
//           AND a.`daerah` = '".$row['daerah']."'
//         GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer
//     ) AS b 
// ON a.nama_ukuran = b.nama_ukuran
// GROUP BY b.id_customer, b.nama_cabang, b.nama_customer
// HAVING b.id_customer IS NOT NULL");

$empQuery2 = mysqli_query($con,"SELECT 
    b.id_customer, 
    b.nama_cabang, 
    b.nama_customer, 
    SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_1,
    SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_2,
    SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_3,
    SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_4,
    SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_5,
    SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_6,
    SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_7,
    SUM(CASE WHEN a.nama_ukuran = 'UNO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_8,
    SUM(CASE WHEN a.nama_ukuran = 'UNO 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_9,
    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_10,
    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_11,
    SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_12,
    SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_13,
    SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_14,
    SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_15,
    SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_16,
    SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_17,
    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_18,
    SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_19,
    SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_20,
    SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_21,
    SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_22,
    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_23,
    SUM(CASE WHEN a.nama_ukuran = 'GLO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_24,
    IFNULL(b.target_blk, 0) AS target_blk
FROM 
    (
        SELECT * 
        FROM tbl_ukuran 
        ORDER BY nama_ukuran, kategori ASC
    ) AS a
LEFT JOIN 
    (
        SELECT 
            a.id_customer,
            b.nama_cabang, 
            f.nama_customer,
            $query_sum
            e.nama_ukuran,
            g.target_blk
        FROM tbl_po_detail a
        JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        JOIN tbl_barang d ON c.id_barang = d.id_barang
        JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        JOIN tbl_customer f ON a.id_customer = f.id_customer
        LEFT JOIN 
        (SELECT a.id_customer, c.nama_cabang, SUM(ROUND(a.qty, 0)) AS target_blk FROM tbl_target_blk a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer 
        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang WHERE a.bulan <= '".$data_bln['bln_poid']."' AND a.tahun = '".$data_bln['thn_po']."' GROUP BY a.`id_customer`) g ON f.`id_customer` = g.id_customer
        WHERE a.tujuan = 'BLK'
          AND a.`user_created` = '".$_GET['usr']."'
          AND a.bln_poid <= '".$data_bln['bln_poid']."'
          AND a.thn_po = '".$data_bln['thn_po']."'
          AND a.`daerah` = '".$row['daerah']."'
        GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer
    ) AS b 
ON a.nama_ukuran = b.nama_ukuran
GROUP BY b.id_customer, b.nama_cabang, b.nama_customer
HAVING b.id_customer IS NOT NULL");

    if(mysqli_num_rows($empQuery2) > 0){
        while($row2 = mysqli_fetch_array($empQuery2)){
            $data_child = array(
                "nama_cabang_child"=>strtoupper($row2['nama_cabang']),
                "nama_customer"=>$row2['nama_customer'],
                "bln_1_child"=>$row2['ukuran_1'],
                "bln_2_child"=>$row2['ukuran_2'],
                "bln_3_child"=>$row2['ukuran_3'],
                "bln_4_child"=>$row2['ukuran_4'],
                "bln_5_child"=>$row2['ukuran_5'],
                "bln_6_child"=>$row2['ukuran_6'],
                "bln_7_child"=>$row2['ukuran_7'],
                "bln_8_child"=>$row2['ukuran_8'],
                "bln_9_child"=>$row2['ukuran_9'],
                "bln_10_child"=>$row2['ukuran_10'],
                "bln_11_child"=>$row2['ukuran_11'],
                "bln_12_child"=>$row2['ukuran_12'],
                "bln_13_child"=>$row2['ukuran_13'],
                "bln_14_child"=>$row2['ukuran_14'],
                "bln_15_child"=>$row2['ukuran_15'],
                "bln_16_child"=>$row2['ukuran_16'],
                "bln_17_child"=>$row2['ukuran_17'],
                "bln_18_child"=>$row2['ukuran_18'],
                "bln_19_child"=>$row2['ukuran_19'],
                "bln_20_child"=>$row2['ukuran_20'],
                "bln_21_child"=>$row2['ukuran_21'],
                "bln_22_child"=>$row2['ukuran_22'],
                "bln_23_child"=>$row2['ukuran_23'],
                "bln_24_child"=>$row2['ukuran_24'],
                "target_blk_child"=>$row2['target_blk'],
                "id_child"=>$row2['id_po_detail']
            );
            $datach[] = $data_child;
        }
    }
    $data[] = array(
            "no"=>$no++,
            "nama_cabang"=>strtoupper($row['nama_cabang']),
            "daerah"=>$row['daerah'],
            "bln_1"=>$row['ukuran_1'],
            "bln_2"=>$row['ukuran_2'],
            "bln_3"=>$row['ukuran_3'],
            "bln_4"=>$row['ukuran_4'],
            "bln_5"=>$row['ukuran_5'],
            "bln_6"=>$row['ukuran_6'],
            "bln_7"=>$row['ukuran_7'],
            "bln_8"=>$row['ukuran_8'],
            "bln_9"=>$row['ukuran_9'],
            "bln_10"=>$row['ukuran_10'],
            "bln_11"=>$row['ukuran_11'],
            "bln_12"=>$row['ukuran_12'],
            "bln_13"=>$row['ukuran_13'],
            "bln_14"=>$row['ukuran_14'],
            "bln_15"=>$row['ukuran_15'],
            "bln_16"=>$row['ukuran_16'],
            "bln_17"=>$row['ukuran_17'],
            "bln_18"=>$row['ukuran_18'],
            "bln_19"=>$row['ukuran_19'],
            "bln_20"=>$row['ukuran_20'],
            "bln_21"=>$row['ukuran_21'],
            "bln_22"=>$row['ukuran_22'],
            "bln_23"=>$row['ukuran_23'],
            "bln_24"=>$row['ukuran_24'],
            "target_blk"=>$row['target_blk'],
            "id"=>$row['id_po_detail'],
            "childed" => $datach,
        );

        unset($datach);
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);

?>