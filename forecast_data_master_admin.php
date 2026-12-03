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

$user_admin = $_GET['user'];

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_forecast) AS full_count
                 FROM tbl_forecast WHERE user_created = '$user_admin' GROUP BY bln_forecast, thn_forecast, user_created) AS v ");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(full_count) AS jmlData FROM(
    SELECT COUNT(bln_forecast) AS full_count
                 FROM tbl_forecast WHERE user_created = '$user_admin' ".$searchQuery." GROUP BY bln_forecast, thn_forecast, user_created) AS v");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Fetch records
$empQuery = "SELECT id_forecast, 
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
           ELSE NULL  -- Handles invalid month values
       END AS bln_forecast_angka,
       bln_forecast,
       thn_forecast, 
       created_at, 
       updated_at, 
       user_created, 
       user_updated, 
       userId 
FROM (
    SELECT id_forecast, 
           bln_forecast, 
           thn_forecast, 
           created_at, 
           updated_at, 
           user_created, 
           user_updated, 
           userId 
    FROM tbl_forecast 
    WHERE user_created = '$user_admin'
    ".$fltr." ".$searchQuery." 
    GROUP BY thn_forecast, bln_forecast, user_created, id_forecast, created_at, updated_at, user_updated, userId
    ORDER BY thn_forecast DESC, bln_forecast DESC, user_created DESC 
    LIMIT ".$rowperpage." OFFSET ".$row."
) AS v
ORDER BY thn_forecast DESC, bln_forecast_angka DESC";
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
            "id_forecast_detail"=>$row['id_forecast'],
            "id_forecast_edit"=>$row['id_forecast'],
            "id_forecast_hapus"=>$row['id_forecast']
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