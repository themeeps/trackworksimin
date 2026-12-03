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
    $searchQuery = " and bln_po like '%".$searchValue."%' or 
        user_created like '%".$searchValue."%' ";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_po) AS full_count
                 FROM tbl_po GROUP BY bln_po, thn_po,user_created) AS v ");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_po) AS full_count
                 FROM tbl_po WHERE 1=1 ".$searchQuery." GROUP BY bln_po, thn_po,user_created) AS v");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT id_po, bln_po, thn_po, created_at, updated_at, user_created, user_updated, userId FROM (
             SELECT id_po, bln_po, thn_po, created_at, updated_at, user_created, user_updated, userId FROM tbl_po WHERE 1=1 ".$searchQuery." GROUP BY bln_po, thn_po, user_created DESC limit ".$rowperpage." OFFSET ".$row.") as v WHERE 1=1 ORDER BY id_po DESC";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {
    $data[] = array(
            "no"=>$no++,
            "bln"=>$row['bln_po'],
            "thn"=>$row['thn_po'],
            "user"=>$row['user_created'],
            "dibuat"=>$row['created_at'],
            "diubah"=>$row['updated_at'],
            "id_po_detail"=>$row['id_po'],
            "id_po_edit"=>$row['id_po'],
            "id_po_hapus"=>$row['id_po']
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