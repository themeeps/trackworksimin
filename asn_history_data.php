<?php
require_once "config.php";

## Read value
$draw               = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$row                = isset($_POST['start']) ? intval($_POST['start']) : 0;
$rowperpage         = isset($_POST['length']) ? intval($_POST['length']) : 10; // Rows display per page
$columnIndex        = isset($_POST['order'][0]['column']) ? intval($_POST['order'][0]['column']) : 2; // Column index
$columnName         = isset($_POST['columns'][$columnIndex]['data']) ? $_POST['columns'][$columnIndex]['data'] : 'waktu_kirim'; // Column name
$columnSortOrder    = isset($_POST['order'][0]['dir']) ? $_POST['order'][0]['dir'] : 'desc'; // asc or desc
$searchValue        = isset($_POST['search']['value']) ? $_POST['search']['value'] : ''; // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " AND (no_sj LIKE '%".mysqli_real_escape_string($con, $searchValue)."%' 
        OR fullname LIKE '%".mysqli_real_escape_string($con, $searchValue)."%' 
        OR username LIKE '%".mysqli_real_escape_string($con, $searchValue)."%' 
        OR status LIKE '%".mysqli_real_escape_string($con, $searchValue)."%') ";
}

## Total number of records without filtering
$sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM tbl_asn_log");
if (!$sel) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM tbl_asn_log WHERE 1=1 ".$searchQuery);
if (!$sel) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

## Mapping column index ke nama kolom untuk sorting yang aman
$column_map = array(
    'no_sj' => 'no_sj',
    'fullname' => 'fullname',
    'username' => 'username',
    'waktu_kirim' => 'waktu_kirim',
    'tanggal_kirim' => 'tanggal_kirim',
    'status' => 'status',
    'warnings' => 'warnings',
    'id' => 'id'
);

// Pastikan columnName valid
$order_column = isset($column_map[$columnName]) ? $column_map[$columnName] : 'waktu_kirim';
$order_direction = strtoupper($columnSortOrder) === 'ASC' ? 'ASC' : 'DESC';

## Fetch records
$empQuery = "SELECT * FROM tbl_asn_log WHERE 1=1 ".$searchQuery." ORDER BY ".$order_column." ".$order_direction." LIMIT ".intval($rowperpage)." OFFSET ".intval($row)."";
$empRecords = mysqli_query($con, $empQuery);
if (!$empRecords) {
    die(json_encode(array('error' => 'Database error: ' . mysqli_error($con))));
}

$data = array();
$no = $row + 1;
while ($row_data = mysqli_fetch_array($empRecords)) {
    // Format status dengan badge
    $status_html = $row_data['status'] == 'success' 
        ? '<span class="label label-success"><i class="fa fa-check-circle"></i> Berhasil</span>'
        : '<span class="label label-danger"><i class="fa fa-times-circle"></i> Gagal</span>';
    
    // Format warnings
    $warnings_html = '-';
    if (!empty($row_data['warnings'])) {
        $warnings = json_decode($row_data['warnings'], true);
        if (is_array($warnings) && !empty($warnings)) {
            $warnings_html = '<span class="label label-warning">' . htmlspecialchars(implode('; ', $warnings)) . '</span>';
        } else {
            $warnings_html = '<span class="label label-warning">' . htmlspecialchars($row_data['warnings']) . '</span>';
        }
    }
    
    // Format user
    $user_html = '<strong>' . htmlspecialchars($row_data['fullname']) . '</strong><br>
                  <small class="text-muted">' . htmlspecialchars($row_data['username']) . '</small>';
    
    $data[] = array(
        "no" => $no++,
        "no_sj" => '<strong>' . htmlspecialchars($row_data['no_sj']) . '</strong>',
        "user" => $user_html,
        "username" => htmlspecialchars($row_data['username']),
        "fullname" => htmlspecialchars($row_data['fullname']),
        "waktu_kirim" => date('d/m/Y H:i:s', strtotime($row_data['waktu_kirim'])),
        "tanggal_kirim" => date('d/m/Y', strtotime($row_data['tanggal_kirim'])),
        "status" => $status_html,
        "status_text" => $row_data['status'],
        "warnings" => $warnings_html,
        "id" => $row_data['id']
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