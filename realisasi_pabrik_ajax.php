<?php
include "config.php";

// ========== FUNGSI UTAMA ==========

$user_plant = $_SESSION['role'];
$filterPlant = "";
if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
    $filterPlant .= "AND h.plant = '$user_plant'";
}

// Fungsi untuk mencari data SJ di semua plant
function cariSJ($con, $no_sj) {
    
    session_start();
    $user_plant = $_SESSION['role'];
    $filterPlant = "";
    if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
        $filterPlant .= "AND h.plant = '$user_plant'";
    }

    // ========== UNTUK QUERY KE TABEL PLANT, GUNAKAN NO_SJ DENGAN BJK- ==========
    // Jika user input tanpa BJK-, tambahkan BJK- untuk query ke tabel plant
    $no_sj_for_plant = $no_sj;
    if (!preg_match('/^BJK-/i', $no_sj)) {
        $no_sj_for_plant = 'BJK-' . $no_sj;
    }
    $no_sj_for_plant = strtoupper(trim($no_sj_for_plant));

    $tables = ['tbl_p1', 'tbl_p2', 'tbl_p3', 'tbl_p4', 'tbl_p5'];
    $found_data = null;
    $found_detail = [];
    
    foreach ($tables as $table) {
        $detail_table = $table . '_detail';
        
        $check_query = "SHOW TABLES LIKE '$table'";
        $check_result = mysqli_query($con, $check_query);
        if (mysqli_num_rows($check_result) == 0) continue;
        
        // ========== QUERY MENGGUNAKAN NO_SJ DENGAN BJK- ==========
        $query = "
            SELECT 
                h.plant,
                h.tgl_sj,
                h.no_sj,
                h.nm_customer,
                h.alamat,
                h.ekspedisi,
                h.tujuan,
                h.nama_ekspedisi,
                h.alamat_ekspedisi,
                h.status_customer
            FROM $table h
            WHERE h.no_sj = '$no_sj_for_plant' $filterPlant 
            LIMIT 1
        ";
        
        $result = mysqli_query($con, $query);
        if ($result && mysqli_num_rows($result) > 0) {
            $found_data = mysqli_fetch_assoc($result);
            
            // ========== QUERY DETAIL DENGAN QUALITY ==========
            $detail_query = "
                SELECT 
                    d.kd_barang,
                    d.real_kode,
                    d.real_warna,
                    d.satuan,
                    d.jml,
                    d.quality,
                    d.keterangan,
                    d.itshade,
                    d.itsize,
                    d.sub_plant,
                    d.no_po,
                    CASE 
                        WHEN d.sub_plant REGEXP '^[0-9]+$' THEN '0'
                        WHEN d.sub_plant REGEXP '[A-Za-z]+' THEN UPPER(REGEXP_SUBSTR(d.sub_plant, '[A-Za-z]+'))
                        ELSE ''
                    END as subplant_letter
                FROM $table h
                INNER JOIN $detail_table d ON h.no_sj = d.no_sj
                WHERE h.no_sj = '$no_sj_for_plant'
            ";
            
            $detail_result = mysqli_query($con, $detail_query);
            while ($row = mysqli_fetch_assoc($detail_result)) {
                // ========== PROSES QUALITY UNTUK EXP DAN ECO ==========
                $quality = $row['quality'];
                $jml = floatval($row['jml']);
                
                // ========== KUALITAS EKONOMI -> ECO, SELAINNYA -> EXP ==========
                if ($quality == 'EKONOMI') {
                    $row['exp'] = 0;
                    $row['eco'] = $jml;
                } else {
                    $row['exp'] = $jml;
                    $row['eco'] = 0;
                }
                
                // ========== SIMPAN JUMLAH ASLI UNTUK REFERENSI ==========
                $row['jml_original'] = $jml;
                
                $found_detail[] = $row;
            }
            mysqli_free_result($detail_result);
            break;
        }
        mysqli_free_result($result);
    }
    
    return [
        'header' => $found_data,
        'detail' => $found_detail
    ];
}

