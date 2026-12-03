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
    $searchQuery .= " and nmr_sj like '%".$searchValue."%' or motif like '%".$searchValue."%'";
}

// $query_cabang = mysqli_query($con,"SELECT * FROM tbl_cabang WHERE kode_cabang = '".$_GET['drh']."'");
// $data_cabang = mysqli_fetch_array($query_cabang);
## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_realisasi_all) AS jmlData FROM tbl_po_realisasi_all WHERE user_created = '".$_SESSION['userapp']."' AND plant != '' ORDER BY nmr_sj ASC");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_realisasi_all) AS jmlData FROM tbl_po_realisasi_all WHERE user_created = '".$_SESSION['userapp']."' AND plant != '' ".$searchQuery." ORDER BY nmr_sj ASC");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT * FROM tbl_po_realisasi_all WHERE user_created = '".$_SESSION['userapp']."' AND plant != '' ".$searchQuery." ORDER BY tgl_realisasi DESC limit ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);

##Hitung Total

$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {

    $data[] = array(
        "no"=>$no++,
        "tgl_realisasi"=>$row['tgl_realisasi'],
        "nmr_sj"=>$row['nmr_sj'],
        "customer"=>$row['customer'],
        "daerah"=>$row['daerah'],
        "plant"=>$row['plant'],
        "motif"=>$row['motif'],
        "ukuran"=>$row['ukuran'],
        "tipe"=>$row['tipe'],
        "warna"=>$row['warna'],
        "exp"=>$row['exp'],
        "eco"=>$row['eco'],
        "total"=>$row['total'],
        "shading"=>$row['shading'],
        "ket_1"=>$row['ket_1'],
        "ket_2"=>$row['ket_2'],
        "subplant"=>$row['subplant'],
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