<?php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Matikan display error agar tidak mengganggu JSON
ini_set('log_errors', 1);

include "../config.php";

header('Content-Type: application/json');

$user_plant = $_SESSION['role'];
$filterPlant = "";
if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
    $filterPlant .= "AND a.plant = '$user_plant'";
}

$action = isset($_POST['action']) ? $_POST['action'] : '';

if ($action == 'tarik_data_filter') {
    $tglawal = isset($_POST['tglawal']) ? mysqli_real_escape_string($con, $_POST['tglawal']) : '';
    $tglakhir = isset($_POST['tglakhir']) ? mysqli_real_escape_string($con, $_POST['tglakhir']) : '';
    $nmr_sj = isset($_POST['nmr_sj']) ? mysqli_real_escape_string($con, $_POST['nmr_sj']) : '';
    $plant = isset($_POST['plant']) ? mysqli_real_escape_string($con, $_POST['plant']) : '';
    $id_cabang = isset($_POST['id_cabang']) ? mysqli_real_escape_string($con, $_POST['id_cabang']) : '';
    $kd_customer = isset($_POST['kd_customer']) ? mysqli_real_escape_string($con, $_POST['kd_customer']) : '';
    
    // Build WHERE clause
    $where = array("1=1");
    
    if (!empty($tglawal) && !empty($tglakhir)) {
        $where[] = "a.tanggal BETWEEN '$tglawal' AND '$tglakhir'";
    }
    
    if (!empty($nmr_sj)) {
        $nmr_sj_clean = preg_replace('/^BJK-/i', '', $nmr_sj);
        $nmr_sj_clean = strtoupper(trim($nmr_sj_clean));
        $where[] = "a.nmr_sj = '$nmr_sj_clean'";
    }
    
    if (!empty($plant)) {
        $where[] = "a.plant = '$plant'";
    }
    
    if (!empty($id_cabang)) {
        $query_cabang = "SELECT UPPER(nama_cabang) as nama_cabang FROM tbl_cabang WHERE id_cabang = '$id_cabang'";
        $result_cabang = mysqli_query($con, $query_cabang);
        if ($result_cabang) {
            $data_cabang = mysqli_fetch_assoc($result_cabang);
            if ($data_cabang) {
                $where[] = "a.tujuan = '" . $data_cabang['nama_cabang'] . "'";
            }
        }
    }
    
    if (!empty($kd_customer)) {
        $where[] = "a.kd_customer = '$kd_customer'";
    }
    
    if (!empty($filterPlant)) {
        $where[] = ltrim($filterPlant, 'AND');
    }
    
    $where_clause = implode(" AND ", $where);
    
    // Query
    $query = "
        SELECT 
            a.id_realisasi,
            a.nmr_sj,
            a.tanggal,
            a.tujuan,
            a.ekspedisi,
            a.plant,
            a.tipe_kendaraan,
            a.username,
            a.kd_customer,
            b.id_subrealisasi,
            b.nmr_seri,
            b.warna,
            b.up,
            b.exp,
            b.eco,
            b.jumlah,
            b.no_do,
            b.no_po,
            b.no_cont,
            b.shading,
            b.subplant,
            b.kondisi,
            b.ket_1,
            b.timbangan,
            c.nama_customer
        FROM tb_realisasi a
        LEFT JOIN tb_subrealisasi b ON a.id_realisasi = b.id_realisasi
        LEFT JOIN tbl_customer c ON a.kd_customer = c.id_customer
        WHERE $where_clause
        ORDER BY a.nmr_sj ASC
    ";
    
    $result = mysqli_query($con, $query);
    
    if (!$result) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database error: ' . mysqli_error($con)
        ]);
        exit;
    }
    
    $data = array();
    $totalRecords = 0;
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
        if ($row['id_subrealisasi'] > 0) {
            $totalRecords++;
        }
    }
    
    if (count($data) > 0) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Data ditemukan',
            'total' => $totalRecords,
            'data' => $data
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Tidak ada data dengan filter yang dipilih'
        ]);
    }
    exit;
}

// Jika action tidak dikenal
echo json_encode([
    'status' => 'error',
    'message' => 'Action tidak dikenal'
]);
exit;
?>