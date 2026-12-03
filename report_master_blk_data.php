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
    $searchQuery = " and plant like '%".$searchValue."%' or 
        user_created like '%".$searchValue."%' ";
}

$fltr = '';
if($_SESSION['role'] == 'USER') {
    $fltr.= "AND user_created='$_SESSION[userapp]'";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_forecast) AS full_count
                 FROM tbl_forecast GROUP BY bln_forecast, thn_forecast, user_created) AS v ");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_forecast) AS full_count
                 FROM tbl_forecast WHERE 1=1 ".$searchQuery." GROUP BY bln_forecast, thn_forecast, user_created) AS v");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT 
    thn_forecast,
    bln_forecast,
    CASE 
        WHEN bln_forecast = 'Januari' THEN 1
        WHEN bln_forecast = 'Februari' THEN 2
        WHEN bln_forecast = 'Maret' THEN 3
        WHEN bln_forecast = 'April' THEN 4
        WHEN bln_forecast = 'Mei' THEN 5
        WHEN bln_forecast = 'Juni' THEN 6
        WHEN bln_forecast = 'Juli' THEN 7
        WHEN bln_forecast = 'Agustus' THEN 8
        WHEN bln_forecast = 'September' THEN 9
        WHEN bln_forecast = 'Oktober' THEN 10
        WHEN bln_forecast = 'November' THEN 11
        WHEN bln_forecast = 'Desember' THEN 12
    END AS bln_forecast_angka,
    user_created,
    MAX(id_forecast) AS id_forecast_terakhir,  -- id terakhir per user/bulan/tahun
    MIN(created_at) AS created_awal,
    MAX(updated_at) AS updated_akhir
FROM tbl_forecast
WHERE 1=1 
    ".$fltr." ".$searchQuery."
GROUP BY thn_forecast, bln_forecast, user_created
ORDER BY thn_forecast DESC, bln_forecast_angka DESC, user_created ASC
LIMIT ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);
$data = array();
$no = 1;
while ($row = mysqli_fetch_array($empRecords)) {
    $data[] = array(
            "no"=>$no++,
            "bln"=>$row['bln_forecast'],
            "bln_angka"=>$row['bln_forecast_angka'],
            "thn"=>$row['thn_forecast'],
            "user"=>$row['user_created'],
            "dibuat"=>$row['created_at'],
            "diubah"=>$row['updated_at'],
            "id_forecast_detail"=>$row['id_forecast_terakhir'],
            "id_forecast_edit"=>$row['id_forecast_terakhir'],
            "id_forecast_hapus"=>$row['id_forecast_terakhir']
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