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
    $query_sum = "SUM(c.total) AS total_by";
    $satuan_cus = "c.total";
    $sql_satuan = "SUM(CASE WHEN a.`bln_poid` = 1 THEN c.total ELSE 0 END) AS bln_1,
    SUM(CASE WHEN a.`bln_poid` = 2 THEN c.total ELSE 0 END) AS bln_2,
    SUM(CASE WHEN a.`bln_poid` = 3 THEN c.total ELSE 0 END) AS bln_3,
    SUM(CASE WHEN a.`bln_poid` = 4 THEN c.total ELSE 0 END) AS bln_4,
    SUM(CASE WHEN a.`bln_poid` = 5 THEN c.total ELSE 0 END) AS bln_5,
    SUM(CASE WHEN a.`bln_poid` = 6 THEN c.total ELSE 0 END) AS bln_6,
    SUM(CASE WHEN a.`bln_poid` = 7 THEN c.total ELSE 0 END) AS bln_7,
    SUM(CASE WHEN a.`bln_poid` = 8 THEN c.total ELSE 0 END) AS bln_8,
    SUM(CASE WHEN a.`bln_poid` = 9 THEN c.total ELSE 0 END) AS bln_9,
    SUM(CASE WHEN a.`bln_poid` = 10 THEN c.total ELSE 0 END) AS bln_10,
    SUM(CASE WHEN a.`bln_poid` = 11 THEN c.total ELSE 0 END) AS bln_11,
    SUM(CASE WHEN a.`bln_poid` = 12 THEN c.total ELSE 0 END) AS bln_12";

    $sql_satuan2 = "COALESCE(SUM(CASE WHEN a.bln_poid = 1 THEN a.total ELSE 0 END), 0) AS bln_1,
    COALESCE(SUM(CASE WHEN a.bln_poid = 2 THEN a.total ELSE 0 END), 0) AS bln_2,
    COALESCE(SUM(CASE WHEN a.bln_poid = 3 THEN a.total ELSE 0 END), 0) AS bln_3,
    COALESCE(SUM(CASE WHEN a.bln_poid = 4 THEN a.total ELSE 0 END), 0) AS bln_4,
    COALESCE(SUM(CASE WHEN a.bln_poid = 5 THEN a.total ELSE 0 END), 0) AS bln_5,
    COALESCE(SUM(CASE WHEN a.bln_poid = 6 THEN a.total ELSE 0 END), 0) AS bln_6,
    COALESCE(SUM(CASE WHEN a.bln_poid = 7 THEN a.total ELSE 0 END), 0) AS bln_7,
    COALESCE(SUM(CASE WHEN a.bln_poid = 8 THEN a.total ELSE 0 END), 0) AS bln_8,
    COALESCE(SUM(CASE WHEN a.bln_poid = 9 THEN a.total ELSE 0 END), 0) AS bln_9,
    COALESCE(SUM(CASE WHEN a.bln_poid = 10 THEN a.total ELSE 0 END), 0) AS bln_10,
    COALESCE(SUM(CASE WHEN a.bln_poid = 11 THEN a.total ELSE 0 END), 0) AS bln_11,
    COALESCE(SUM(CASE WHEN a.bln_poid = 12 THEN a.total ELSE 0 END), 0) AS bln_12";

}else{
    $query_sum = "SUM(c.total_meter) AS total_by";
    $satuan_cus = "c.total_meter";
    $sql_satuan = "SUM(CASE WHEN a.`bln_poid` = 1 THEN c.total_meter ELSE 0 END) AS bln_1,
    SUM(CASE WHEN a.`bln_poid` = 2 THEN c.total_meter ELSE 0 END) AS bln_2,
    SUM(CASE WHEN a.`bln_poid` = 3 THEN c.total_meter ELSE 0 END) AS bln_3,
    SUM(CASE WHEN a.`bln_poid` = 4 THEN c.total_meter ELSE 0 END) AS bln_4,
    SUM(CASE WHEN a.`bln_poid` = 5 THEN c.total_meter ELSE 0 END) AS bln_5,
    SUM(CASE WHEN a.`bln_poid` = 6 THEN c.total_meter ELSE 0 END) AS bln_6,
    SUM(CASE WHEN a.`bln_poid` = 7 THEN c.total_meter ELSE 0 END) AS bln_7,
    SUM(CASE WHEN a.`bln_poid` = 8 THEN c.total_meter ELSE 0 END) AS bln_8,
    SUM(CASE WHEN a.`bln_poid` = 9 THEN c.total_meter ELSE 0 END) AS bln_9,
    SUM(CASE WHEN a.`bln_poid` = 10 THEN c.total_meter ELSE 0 END) AS bln_10,
    SUM(CASE WHEN a.`bln_poid` = 11 THEN c.total_meter ELSE 0 END) AS bln_11,
    SUM(CASE WHEN a.`bln_poid` = 12 THEN c.total_meter ELSE 0 END) AS bln_12";

    $sql_satuan2 = "COALESCE(SUM(CASE WHEN a.bln_poid = 1 THEN a.total_meter ELSE 0 END), 0) AS bln_1,
    COALESCE(SUM(CASE WHEN a.bln_poid = 2 THEN a.total_meter ELSE 0 END), 0) AS bln_2,
    COALESCE(SUM(CASE WHEN a.bln_poid = 3 THEN a.total_meter ELSE 0 END), 0) AS bln_3,
    COALESCE(SUM(CASE WHEN a.bln_poid = 4 THEN a.total_meter ELSE 0 END), 0) AS bln_4,
    COALESCE(SUM(CASE WHEN a.bln_poid = 5 THEN a.total_meter ELSE 0 END), 0) AS bln_5,
    COALESCE(SUM(CASE WHEN a.bln_poid = 6 THEN a.total_meter ELSE 0 END), 0) AS bln_6,
    COALESCE(SUM(CASE WHEN a.bln_poid = 7 THEN a.total_meter ELSE 0 END), 0) AS bln_7,
    COALESCE(SUM(CASE WHEN a.bln_poid = 8 THEN a.total_meter ELSE 0 END), 0) AS bln_8,
    COALESCE(SUM(CASE WHEN a.bln_poid = 9 THEN a.total_meter ELSE 0 END), 0) AS bln_9,
    COALESCE(SUM(CASE WHEN a.bln_poid = 10 THEN a.total_meter ELSE 0 END), 0) AS bln_10,
    COALESCE(SUM(CASE WHEN a.bln_poid = 11 THEN a.total_meter ELSE 0 END), 0) AS bln_11,
    COALESCE(SUM(CASE WHEN a.bln_poid = 12 THEN a.total_meter ELSE 0 END), 0) AS bln_12";
}



