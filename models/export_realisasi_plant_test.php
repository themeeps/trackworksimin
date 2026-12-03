<?php
// Aktifkan error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Log error ke file
ini_set('log_errors', 1);
ini_set('error_log', 'error_log.txt');

// Cek apakah ada request POST
file_put_contents('debug_log.txt', date('Y-m-d H:i:s') . " - Request received\n", FILE_APPEND);

require_once "../config.php";
require_once "../Classes/PHPExcel.php";

// Cek koneksi database
if (!$con) {
    file_put_contents('debug_log.txt', "Database connection failed\n", FILE_APPEND);
    die(json_encode(['error' => 'Koneksi database gagal']));
}

/*
|--------------------------------------------------------------------------
| NORMALISASI NAMA WARNA (untuk tampilan, bukan kode)
|--------------------------------------------------------------------------
*/
function normalizeColorName($colorName) {
    $colorMapping = [
        'WHITE' => 'WHITE',
        'WHITE PLAIN' => 'WHITE',
        'SP PLAIN' => 'WHITE',
        'BLACK' => 'BLACK',
        'BLACK PLAIN' => 'BLACK',
        'GREY' => 'GREY',
        'GREY PLAIN' => 'GREY',
        'GREY GOLD' => 'GREY GOLD',
        'BROWN' => 'BROWN',
        'BLUE' => 'BLUE',
        'GREEN' => 'GREEN',
        'BEIGE' => 'BEIGE',
        'CREAM' => 'CREAM',
        'YELLOW' => 'YELLOW',
        'PINK' => 'PINK',
        'PURPLE' => 'PURPLE',
        'ORANGE' => 'ORANGE',
        'SILVER' => 'SILVER',
        'GOLD' => 'GOLD',
        'NAVY' => 'NAVY',
        'NATURAL' => 'NATURAL',
    ];
    
    $upper = strtoupper(trim($colorName));
    if (isset($colorMapping[$upper])) {
        return $colorMapping[$upper];
    }
    return $colorName;
}

/*
|--------------------------------------------------------------------------
| AMBIL DATA KATALOG DARI API
|--------------------------------------------------------------------------
*/
function getKatalogApi()
{
    $url = "https://primagrahakeramindo.com/api_all.php?func=get_katalog";
    
    $cacheFile = 'katalog_cache.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
        $cached = json_decode(file_get_contents($cacheFile), true);
        if ($cached) {
            return $cached;
        }
    }
    
    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_SSL_VERIFYPEER => false
    ));
    
    $response = curl_exec($curl);
    
    if (curl_errno($curl)) {
        curl_close($curl);
        return [];
    }
    
    curl_close($curl);
    
    $result = json_decode($response, true);
    
    if (!isset($result['status']) || $result['status'] != 1) {
        return [];
    }
    
    file_put_contents($cacheFile, json_encode($result['data']));
    
    return $result['data'];
}

/*
|--------------------------------------------------------------------------
| MEMBANGUN MASTER DATA DARI KATALOG
|--------------------------------------------------------------------------
*/
function buildMasterData($katalog)
{
    $masterRealKode = [];
    $masterWarnaKode = []; // kode => nama warna
    $masterWarnaNama = [];  // nama warna => kode
    $masterWarnaByRealKode = []; // real_kode => array of (warna_kode, warna)
    $masterMultiWarnaKode = []; // kombinasi kode warna (misal: "GY GD" => "GREY GOLD")
    
    foreach ($katalog as $item) {
        $realKode = strtoupper(trim($item['real_kode']));
        $warnaKode = strtoupper(trim($item['warna_kode']));
        $warna = strtoupper(trim($item['warna']));
        
        // Simpan real_kode unik
        if (!in_array($realKode, $masterRealKode)) {
            $masterRealKode[] = $realKode;
        }
        
        // Simpan mapping warna (kode -> nama)
        $masterWarnaKode[$warnaKode] = $warna;
        
        // Simpan mapping warna (nama -> kode)
        $masterWarnaNama[$warna] = $warnaKode;
        
        // Simpan mapping multi kode warna (jika ada spasi)
        if (strpos($warnaKode, ' ') !== false) {
            $masterMultiWarnaKode[$warnaKode] = $warna;
        }
        
        // Simpan mapping warna berdasarkan real_kode
        if (!isset($masterWarnaByRealKode[$realKode])) {
            $masterWarnaByRealKode[$realKode] = [];
        }
        $masterWarnaByRealKode[$realKode][] = [
            'warna_kode' => $warnaKode,
            'warna' => $warna
        ];
    }
    
    // Urutkan berdasarkan jumlah kata terbanyak
    usort($masterRealKode, function($a, $b) {
        $kataA = explode(' ', $a);
        $kataB = explode(' ', $b);
        if (count($kataA) != count($kataB)) {
            return count($kataB) - count($kataA);
        }
        return strlen($b) - strlen($a);
    });
    
    return [
        'real_kode_list' => $masterRealKode,
        'warna_kode_map' => $masterWarnaKode,
        'warna_nama_map' => $masterWarnaNama,
        'warna_by_real_kode' => $masterWarnaByRealKode,
        'multi_warna_kode' => $masterMultiWarnaKode
    ];
}

