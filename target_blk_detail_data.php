<?php
require_once "config.php";

$draw = $_POST['draw'];
$row = $_POST['start'];
$rowperpage = $_POST['length'];
$columnIndex = $_POST['order'][0]['column'];
$columnName = $_POST['columns'][$columnIndex]['data'];
$columnSortOrder = $_POST['order'][0]['dir'];
$searchValue = $_POST['search']['value'];

$thn = mysqli_real_escape_string($con, $_GET['thn']);
$bln = mysqli_real_escape_string($con, $_GET['bln']);

$fltr_user = "";
if($_SESSION['role'] == 'SA') {
    $fltr_user .= "";
} else {
    $fltr_user .= " AND a.user_created = '$_SESSION[userapp]'";
}

$searchQuery = " ";
if($searchValue != '') {
    $searchQuery = " AND a.nm_customer LIKE '%".$searchValue."%'";
}

// ========== PERBAIKAN: HITUNG TOTAL RECORDS ==========
// Total records tanpa filter
$countQuery = "SELECT COUNT(DISTINCT a.id_customer) AS total 
               FROM tbl_target_blk a 
               WHERE a.tahun = '$thn' AND a.bulan = '$bln'";
$countResult = mysqli_query($con, $countQuery);
$countRow = mysqli_fetch_assoc($countResult);
$totalRecords = $countRow['total'];

// Total records dengan filter
$countFilterQuery = "SELECT COUNT(DISTINCT a.id_customer) AS total 
                     FROM tbl_target_blk a 
                     WHERE a.tahun = '$thn' AND a.bulan = '$bln' $searchQuery";
$countFilterResult = mysqli_query($con, $countFilterQuery);
$countFilterRow = mysqli_fetch_assoc($countFilterResult);
$totalRecordwithFilter = $countFilterRow['total'];

// ========== QUERY DATA ==========
$empQuery = "SELECT b.nama_customer, b.id_customer, a.`bulan`, a.`tahun`, SUM(a.qty) AS total_target 
             FROM tbl_target_blk a 
             INNER JOIN tbl_customer b ON a.id_customer = b.id_customer 
             WHERE a.tahun = '$thn' AND a.bulan = '$bln' $searchQuery 
             GROUP BY b.id_customer 
             ORDER BY $columnName $columnSortOrder 
             LIMIT $row, $rowperpage";

$empRecords = mysqli_query($con, $empQuery);
$data = array();

$no = $row + 1;
while($rowData = mysqli_fetch_array($empRecords)) {
    $data[] = array(
        "no" => $no++,
        "idCus" => $rowData['id_customer'],
        "nama_customer" => $rowData['nama_customer'],
        "bulan" => date("F", mktime(0, 0, 0, $rowData['bulan'], 10)),
        "tot_target" => $rowData['total_target'],
        "tahun" => $rowData['tahun'],
        "token" => $token
    );
}

$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);
?>