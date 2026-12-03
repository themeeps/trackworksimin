<?php
require_once "config.php";
require_once "fungsi.php";

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length']; // Rows display per page
$columnIndex        = $_POST['order'][0]['column']; // Column index
$columnName         = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder    = $_POST['order'][0]['dir']; // asc or desc
$searchValue        = $_POST['search']['value']; // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery .= " and b.nama_customer like '%".$searchValue."%' or a.nama_paket like '%".$searchValue."%'";
}

// $query_cabang = mysqli_query($con,"SELECT * FROM tbl_cabang WHERE kode_cabang = '".$_GET['drh']."'");
// $data_cabang = mysqli_fetch_array($query_cabang);
## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(a.id_paket_master) AS jmlData FROM tbl_paket_master a, tbl_customer b WHERE a.id_customer = b.id_customer");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(a.id_paket_master) AS jmlData FROM tbl_paket_master a, tbl_customer b WHERE a.id_customer = b.id_customer ".$searchQuery."");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT a.*, b.nama_customer FROM tbl_paket_master a, tbl_customer b WHERE a.id_customer = b.id_customer ".$searchQuery." ORDER BY a.tahun, a.bulan DESC limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);

##Hitung Total

$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {

    $data[] = array(
        "no"=>$no++,
        "customer"=>$row['nama_customer'],
        "paket"=>$row['nama_paket'],
        "periode"=>$row['periode'],
        "total_paket"=>rupiah($row['total_paket']),
        "total_bulanan"=>rupiah($row['total_bulanan']),
        "bln"=>namaBulan($row['bulan']),
        "thn"=>$row['tahun'],
        "userCreated"=>$row['user_created']
    );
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