<?php
include "../config.php";
header('Content-Type: application/json');
$user_plant = $_SESSION['role'];
$filterPlant = "";
if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
    $filterPlant .= "AND a.plant = '$user_plant'";
}
$action = isset($_POST['action']) ? $_POST['action'] : '';
if ($action == 'tarik_data') {
    $tglawal = isset($_POST['tglawal']) ? mysqli_real_escape_string($con, $_POST['tglawal']) : '';
    $tglakhir = isset($_POST['tglakhir']) ? mysqli_real_escape_string($con, $_POST['tglakhir']) : '';
    
    if (empty($tglawal) || empty($tglakhir)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Tanggal tidak boleh kosong'
        ]);
        exit;
    }

    // ========== FILTER PLANT DARI DROPDOWN (MULTIPLE) ==========
    // Hanya dipakai jika user BUKAN role Plant 1-5 (yang sudah dikunci via session di atas).
    // Ini mencegah user dengan role Plant tertentu "membuka" plant lain lewat dropdown.
    if (empty($filterPlant) && isset($_POST['filter_plant']) && is_array($_POST['filter_plant']) && count($_POST['filter_plant']) > 0) {
        $plantValues = array();
        foreach ($_POST['filter_plant'] as $pv) {
            $pv = mysqli_real_escape_string($con, $pv);
            if ($pv !== '') {
                $plantValues[] = "'" . $pv . "'";
            }
        }
        if (count($plantValues) > 0) {
            $filterPlant .= " AND a.plant IN (" . implode(',', $plantValues) . ")";
        }
    }

    // ========== FILTER SUB PLANT DARI DROPDOWN (MULTIPLE) ==========
    // Nilai di dropdown: 0, A, B, C, D, E.
    // "0" berarti subplant berisi angka murni (tanpa huruf).
    // Huruf berarti subplant diawali huruf tersebut.
    $filterSubplant = "";
    if (isset($_POST['filter_subplant']) && is_array($_POST['filter_subplant']) && count($_POST['filter_subplant']) > 0) {
        $subConditions = array();
        foreach ($_POST['filter_subplant'] as $sv) {
            $sv = mysqli_real_escape_string($con, trim($sv));
            if ($sv === '') continue;
            if ($sv === '0') {
                // subplant murni angka (tidak mengandung huruf)
                $subConditions[] = "b.subplant REGEXP '^[0-9]+$'";
            } else {
                // subplant diawali huruf yang dipilih
                $subConditions[] = "b.subplant LIKE '" . $sv . "%'";
            }
        }
        if (count($subConditions) > 0) {
            $filterSubplant = " AND (" . implode(' OR ', $subConditions) . ")";
        }
    }
    
    // Query ambil data realisasi dengan detail sub realisasi
    $query = "
        SELECT 
            a.id_realisasi,
            a.nmr_sj,
            a.tanggal,
            a.tanggal_real,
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
        WHERE a.tanggal BETWEEN '$tglawal' AND '$tglakhir' $filterPlant $filterSubplant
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
            'message' => 'Tidak ada data dalam range tanggal yang dipilih'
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