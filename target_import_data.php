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

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery .= " and nm_cabang like '%".$searchValue."%' or nama_ukuran like '%".$searchValue."%'";
}

// $query_cabang = mysqli_query($con,"SELECT * FROM tbl_cabang WHERE kode_cabang = '".$_GET['drh']."'");
// $data_cabang = mysqli_fetch_array($query_cabang);
## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(id_target) AS jmlData FROM tbl_target");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(id_target) AS jmlData FROM tbl_target' WHERE 1=1 ".$searchQuery."");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT * FROM tbl_target WHERE 1=1 ".$searchQuery." ORDER BY nm_cabang DESC limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);

##Hitung Total

$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {

    $data[] = array(
        "no"=>$no++,
        "nm_cabang"=>$row['nm_cabang'],
        "tujuan"=>$row['tujuan'],
        "nama_ukuran"=>$row['nama_ukuran'],
        "bulan"=>$row['bulan'],
        "tahun"=>$row['tahun'],
        "qty"=>$row['qty'],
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