// Fungsi untuk mengekstrak huruf dari subplant
function getSubplantLetter($subplant) {
    if (empty($subplant)) return '';
    if (is_numeric($subplant)) return '0';
    preg_match('/[A-Za-z]+/', $subplant, $matches);
    return !empty($matches) ? strtoupper($matches[0]) : '';
}

// Fungsi untuk mendapatkan customer berdasarkan cabang
function getCustomerByCabang($con, $id_cabang) {
    if (empty($id_cabang)) return [];
    
    $query = "SELECT id_customer, nmr_customer, nama_customer, kode_cabang 
              FROM tbl_customer 
              WHERE kode_cabang = (SELECT kode_cabang FROM tbl_cabang WHERE id_cabang = '$id_cabang')
              ORDER BY nama_customer ASC";
    
    $result = mysqli_query($con, $query);
    $customers = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $customers[] = $row;
    }
    return $customers;
}

// Fungsi untuk mendapatkan detail customer
function getCustomerDetail($con, $id_customer) {
    if (empty($id_customer) || $id_customer == 0) return null;
    
    $query = "SELECT id_customer, nmr_customer, nama_customer, kode_cabang 
              FROM tbl_customer 
              WHERE id_customer = '$id_customer'";
    
    $result = mysqli_query($con, $query);
    return mysqli_fetch_assoc($result);
}

// Fungsi untuk cek SJ sudah ada di tb_realisasi (tanpa BJK-)
function cekSJExists($con, $no_sj) {
    // ========== CEK DI TB_REALISASI TANPA BJK- ==========
    $no_sj_clean = preg_replace('/^BJK-/i', '', $no_sj);
    $no_sj_clean = strtoupper(trim($no_sj_clean));
    
    $query = "SELECT COUNT(*) as total FROM tb_realisasi WHERE nmr_sj = '$no_sj_clean'";
    $result = mysqli_query($con, $query);
    $data = mysqli_fetch_assoc($result);
    return $data['total'] > 0;
}

// Fungsi untuk mencari barang di semua plant
function cariBarang($con, $keyword) {
    $tables = ['tbl_p1_detail', 'tbl_p2_detail', 'tbl_p3_detail', 'tbl_p4_detail', 'tbl_p5_detail'];
    $items = array();
    $found_items = array();
    
    foreach ($tables as $table) {
        $check_query = "SHOW TABLES LIKE '$table'";
        $check_result = mysqli_query($con, $check_query);
        if (mysqli_num_rows($check_result) == 0) continue;
        
        $query = "SELECT kd_barang, real_kode, real_warna, satuan 
                  FROM $table 
                  WHERE kd_barang LIKE '%$keyword%' OR real_kode LIKE '%$keyword%'
                  GROUP BY kd_barang
                  LIMIT 20";
        
        $result = mysqli_query($con, $query);
        while ($row = mysqli_fetch_assoc($result)) {
            if (!in_array($row['kd_barang'], $found_items)) {
                $items[] = $row;
                $found_items[] = $row['kd_barang'];
            }
        }
        mysqli_free_result($result);
    }
    
    return $items;
}

// ========== FUNGSI UNTUK SELECT2 AJAX (GET METHOD) ==========
function getBarangList($con) {
    $q = isset($_GET['q']) ? mysqli_real_escape_string($con, $_GET['q']) : '';
    
    // ========== SELECT nmr_seri sebagai id DAN text ==========
    $query = "SELECT nmr_seri as id, nmr_seri as text 
              FROM tbl_barang 
              WHERE nmr_seri LIKE '%$q%' 
              GROUP BY nmr_seri 
              ORDER BY nmr_seri ASC 
              LIMIT 20";
    
    $result = mysqli_query($con, $query);
    $items = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    
    return [
        'items' => $items
    ];
}