$query_bln = mysqli_query($con,"SELECT bln_poid, thn_po FROM tbl_po_detail WHERE id_forecast = '".$_GET['id']."' GROUP BY id_forecast");
$data_bln = mysqli_fetch_array($query_bln);

## Fetch records
$empQuery = "SELECT a.id_po_detail, a.bln_poid, a.nama_cabang, a.daerah, IFNULL(a.bln_1,0) AS bln_1, IFNULL(a.bln_2,0) AS bln_2, IFNULL(a.bln_3,0) AS bln_3, IFNULL(a.bln_4,0) AS bln_4, IFNULL(a.bln_5,0) AS bln_5, IFNULL(a.bln_6,0) AS bln_6, IFNULL(a.bln_7,0) AS bln_7, IFNULL(a.bln_8,0) AS bln_8, IFNULL(a.bln_9,0) AS bln_9, IFNULL(a.bln_10,0) AS bln_10, IFNULL(a.bln_11,0) AS bln_11, IFNULL(a.bln_12,0) AS bln_12
FROM(
SELECT 
    a.`id_po_detail`,
    a.bln_poid,
    b.`nama_cabang`, 
    a.`daerah`, 
    $sql_satuan
FROM 
    tbl_po_detail a
JOIN 
    tbl_cabang b ON a.`daerah` = b.`kode_cabang`
JOIN 
    tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
JOIN 
    tbl_barang d ON c.id_barang = d.id_barang
JOIN 
    tbl_ukuran e ON d.id_ukuran = e.id_ukuran
WHERE 
    a.`tujuan` = 'BLK' 
    AND a.`user_created` = '".$_GET['usr']."'
    AND a.bln_poid <= ".$data_bln['bln_poid']."
    AND a.thn_po = ".$data_bln['thn_po']."
    $fltr_total_by
GROUP BY 
    b.`nama_cabang`, 
    a.`daerah`
ORDER BY 
    b.`nama_cabang` ASC
) AS a";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = 1;
while ($row = mysqli_fetch_array($empRecords)) {

    $empQuery2 = mysqli_query($con,"WITH LatestPoDetail AS (
    SELECT 
        a.id_customer,
        b.nama_cabang, 
        f.nama_customer,
        a.bln_poid,
        $satuan_cus
    FROM tbl_po_detail a
    JOIN tbl_cabang b ON a.daerah = b.kode_cabang
    JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
    JOIN tbl_barang d ON c.id_barang = d.id_barang
    JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
    JOIN tbl_customer f ON a.id_customer = f.id_customer
    WHERE a.tujuan = 'BLK'
      AND a.`user_created` = '".$_GET['usr']."'
      AND a.bln_poid <= ".$data_bln['bln_poid']."
      AND a.thn_po = ".$data_bln['thn_po']."
      AND a.`daerah` = '".$row['daerah']."'
      $fltr_total_by
),
MaxPoid AS (
SELECT 
    id_po_detail,
    id_customer,
    bln_poid AS max_bln_poid
FROM(
    SELECT 
    t.id_po_detail,
    t.id_customer,
    t.bln_poid
FROM 
    tbl_po_detail t
JOIN (
    SELECT 
        id_customer,
        MAX(bln_poid) AS max_bln_poid
    FROM 
        tbl_po_detail
    WHERE 
        tujuan = 'BLK'
        AND `user_created` = '".$_GET['usr']."'
        AND bln_poid <= ".$data_bln['bln_poid']."
        AND thn_po = ".$data_bln['thn_po']."
        AND `daerah` = '".$row['daerah']."'
    GROUP BY 
        id_customer
) AS max_bln
ON t.id_customer = max_bln.id_customer
AND t.bln_poid = max_bln.max_bln_poid
WHERE 
    t.tujuan = 'BLK'
    AND t.`user_created` = '".$_GET['usr']."'
    AND t.bln_poid <= ".$data_bln['bln_poid']."
    AND t.thn_po = ".$data_bln['thn_po']."
    AND t.`daerah` = '".$row['daerah']."')AS v 
)
SELECT 
    max_poid.id_po_detail,
    a.id_customer, 
    a.nama_cabang, 
    a.nama_customer, 
    $sql_satuan2
FROM LatestPoDetail a
JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
WHERE a.bln_poid <= max_poid.max_bln_poid
GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
ORDER BY a.id_customer");

    if(mysqli_num_rows($empQuery2) > 0){
        while($row2 = mysqli_fetch_array($empQuery2)){
            $total_child = $row2['bln_1']+$row2['bln_2']+$row2['bln_3']+$row2['bln_4']+$row2['bln_5']+$row2['bln_6']+$row2['bln_7']+$row2['bln_8']+$row2['bln_9']+$row2['bln_10']+$row2['bln_11']+$row2['bln_12'];
            $data_child = array(
                "nama_cabang_child"=>strtoupper($row2['nama_cabang']),
                "nama_customer"=>$row2['nama_customer'],
                "bln_1_child"=>$row2['bln_1'],
                "bln_2_child"=>$row2['bln_2'],
                "bln_3_child"=>$row2['bln_3'],
                "bln_4_child"=>$row2['bln_4'],
                "bln_5_child"=>$row2['bln_5'],
                "bln_6_child"=>$row2['bln_6'],
                "bln_7_child"=>$row2['bln_7'],
                "bln_8_child"=>$row2['bln_8'],
                "bln_9_child"=>$row2['bln_9'],
                "bln_10_child"=>$row2['bln_10'],
                "bln_11_child"=>$row2['bln_11'],
                "bln_12_child"=>$row2['bln_12'],
                "total_child"=>$total_child,
                "total_avg_child"=>(!empty($data_bln['bln_poid']) ? $total_child/$data_bln['bln_poid'] : 0),
                "id_child"=>$row2['id_po_detail']
            );
            $datach[] = $data_child;
        }
    }

    $total = $row['bln_1']+$row['bln_2']+$row['bln_3']+$row['bln_4']+$row['bln_5']+$row['bln_6']+$row['bln_7']+$row['bln_8']+$row['bln_9']+$row['bln_10']+$row['bln_11']+$row['bln_12'];
    $data[] = array(
            "no"=>$no++,
            "nama_cabang"=>strtoupper($row['nama_cabang']),
            "daerah"=>$row['daerah'],
            "bln_1"=>$row['bln_1'],
            "bln_2"=>$row['bln_2'],
            "bln_3"=>$row['bln_3'],
            "bln_4"=>$row['bln_4'],
            "bln_5"=>$row['bln_5'],
            "bln_6"=>$row['bln_6'],
            "bln_7"=>$row['bln_7'],
            "bln_8"=>$row['bln_8'],
            "bln_9"=>$row['bln_9'],
            "bln_10"=>$row['bln_10'],
            "bln_11"=>$row['bln_11'],
            "bln_12"=>$row['bln_12'],
            "tot_bln"=>$total,
            "tot_real"=>(!empty($data_bln['bln_poid']) ? $total/$data_bln['bln_poid'] : 0),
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


// SELECT 
// MAX(id_po_detail) AS id_po_detail, 
//     id_customer, 
//     MAX(bln_poid) AS max_bln_poid
// FROM tbl_po_detail
// WHERE tujuan = 'BLK'
//     AND `user_created` = '".$_GET['usr']."'
//     AND bln_poid <= ".$data_bln['bln_poid']."
//     AND thn_po = ".$data_bln['thn_po']."
//     AND `daerah` = '".$row['daerah']."'
// GROUP BY id_customer

?>