/*
|--------------------------------------------------------------------------
| EKSTRAK ANGKA DARI STRING
|--------------------------------------------------------------------------
*/
function extractNumbers($str) {
    preg_match_all('/\d+/', $str, $matches);
    if (!empty($matches[0])) {
        return $matches[0][0];
    }
    return '';
}

/*
|--------------------------------------------------------------------------
| CEK APAKAH STRING ADALAH PREFIX YANG DIABAIKAN
|--------------------------------------------------------------------------
*/
function isIgnoredPrefix($word) {
    $ignoredPrefixes = ['AR', 'UN', 'BK', 'WH', 'RD'];
    return in_array($word, $ignoredPrefixes);
}

/*
|--------------------------------------------------------------------------
| PARSING NAMA BARANG - PRIORITAS WARNA DARI API BERDASARKAN REAL KODE
|--------------------------------------------------------------------------
*/
function parsingBarang($nm_barang, $masterData)
{
    $hasil = [
        'nama_barang_pisah' => '',
        'warna_pisah' => '',
        'warna_kode' => '',
        'real_kode' => ''
    ];
    
    if (empty($nm_barang)) {
        $hasil['nama_barang_pisah'] = $nm_barang;
        return $hasil;
    }
    
    $nm_barang_upper = strtoupper(trim($nm_barang));
    $kataKata = explode(' ', $nm_barang_upper);
    
    if (empty($kataKata)) {
        $hasil['nama_barang_pisah'] = $nm_barang;
        return $hasil;
    }
    
    // STEP 1: Cari real_kode yang dikenal dari API
    $foundRealKode = '';
    $sisaKata = [];
    $sudahKetemuReal = false;
    
    $maxWords = min(4, count($kataKata));
    for ($i = $maxWords; $i >= 1; $i--) {
        $candidate = implode(' ', array_slice($kataKata, 0, $i));
        
        if (in_array($candidate, $masterData['real_kode_list'])) {
            $foundRealKode = $candidate;
            $sisaKata = array_slice($kataKata, $i);
            $sudahKetemuReal = true;
            break;
        }
    }
    
    // STEP 2: Jika tidak ketemu real_kode, coba ekstrak angka
    if (!$sudahKetemuReal) {
        $angka = extractNumbers($nm_barang_upper);
        if (!empty($angka)) {
            foreach ($kataKata as $index => $kata) {
                if (strpos($kata, $angka) !== false) {
                    $foundRealKode = $angka;
                    $sisaKata = array_slice($kataKata, $index + 1);
                    $sudahKetemuReal = true;
                    break;
                }
            }
        }
    }
    
    // STEP 3: Lewati prefix jika masih belum ketemu
    if (!$sudahKetemuReal && count($kataKata) >= 2) {
        $kataPertama = $kataKata[0];
        if (isIgnoredPrefix($kataPertama)) {
            $angka = extractNumbers($kataKata[1]);
            if (!empty($angka)) {
                $foundRealKode = $angka;
                $sisaKata = array_slice($kataKata, 2);
                $sudahKetemuReal = true;
            } elseif (in_array($kataKata[1], $masterData['real_kode_list'])) {
                $foundRealKode = $kataKata[1];
                $sisaKata = array_slice($kataKata, 2);
                $sudahKetemuReal = true;
            }
        }
    }
    
    // STEP 4: Jika masih belum ketemu, gunakan kata pertama sebagai real_kode
    if (!$sudahKetemuReal && !empty($kataKata)) {
        $foundRealKode = $kataKata[0];
        $sisaKata = array_slice($kataKata, 1);
        $sudahKetemuReal = true;
    }
    
    // STEP 5: PRIORITAS UTAMA - Cari warna dari API berdasarkan real_kode yang ditemukan
    $foundWarnaKode = '';
    $foundWarnaNama = '';
    $filteredSisa = [];
    $warnaDitemukan = false;
    
    // Jika real_kode ditemukan, cari warna yang sesuai di API
    if (!empty($foundRealKode) && isset($masterData['warna_by_real_kode'][$foundRealKode])) {
        $warnaOptions = $masterData['warna_by_real_kode'][$foundRealKode];
        
        // Coba cocokkan dengan sisa kata yang ada
        if (!empty($sisaKata)) {
            foreach ($warnaOptions as $warnaData) {
                $warnaKodeFromApi = $warnaData['warna_kode'];
                $warnaNamaFromApi = $warnaData['warna'];
                
                // Cek apakah warna_kode dari API ada di sisa kata
                if (strpos(implode(' ', $sisaKata), $warnaKodeFromApi) !== false) {
                    $foundWarnaKode = $warnaKodeFromApi;
                    $foundWarnaNama = normalizeColorName($warnaNamaFromApi);
                    $warnaDitemukan = true;
                    
                    // Hapus warna_kode dari sisa kata
                    $sisaKataTemp = [];
                    foreach ($sisaKata as $kata) {
                        if (strpos($kata, $warnaKodeFromApi) === false) {
                            $sisaKataTemp[] = $kata;
                        }
                    }
                    $sisaKata = $sisaKataTemp;
                    break;
                }
            }
        }
        
        // Jika masih belum ditemukan, ambil warna pertama dari API
        if (!$warnaDitemukan && !empty($warnaOptions)) {
            $warnaData = $warnaOptions[0];
            $foundWarnaKode = $warnaData['warna_kode'];
            $foundWarnaNama = normalizeColorName($warnaData['warna']);
            $warnaDitemukan = true;
        }
    }
    
    // STEP 6: Jika warna belum ditemukan, coba cari di sisa kata (fallback)
    if (!$warnaDitemukan && !empty($sisaKata)) {
        $sisaKataCount = count($sisaKata);
        
        // Coba cari multi-word color code (2 kata)
        for ($i = min(2, $sisaKataCount); $i >= 1; $i--) {
            if ($i <= $sisaKataCount) {
                $candidateKode = implode(' ', array_slice($sisaKata, 0, $i));
                
                if (isset($masterData['multi_warna_kode'][$candidateKode])) {
                    $foundWarnaKode = $candidateKode;
                    $foundWarnaNama = normalizeColorName($masterData['multi_warna_kode'][$candidateKode]);
                    $warnaDitemukan = true;
                    $sisaKata = array_slice($sisaKata, $i);
                    break;
                }
                
                if (isset($masterData['warna_kode_map'][$candidateKode])) {
                    $foundWarnaKode = $candidateKode;
                    $foundWarnaNama = normalizeColorName($masterData['warna_kode_map'][$candidateKode]);
                    $warnaDitemukan = true;
                    $sisaKata = array_slice($sisaKata, $i);
                    break;
                }
            }
        }
        
        // Coba cari multi-word color name
        if (!$warnaDitemukan) {
            for ($i = min(2, $sisaKataCount); $i >= 1; $i--) {
                if ($i <= $sisaKataCount) {
                    $candidateNama = implode(' ', array_slice($sisaKata, 0, $i));
                    
                    if (isset($masterData['warna_nama_map'][$candidateNama])) {
                        $foundWarnaKode = $masterData['warna_nama_map'][$candidateNama];
                        $foundWarnaNama = normalizeColorName($candidateNama);
                        $warnaDitemukan = true;
                        $sisaKata = array_slice($sisaKata, $i);
                        break;
                    }
                }
            }
        }
        
        $filteredSisa = $sisaKata;
    } else {
        $filteredSisa = $sisaKata;
    }
    
    // STEP 7: Susun nama barang pisah
    $namaBarangPisah = $foundRealKode;
    if (!empty($filteredSisa)) {
        $namaBarangPisah .= ' ' . implode(' ', $filteredSisa);
    }
    
    $namaBarangPisah = trim($namaBarangPisah);
    
    $hasil['nama_barang_pisah'] = $namaBarangPisah;
    $hasil['warna_pisah'] = $foundWarnaNama;
    $hasil['warna_kode'] = $foundWarnaKode;
    $hasil['real_kode'] = $foundRealKode;
    
    return $hasil;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    file_put_contents('debug_log.txt', "POST request processed\n", FILE_APPEND);
    
    try {
        
        $katalog = getKatalogApi();
        $masterData = buildMasterData($katalog);
        
        file_put_contents('debug_log.txt', "Master data loaded - Real Kode: " . count($masterData['real_kode_list']) . "\n", FILE_APPEND);
        
        $objPHPExcel = new PHPExcel();
        $sheet = $objPHPExcel->getActiveSheet();
        
        $plant = isset($_POST['plant']) ? mysqli_real_escape_string($con, $_POST['plant']) : 'all';
        $tglawal = isset($_POST['tglawal']) ? $_POST['tglawal'] : '';
        $tglakhir = isset($_POST['tglakhir']) ? $_POST['tglakhir'] : '';
        
        file_put_contents(
            'debug_log.txt',
            "Plant: $plant, Tgl Awal: $tglawal, Tgl Akhir: $tglakhir\n",
            FILE_APPEND
        );
        
        $tglawal_db = '';
        $tglakhir_db = '';
        
        if (!empty($tglawal)) {
            $tglawal_arr = explode('/', $tglawal);
            if (count($tglawal_arr) == 3) {
                $tglawal_db = $tglawal_arr[2] . '-' . $tglawal_arr[1] . '-' . $tglawal_arr[0];
            }
        }
        
        if (!empty($tglakhir)) {
            $tglakhir_arr = explode('/', $tglakhir);
            if (count($tglakhir_arr) == 3) {
                $tglakhir_db = $tglakhir_arr[2] . '-' . $tglakhir_arr[1] . '-' . $tglakhir_arr[0];
            }
        }
        
        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A1', 'NO')
            ->setCellValue('B1', 'PLANT')
            ->setCellValue('C1', 'TANGGAL SJ')
            ->setCellValue('D1', 'NO SJ')
            ->setCellValue('E1', 'NAMA CUSTOMER')
            ->setCellValue('F1', 'STATUS CUSTOMER')
            ->setCellValue('G1', 'ALAMAT')
            ->setCellValue('H1', 'EKSPEDISI')
            ->setCellValue('I1', 'STATUS')
            ->setCellValue('J1', 'KODE BARANG')
            ->setCellValue('K1', 'NAMA BARANG ASLI')
            ->setCellValue('L1', 'NAMA BARANG PISAH')
            ->setCellValue('M1', 'WARNA PISAH')
            ->setCellValue('N1', 'SATUAN')
            ->setCellValue('O1', 'JUMLAH')
            ->setCellValue('P1', 'QUALITY')
            ->setCellValue('Q1', 'KETERANGAN')
            ->setCellValue('R1', 'SHADING')
            ->setCellValue('S1', 'TANGGAL KIRIM ASN');
        
        $data = [];
        
        if ($plant == 'all') {
            $plants = ['Plant 1', 'Plant 2', 'Plant 3', 'Plant 4', 'Plant 5'];
            foreach ($plants as $p) {
                $plantData = getDataRealisasi($con, $p, $tglawal_db, $tglakhir_db);
                $data = array_merge($data, $plantData);
            }
        } else {
            $data = getDataRealisasi($con, $plant, $tglawal_db, $tglakhir_db);
        }
        
        file_put_contents(
            'debug_log.txt',
            "Total data: " . count($data) . "\n",
            FILE_APPEND
        );
        
        $baris = 2;
        $no = 1;
        
        foreach ($data as $row) {
            
            $parsing = parsingBarang($row['nm_barang'], $masterData);
            
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A' . $baris, $no++)
                ->setCellValue('B' . $baris, $row['plant'])
                ->setCellValue('C' . $baris, $row['tgl_sj'])
                ->setCellValue('D' . $baris, $row['no_sj'])
                ->setCellValue('E' . $baris, $row['nm_customer'])
                ->setCellValue('F' . $baris, $row['status_customer'])
                ->setCellValue('G' . $baris, $row['alamat'])
                ->setCellValue('H' . $baris, $row['ekspedisi'])
                ->setCellValue('I' . $baris, $row['status'])
                ->setCellValue('J' . $baris, $row['kd_barang'])
                ->setCellValue('K' . $baris, $row['nm_barang'])
                ->setCellValue('L' . $baris, $parsing['real_kode'])
                ->setCellValue('M' . $baris, $parsing['warna_pisah'])
                ->setCellValue('N' . $baris, $row['satuan'])
                ->setCellValue('O' . $baris, $row['jml'])
                ->setCellValue('P' . $baris, $row['quality'])
                ->setCellValue('Q' . $baris, $row['keterangan'])
                ->setCellValue('R' . $baris, $row['itshade'])
                ->setCellValue('S' . $baris, $row['tgl_input']);
            
            $baris++;
        }
        
        foreach (range('A', 'S') as $columnID) {
            $objPHPExcel->getActiveSheet()
                ->getColumnDimension($columnID)
                ->setAutoSize(true);
        }
        
        $filename = "Realisasi_Plant_" . date('Ymd_His') . ".xlsx";
        
        while (ob_get_level()) {
            ob_end_clean();
        }
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
        
        exit();
        
    } catch (Exception $e) {
        
        file_put_contents(
            'debug_log.txt',
            "Error: " . $e->getMessage() . "\n",
            FILE_APPEND
        );
        
        echo "Error: " . $e->getMessage();
    }
}