function getWarnaList($con) {
    $q = isset($_GET['q']) ? mysqli_real_escape_string($con, $_GET['q']) : '';
    
    $query = "SELECT UPPER(nama_warna) as id, UPPER(nama_warna) as text 
              FROM tbl_warna 
              WHERE UPPER(nama_warna) LIKE '%" . strtoupper($q) . "%' 
              ORDER BY nama_warna ASC 
              LIMIT 20";
    
    $result = mysqli_query($con, $query);
    $items = array();
    while ($row = mysqli_fetch_assoc($result)) {
        $items[] = $row;
    }
    
    return [
        'items' => $items
    ];
}

// ========== HANDLE AJAX REQUEST ==========
$action = isset($_POST['action']) ? $_POST['action'] : (isset($_GET['action']) ? $_GET['action'] : '');

// Cari SJ (POST)
if ($action == 'cari_sj' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_sj = isset($_POST['no_sj']) ? mysqli_real_escape_string($con, $_POST['no_sj']) : '';
    
    if (empty($no_sj)) {
        $response = [
            'success' => false,
            'message' => 'Nomor SJ tidak boleh kosong'
        ];
    } else {
        $result = cariSJ($con, $no_sj);
        if ($result['header']) {
            $response = [
                'success' => true,
                'data' => $result['header'],
                'detail' => $result['detail']
            ];
        } else {
            $response = [
                'success' => false,
                'message' => 'Nomor SJ tidak ditemukan'
            ];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Get customer by cabang (POST)
if ($action == 'get_customer_by_cabang' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_cabang = isset($_POST['id_cabang']) ? mysqli_real_escape_string($con, $_POST['id_cabang']) : '';
    $customers = getCustomerByCabang($con, $id_cabang);
    
    if (count($customers) > 0) {
        $response = ['success' => true, 'data' => $customers];
    } else {
        $response = ['success' => false, 'message' => 'Tidak ada customer untuk cabang ini'];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Get customer detail (POST)
if ($action == 'get_customer_detail' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_customer = isset($_POST['id_customer']) ? mysqli_real_escape_string($con, $_POST['id_customer']) : '';
    $customer = getCustomerDetail($con, $id_customer);
    
    if ($customer) {
        $response = ['success' => true, 'data' => $customer];
    } else {
        $response = ['success' => false, 'message' => 'Customer tidak ditemukan'];
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Cek SJ exists (POST) - CEK DI TB_REALISASI TANPA BJK-
if ($action == 'cek_sj_exists' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $no_sj = isset($_POST['no_sj']) ? mysqli_real_escape_string($con, $_POST['no_sj']) : '';
    $exists = !empty($no_sj) ? cekSJExists($con, $no_sj) : false;
    $response = ['exists' => $exists];
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Cari barang (POST)
if ($action == 'cari_barang' && $_SERVER['REQUEST_METHOD'] == 'POST') {
    $keyword = isset($_POST['keyword']) ? mysqli_real_escape_string($con, $_POST['keyword']) : '';
    
    if (empty($keyword)) {
        $response = ['success' => false, 'message' => 'Kata kunci tidak boleh kosong'];
    } else {
        $items = cariBarang($con, $keyword);
        if (count($items) > 0) {
            $response = ['success' => true, 'data' => $items];
        } else {
            $response = ['success' => false, 'message' => 'Barang tidak ditemukan'];
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// ========== SELECT2 AJAX (GET METHOD) ==========
if ($action == 'get_barang_list' && $_SERVER['REQUEST_METHOD'] == 'GET') {
    $response = getBarangList($con);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

if ($action == 'get_warna_list' && $_SERVER['REQUEST_METHOD'] == 'GET') {
    $response = getWarnaList($con);
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Jika action tidak dikenal
$response = [
    'success' => false,
    'message' => 'Action tidak dikenal'
];

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>