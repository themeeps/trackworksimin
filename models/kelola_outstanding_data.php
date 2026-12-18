<?php
require_once "../config.php";
require_once "../fungsi.php";

error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Ambil parameter
$bulan = isset($_POST['bulan']) ? mysqli_real_escape_string($con, $_POST['bulan']) : '';
$tahun = isset($_POST['tahun']) ? mysqli_real_escape_string($con, $_POST['tahun']) : '';
$tujuan = isset($_POST['tujuan']) ? mysqli_real_escape_string($con, $_POST['tujuan']) : '';
$customer = (isset($_POST['customer']) && is_array($_POST['customer'])) ? $_POST['customer'] : array(); // guard PHP 8: array_filter/in_array butuh array
$user_created = (isset($_POST['user_created']) && is_array($_POST['user_created'])) ? $_POST['user_created'] : array();
$outstanding_less = isset($_POST['outstanding_less']) ? mysqli_real_escape_string($con, $_POST['outstanding_less']) : '';

// DataTables parameters
$draw = isset($_POST['draw']) ? intval($_POST['draw']) : 1;
$start = isset($_POST['start']) ? intval($_POST['start']) : 0;
$length = isset($_POST['length']) ? intval($_POST['length']) : 25;
$searchValue = isset($_POST['search']['value']) ? mysqli_real_escape_string($con, $_POST['search']['value']) : '';

// Validasi
if (empty($bulan) || empty($tahun) || empty($tujuan)) {
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Parameter bulan, tahun, dan tujuan wajib diisi"
    ]);
    exit;
}

// Build WHERE
$where = array();
$where[] = "a.bln_po = '$bulan'";
$where[] = "a.thn_po = '$tahun'";
$where[] = "a.tujuan = '$tujuan'";

// Filter customer
if ($tujuan == 'BLK' && !empty($customer) && !in_array('all', $customer)) {
    $customerClean = array_filter($customer, function($v) {
        return !empty(trim($v)) && $v !== 'all';
    });
    
    if (!empty($customerClean)) {
        $customerList = "'" . implode("','", array_map(function($v) use ($con) {
            return mysqli_real_escape_string($con, $v);
        }, $customerClean)) . "'";
        $where[] = "a.nama_customer IN ($customerList)";
    }
}

// Filter user created
if (!empty($user_created) && !in_array('all', $user_created)) {
    $userClean = array_filter($user_created, function($v) {
        return !empty(trim($v)) && $v !== 'all';
    });
    
    if (!empty($userClean)) {
        $userList = "'" . implode("','", array_map(function($v) use ($con) {
            return mysqli_real_escape_string($con, $v);
        }, $userClean)) . "'";
        $where[] = "c.user_created IN ($userList)";
    }
}

$searchQuery = "";
if ($searchValue != '') {
    $searchQuery = " AND (b.motif LIKE '%$searchValue%' 
                        OR b.warna LIKE '%$searchValue%'
                        OR c.no_po LIKE '%$searchValue%'
                        OR b.plant LIKE '%$searchValue%'
                        OR a.nama_customer LIKE '%$searchValue%'
                        OR d.nama_cabang LIKE '%$searchValue%')";
}

$whereSQL = "WHERE " . implode(" AND ", $where);

// ============================================================
// QUERY UTAMA - GROUP BY id_po_transaksi
// 1 baris = 1 PO (header tbl_po_transaksi)
// ============================================================
$baseQuery = "
    SELECT 
        c.id_po_transaksi,
        b.plant,
        d.nama_cabang AS daerah,
        b.motif,
        b.warna,
        b.ukuran,
        c.kwalitas,
        a.tujuan,
        a.nama_customer AS customer,
        MIN(b.tgl_po) AS tgl_po,
        c.no_po,
        SUM(b.jml_po) AS po_dus,
        IFNULL(SUM(r.total_real), 0) AS realisasi_dus,
        (SUM(b.jml_po) - IFNULL(SUM(r.total_real), 0)) AS outstanding_dus,
        c.user_created
    FROM tbl_po_detail a 
    JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail 
    JOIN tbl_po_transaksi c ON b.id_po_transaksi = c.id_po_transaksi
    LEFT JOIN tbl_cabang d ON a.daerah = d.kode_cabang
    LEFT JOIN (
        SELECT 
            id_po_detail, 
            motif, 
            warna, 
            plant,
            ukuran,
            SUM(total) AS total_real
        FROM tbl_po_realisasi
        GROUP BY id_po_detail, motif, warna, plant, ukuran
    ) r ON a.id_po_detail = r.id_po_detail 
       AND b.motif = r.motif 
       AND b.warna = r.warna 
       AND b.plant = r.plant
       AND b.ukuran = r.ukuran
    $whereSQL $searchQuery
    GROUP BY c.id_po_transaksi
";

// Filter outstanding
$havingConditions = array();
$havingConditions[] = "outstanding_dus > 0";

if ($outstanding_less !== '' && $outstanding_less !== null && is_numeric($outstanding_less)) {
    $havingConditions[] = "outstanding_dus < $outstanding_less";
}

$havingClause = " HAVING " . implode(" AND ", $havingConditions);

// Query data
$dataQuery = "SELECT * FROM ($baseQuery) AS v 
              $havingClause 
              ORDER BY v.daerah, v.plant, v.motif, v.warna 
              LIMIT $start, $length";

$dataResult = mysqli_query($con, $dataQuery);

if (!$dataResult) {
    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => [],
        "error" => "Query Error: " . mysqli_error($con)
    ]);
    exit;
}

$data = array();
$no = $start + 1;

while ($row = mysqli_fetch_assoc($dataResult)) {
    $data[] = array(
        "no" => $no++,
        "id_po_transaksi" => $row['id_po_transaksi'],
        "plant" => $row['plant'],
        "daerah" => $row['daerah'],
        "motif" => $row['motif'],
        "warna" => $row['warna'],
        "ukuran" => $row['ukuran'],
        "kwalitas" => $row['kwalitas'],
        "tujuan" => $row['tujuan'],
        "customer" => $row['customer'],
        "tgl_po" => $row['tgl_po'],
        "no_po" => $row['no_po'],
        "po_dus" => $row['po_dus'],
        "realisasi_dus" => $row['realisasi_dus'],
        "outstanding_dus" => $row['outstanding_dus'],
        "user_created" => $row['user_created']
    );
}

// Hitung total records
$countQuery = "SELECT COUNT(*) as total FROM ($baseQuery) AS v $havingClause";
$countResult = mysqli_query($con, $countQuery);
$totalRecords = 0;
if ($countResult) {
    $countRow = mysqli_fetch_assoc($countResult);
    $totalRecords = intval($countRow['total']);
}

$totalFiltered = $totalRecords;

echo json_encode([
    "draw" => $draw,
    "recordsTotal" => $totalRecords,
    "recordsFiltered" => $totalFiltered,
    "data" => $data
]);
exit;
?>