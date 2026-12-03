<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

include "../config.php";

// ========== AUTHENTICATION FUNCTION ==========
function authenticate() {
    // Get Authorization header
    $headers = getallheaders();
    $auth_header = $headers['Authorization'] ?? $headers['authorization'] ?? '';
    
    // Check if Bearer token exists
    if (empty($auth_header)) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Authorization header required. Please provide Bearer token.'
        ]);
        exit();
    }
    
    // Extract Bearer token
    if (!preg_match('/Bearer\s(\S+)/', $auth_header, $matches)) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid Authorization format. Use: Bearer your_token_here'
        ]);
        exit();
    }
    
    $token = $matches[1];
    
    // Valid token (sama dengan yang Anda tentukan)
    $valid_token = 'ap1Plant26#!'; // Token yang valid
    
    // Check if token matches
    if ($token !== $valid_token) {
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid token.'
        ]);
        exit();
    }
    
    return true;
}

// ========== FUNGSI GET DATA ==========
function getPlantData($no_sj) {
    global $con;
    
    // Start session to get user role
    session_start();
    $user_plant = $_SESSION['role'] ?? '';
    $filterPlant = "";
    
    // Apply plant filter if user is from specific plant
    if (in_array($user_plant, ['Plant 1', 'Plant 2', 'Plant 3', 'Plant 4', 'Plant 5'])) {
        $filterPlant .= "AND h.plant = '$user_plant'";
    }

    // Format no_sj for plant tables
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
        
        // Check if table exists
        $check_query = "SHOW TABLES LIKE '$table'";
        $check_result = mysqli_query($con, $check_query);
        if (mysqli_num_rows($check_result) == 0) continue;
        
        // Query header data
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
            
            // Query detail data with quality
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
                // Process quality for EXP and ECO
                $quality = $row['quality'];
                $jml = floatval($row['jml']);
                
                // Quality conversion: EKONOMI -> ECO, others -> EXP
                if ($quality == 'EKONOMI') {
                    $row['exp'] = 0;
                    $row['eco'] = $jml;
                } else {
                    $row['exp'] = $jml;
                    $row['eco'] = 0;
                }
                
                // Save original amount for reference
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

// ========== MAIN API HANDLER ==========
try {
    // Only allow GET method
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode([
            'status' => 'error',
            'message' => 'Method not allowed. Only GET method is supported.'
        ]);
        exit();
    }
    
    // ========== AUTHENTICATION ==========
    authenticate();
    
    // Get no_sj parameter
    $no_sj = $_GET['no_sj'] ?? '';
    
    // Validate no_sj parameter
    if (empty($no_sj)) {
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Parameter no_sj is required. Example: ?no_sj=12345'
        ]);
        exit();
    }
    
    // Get plant data
    $data = getPlantData($no_sj);
    
    // Check if data found
    if ($data['header'] === null) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'No data found for no_sj: ' . $no_sj,
            'data' => $data
        ]);
    } else {
        http_response_code(200);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data retrieved successfully.',
            'data' => $data
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}

// Close connection
mysqli_close($con);
?>