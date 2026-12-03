<?php
require_once "config.php";
require_once "fungsi.php";

$kode = $_GET["edit"];
$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
$data_forecast  = mysqli_fetch_array($query_forecast);
$satuan         = $_POST['satuan'];
$user           = $_GET['userapp'];
$bln            = $data_forecast['bln_forecast'];
$thn            = $data_forecast['thn_forecast'];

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
    $searchQuery = " and a.nama_customer like '%".$searchValue."%' or 
        a.user_created like '%".$searchValue."%' ";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(DISTINCT d.`nama_region`) AS full_count FROM tbl_po_detail a 
LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
AND a.`user_created` = '$user'");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(DISTINCT d.`nama_region`) AS full_count FROM tbl_po_detail a 
LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
AND a.`user_created` = '$user'  ".$searchQuery."");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

if($satuan == 'Dus'){
    $sql_satuan = "CASE WHEN a.tujuan = 'GUDANG' THEN b.`total` ELSE 0 END";
    $sql_satuan2 = "CASE WHEN a.tujuan = 'BLK' THEN b.`total` ELSE 0 END";

}else{
    $sql_satuan = "CASE WHEN a.tujuan = 'GUDANG' THEN b.`total_meter` ELSE 0 END";
    $sql_satuan2 = "CASE WHEN a.tujuan = 'BLK' THEN b.`total_METER` ELSE 0 END";
}

## Fetch records
$empQuery = "SELECT d.`nama_region`, d.`kode_region`,
IFNULL(SUM($sql_satuan),0) AS total_gudang,
IFNULL(SUM($sql_satuan2),0) AS total_blk, a.id_po, a.id_po_detail FROM tbl_po_detail a 
LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
AND a.`user_created` = '$user' GROUP BY d.`nama_region` ASC";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$data_child = array();
$no = $row+1;

while ($row = mysqli_fetch_array($empRecords)) {
    $empQuery2 = mysqli_query($con,"SELECT c.`nama_cabang`, c.`kode_cabang`, 
        IFNULL(SUM($sql_satuan),0) AS total_gudang,
        IFNULL(SUM($sql_satuan2),0) AS total_blk FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
        AND a.`user_created` = '$user' AND c.`kode_region` = '".$row['kode_region']."' GROUP BY c.`nama_cabang` ASC");
    
    if(mysqli_num_rows($empQuery2) > 0){
        while($row2 = mysqli_fetch_array($empQuery2)){

            $data_child = array(
                "kode_cabang"=>$row2['kode_cabang'],
                "nama_cabang"=>ucwords($row2['nama_cabang']),
                "tot_gudang_cabang"=>$row2['total_gudang'],
                "tot_blk_cabang"=>$row2['total_blk'],
                "tot_cabang"=>$row2['total_gudang']+$row2['total_blk'],
            );

            $datach[] = $data_child;
        }
    }

    $data[] = array(
            "no"=>$no++,
            "nama_customer"=>strtoupper($row['nama_region']),
            "tot_gudang"=>$row['total_gudang'],
            "tot_blk"=>$row['total_blk'],
            "total"=>$row['total_gudang']+$row['total_blk'],
            "id_po"=>$row['id_po'],
            "id_po_detail"=>$row['id_po_detail'],
            "role" => $_SESSION['role'],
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