function getDataRealisasi($con, $plant, $tglawal_db, $tglakhir_db)
{
    $data = [];
    
    switch($plant) {
        case 'Plant 1':
            $tbl_header = 'tbl_p1';
            $tbl_detail = 'tbl_p1_detail';
            break;
        case 'Plant 2':
            $tbl_header = 'tbl_p2';
            $tbl_detail = 'tbl_p2_detail';
            break;
        case 'Plant 3':
            $tbl_header = 'tbl_p3';
            $tbl_detail = 'tbl_p3_detail';
            break;
        case 'Plant 4':
            $tbl_header = 'tbl_p4';
            $tbl_detail = 'tbl_p4_detail';
            break;
        case 'Plant 5':
            $tbl_header = 'tbl_p5';
            $tbl_detail = 'tbl_p5_detail';
            break;
        default:
            return [];
    }
    
    $where = "";
    if (!empty($tglawal_db) && !empty($tglakhir_db)) {
        $where = "AND h.tgl_sj BETWEEN '$tglawal_db' AND '$tglakhir_db'";
    }
    
    $query = "
        SELECT DISTINCT
            h.plant,
            DATE_FORMAT(h.tgl_sj, '%d/%m/%Y') as tgl_sj,
            h.no_sj,
            h.nm_customer,
            h.status_customer,
            h.alamat,
            h.ekspedisi,
            h.status,
            d.kd_barang,
            d.nm_barang,
            d.satuan,
            SUM(d.jml) as jml,
            d.quality,
            d.keterangan,
            d.itshade,
            DATE_FORMAT(MAX(h.created), '%d/%m/%Y') as tgl_input
        FROM $tbl_header h
        INNER JOIN $tbl_detail d ON h.no_sj = d.no_sj
        WHERE h.plant = '$plant' $where
        GROUP BY 
            h.plant, 
            h.tgl_sj,
            h.no_sj,
            h.nm_customer,
            h.status_customer,
            h.alamat,
            h.status,
            d.kd_barang,
            d.nm_barang,
            d.satuan,
            d.quality
        ORDER BY h.tgl_sj DESC, d.kd_barang ASC
    ";
    
    $result = mysqli_query($con, $query);
    
    if (!$result) {
        file_put_contents('debug_log.txt', "Query Error: " . mysqli_error($con) . "\n", FILE_APPEND);
        return [];
    }
    
    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }
    mysqli_free_result($result);
    
    return $data;
}
?>