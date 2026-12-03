<?php
require_once "config.php";

## Read value
$draw               = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$row                = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage         = isset($_POST['length']) ? intval($_POST['length']) : 10;
$columnIndex        = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 1;
$columnName         = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'nmr_sj';
$columnSortOrder    = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc';
$searchValue        = isset($_POST['search']['value']) ? $_POST['search']['value'] : '';

## Search - HANYA untuk nmr_sj dan tujuan
$searchQuery = " ";
if($searchValue != ''){
    $searchValue = mysqli_real_escape_string($con, $searchValue);
    $searchQuery = " AND (nmr_sj LIKE '%".$searchValue."%' 
        OR tujuan LIKE '%".$searchValue."%') ";
}

$user_plant = $_SESSION['role'];
$filterPlant = "";
if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
    $filterPlant .= "AND plant = '$user_plant'";
}

## Total number of records without filtering
$sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM tb_realisasi");
if (!$sel) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM tb_realisasi WHERE 1=1 ".$searchQuery." ".$filterPlant);
if (!$sel) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

## Mapping column index ke nama kolom untuk sorting yang aman
$column_map = array(
    'no' => 'id_realisasi',
    'nmr_sj' => 'nmr_sj',
    'tanggal' => 'tanggal',
    'tujuan' => 'tujuan',
    'ekspedisi' => 'ekspedisi',
    'username' => 'username',
    'tipe_kendaraan' => 'tipe_kendaraan',
    'plant' => 'plant',
    'id_realisasi_aksi' => 'id_realisasi'
);

// Pastikan columnName valid
$order_column = isset($column_map[$columnName]) ? $column_map[$columnName] : 'nmr_sj';
$order_direction = strtoupper($columnSortOrder) === 'ASC' ? 'ASC' : 'DESC';

// ========== DEFAULT SORTING: id_realisasi DESC (terbaru di atas) ==========
if (!isset($_POST['order'])) {
    $order_column = 'id_realisasi';
    $order_direction = 'DESC';
}

## Fetch records
// ========== PERUBAHAN: ORDER BY id_realisasi DESC (terbaru di atas) ==========
$empQuery = "SELECT * FROM tb_realisasi WHERE 1=1 ".$searchQuery." ".$filterPlant." ORDER BY tanggal DESC, nmr_sj DESC LIMIT ".intval($rowperpage)." OFFSET ".intval($row)."";
$empRecords = mysqli_query($con, $empQuery);
if (!$empRecords) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}

$data = array();
$no = $row + 1;
while ($row_data = mysqli_fetch_array($empRecords)) {
    // Tipe kendaraan badge
    $tipe_badge = $row_data['tipe_kendaraan'] == 'Loco' 
        ? '<span class="label label-primary">Loco</span>'
        : '<span class="label label-warning">Franco</span>';
    
    // Plant
    $plant_label = $row_data['plant'];
    
    $data[] = array(
        "no" => $no++,
        "nmr_sj" => '<strong>' . htmlspecialchars($row_data['nmr_sj']) . '</strong>',
        "tanggal" => date('d/m/Y', strtotime($row_data['tanggal'])),
        "tujuan" => htmlspecialchars($row_data['tujuan']),
        "ekspedisi" => htmlspecialchars($row_data['ekspedisi']),
        "username" => htmlspecialchars($row_data['username']),
        "tipe_kendaraan" => $tipe_badge,
        "plant" => '<span class="label label-default">' . $plant_label . '</span>',
        "id_realisasi_aksi" => $row_data['id_realisasi']
    );
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => intval($totalRecords),
    "iTotalDisplayRecords" => intval($totalRecordwithFilter),
    "aaData" => $data
);

header('Content-Type: application/json');
echo json_encode($response);
?>