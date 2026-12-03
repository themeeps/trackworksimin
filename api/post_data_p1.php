<?php
require_once '../config.php';

header('Content-Type: application/json');

// ========== FUNGSI PEMBERSIH TEKS ==========
function cleanText($text) {
    if (is_null($text)) return '';
    $text = strip_tags($text);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $text);
    $text = preg_replace('/\s+/', ' ', $text);
    return trim($text);
}

// ========== FUNGSI PARSING WARNA DLL ==========
function normalizeColorName($colorName) {
    $colorMapping = [
        'WHITE' => 'WHITE', 'WHITE PLAIN' => 'WHITE', 'SP PLAIN' => 'WHITE',
        'BLACK' => 'BLACK', 'BLACK PLAIN' => 'BLACK', 'BLACK WHITE' => 'BLACK WHITE', 'GREY' => 'GREY',
        'GREY PLAIN' => 'GREY', 'GREY GOLD' => 'GREY GOLD', 'BROWN' => 'BROWN',
        'BLUE' => 'BLUE', 'GREEN' => 'GREEN', 'BEIGE' => 'BEIGE', 'CREAM' => 'CREAM',
        'YELLOW' => 'YELLOW', 'PINK' => 'PINK', 'PURPLE' => 'PURPLE', 'ORANGE' => 'ORANGE',
        'SILVER' => 'SILVER', 'GOLD' => 'GOLD', 'NAVY' => 'NAVY', 'NATURAL' => 'NATURAL',
        'DARK GREY' => 'DARK GREY', 'DGY' => 'DARK GREY',
        'LIGHT GREY' => 'LIGHT GREY', 'LGY' => 'LIGHT GREY', 'BGL' => 'BLACK GOLD', 'BSL' => 'BLACK SILVER'
    ];
    $upper = strtoupper(trim($colorName));
    return isset($colorMapping[$upper]) ? $colorMapping[$upper] : $colorName;
}

function getKatalogApi() {
    $url = "https://primagrahakeramindo.com/api_all.php?func=get_katalog";
    $cacheFile = 'katalog_cache.json';
    if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < 3600) {
        $cached = json_decode(file_get_contents($cacheFile), true);
        if ($cached) return $cached;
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
    if (!isset($result['status']) || $result['status'] != 1) return [];
    file_put_contents($cacheFile, json_encode($result['data']));
    return $result['data'];
}

function buildMasterData($katalog) {
    $masterRealKode = [];
    $masterWarnaKode = [];
    $masterWarnaNama = [];
    $masterWarnaByRealKode = [];
    $masterMultiWarnaKode = [];
    foreach ($katalog as $item) {
        $realKode = strtoupper(trim($item['real_kode']));
        $warnaKode = strtoupper(trim($item['warna_kode']));
        $warna = strtoupper(trim($item['warna']));
        if (!in_array($realKode, $masterRealKode)) $masterRealKode[] = $realKode;
        $masterWarnaKode[$warnaKode] = $warna;
        $masterWarnaNama[$warna] = $warnaKode;
        if (strpos($warnaKode, ' ') !== false) $masterMultiWarnaKode[$warnaKode] = $warna;
        if (!isset($masterWarnaByRealKode[$realKode])) $masterWarnaByRealKode[$realKode] = [];
        $masterWarnaByRealKode[$realKode][] = ['warna_kode' => $warnaKode, 'warna' => $warna];
    }
    usort($masterRealKode, function($a, $b) {
        $kataA = explode(' ', $a);
        $kataB = explode(' ', $b);
        if (count($kataA) != count($kataB)) return count($kataB) - count($kataA);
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

function extractNumbers($str) {
    preg_match_all('/\d+/', $str, $matches);
    return !empty($matches[0][0]) ? $matches[0][0] : '';
}

function isIgnoredPrefix($word) {
    $ignoredPrefixes = ['AR', 'UN', 'BK', 'WH', 'RD'];
    return in_array($word, $ignoredPrefixes);
}

function parsingBarang($nm_barang, $masterData) {
    // ===== OVERRIDE MAP: kode warna -> nama warna =====
    $overrideKodeWarna = [
        'DGY' => 'DARK GREY',
        'LGY' => 'LIGHT GREY',
        'BGL' => 'BLACK GOLD',
        'BSL' => 'BLACK SILVER',
        'GY'  => 'GREY',
        'BG'  => 'BEIGE',
        'WH'  => 'WHITE',
        'BK'  => 'BLACK',
        'BR'  => 'BROWN',
        'BL'  => 'BLUE',
        'GN'  => 'GREEN',
        'RD'  => 'RED',
        'NV'  => 'NAVY',
        'CR'  => 'CREAM',
        'SL'  => 'SILVER',
        'GD'  => 'GOLD',
    ];
    // ==================================================

    $hasil = ['nama_barang_pisah' => '', 'warna_pisah' => '', 'warna_kode' => '', 'real_kode' => ''];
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
    if (!$sudahKetemuReal && !empty($kataKata)) {
        $foundRealKode = $kataKata[0];
        $sisaKata = array_slice($kataKata, 1);
    }
    $foundWarnaKode = '';
    $foundWarnaNama = '';
    $warnaDitemukan = false;
    $commonColors = ['WHITE','BLACK','GREY','BROWN','BLUE','GREEN','BEIGE','CREAM','YELLOW','PINK','PURPLE','ORANGE','SILVER','GOLD','NAVY','NATURAL','BLACK GOLD','GREY GOLD','DARK GREY','LIGHT GREY'];
    if (!empty($sisaKata)) {
        $bestMatch = null; $bestIndex = -1; $bestLength = 0; $bestKode = ''; $bestNama = '';
        $total = count($sisaKata);
        for ($i = 0; $i < $total; $i++) {
            for ($len = min(3, $total - $i); $len >= 1; $len--) {
                $candidate = implode(' ', array_slice($sisaKata, $i, $len));
                $matched = false; $warnaKode = ''; $warnaNama = '';

                if (isset($overrideKodeWarna[$candidate])) {
                    $matched = true;
                    $warnaKode = $candidate;
                    $warnaNama = $overrideKodeWarna[$candidate];
                } elseif (isset($masterData['multi_warna_kode'][$candidate])) {
                    $matched = true;
                    $warnaKode = $candidate;
                    $warnaNama = normalizeColorName($masterData['multi_warna_kode'][$candidate]);
                } elseif (isset($masterData['warna_kode_map'][$candidate])) {
                    $matched = true;
                    $warnaKode = $candidate;
                    $warnaNama = normalizeColorName($masterData['warna_kode_map'][$candidate]);
                } elseif (isset($masterData['warna_nama_map'][$candidate])) {
                    $matched = true;
                    $warnaKode = $masterData['warna_nama_map'][$candidate];
                    $warnaNama = normalizeColorName($candidate);
                } elseif (in_array($candidate, $commonColors)) {
                    $matched = true;
                    $warnaNama = normalizeColorName($candidate);
                    $warnaKode = $candidate;
                    if (isset($masterData['warna_nama_map'][$candidate])) $warnaKode = $masterData['warna_nama_map'][$candidate];
                }
                if ($matched && $len > $bestLength) {
                    $bestMatch = $candidate; $bestIndex = $i; $bestLength = $len;
                    $bestKode = $warnaKode; $bestNama = $warnaNama;
                    break;
                }
            }
        }
        if ($bestMatch !== null) {
            $foundWarnaKode = $bestKode;
            $foundWarnaNama = $bestNama;
            $warnaDitemukan = true;
            array_splice($sisaKata, $bestIndex, $bestLength);
        }
    }
    if (!$warnaDitemukan && !empty($foundRealKode) && isset($masterData['warna_by_real_kode'][$foundRealKode])) {
        $warnaOptions = $masterData['warna_by_real_kode'][$foundRealKode];
        if (!empty($warnaOptions)) {
            $foundWarnaKode = $warnaOptions[0]['warna_kode'];
            $foundWarnaNama = normalizeColorName($warnaOptions[0]['warna']);
        }
    }
    $namaBarangPisah = $foundRealKode;
    if (!empty($sisaKata)) $namaBarangPisah .= ' ' . implode(' ', $sisaKata);
    $hasil['nama_barang_pisah'] = trim($namaBarangPisah);
    $hasil['warna_pisah'] = $foundWarnaNama;
    $hasil['warna_kode'] = $foundWarnaKode;
    $hasil['real_kode'] = $foundRealKode;
    return $hasil;
}

function sendResponse($status, $message, $data = null, $httpCode = 200) {
    http_response_code($httpCode);
    $response = ['status' => $status, 'message' => $message];
    if ($data !== null) $response['data'] = $data;
    echo json_encode($response);
    exit;
}

function sendFonnte($message) {
    $apiKey = 'NknFcVud2cfmHa3FqN2J';
    $groupId = '120363428052765110@g.us';
    $data = [
        'target' => $groupId,
        'message' => $message,
        'countryCode' => '62',
    ];
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.fonnte.com/send',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => http_build_query($data),
        CURLOPT_HTTPHEADER => ['Authorization: ' . $apiKey],
    ]);
    $response = curl_exec($curl);
    $error = curl_error($curl);
    curl_close($curl);
    if ($error) {
        error_log("Fonnte error: " . $error);
        return false;
    }
    return true;
}

// ========== AMBIL MASTER DATA ==========
$katalog = getKatalogApi();
$masterData = buildMasterData($katalog);

// ========== VALIDASI REQUEST ==========
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(false, 'Method tidak diperbolehkan. Gunakan POST', null, 405);
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data) sendResponse(false, 'Data tidak valid atau kosong', null, 400);
if (empty($data['no_surat_jalan'])) sendResponse(false, 'no_surat_jalan wajib diisi', null, 400);
if (empty($data['detil_barang']) || !is_array($data['detil_barang'])) sendResponse(false, 'detil_barang wajib diisi dan berupa array', null, 400);

$no_sj = mysqli_real_escape_string($con, $data['no_surat_jalan']);

// Cek apakah sudah ada
$check_query = "SELECT id_p1 FROM tbl_p1 WHERE no_sj = ?";
$check_stmt = mysqli_prepare($con, $check_query);
mysqli_stmt_bind_param($check_stmt, 's', $no_sj);
mysqli_stmt_execute($check_stmt);
mysqli_stmt_store_result($check_stmt);
$existing_id_p1 = null;
$is_existing = false;
if (mysqli_stmt_num_rows($check_stmt) > 0) {
    mysqli_stmt_bind_result($check_stmt, $existing_id_p1);
    mysqli_stmt_fetch($check_stmt);
    $is_existing = true;
}
mysqli_stmt_close($check_stmt);

// ========== PROSES UPDATE (jika sudah ada) ==========
if ($is_existing) {
    mysqli_begin_transaction($con);
    try {
        $id_p1 = $existing_id_p1;
        
        $query_old = "SELECT plant, tgl_sj, nm_customer, status_customer, alamat, ttl_berat, tujuan, tgl_input FROM tbl_p1 WHERE id_p1 = ?";
        $stmt_old = mysqli_prepare($con, $query_old);
        mysqli_stmt_bind_param($stmt_old, 'i', $id_p1);
        mysqli_stmt_execute($stmt_old);
        $result_old = mysqli_stmt_get_result($stmt_old);
        $old_header = mysqli_fetch_assoc($result_old);
        mysqli_stmt_close($stmt_old);
        
        $tgl_pesan = !empty($data['tgl_pesan']) ? date('Y-m-d', strtotime($data['tgl_pesan'])) : date('Y-m-d');
        $tujuan_raw = isset($data['tujuan']) ? $data['tujuan'] : 'G';
        $tujuan = ($tujuan_raw == 'G') ? 'GUDANG' : 'BLK';
        $plant = isset($data['plant']) ? cleanText($data['plant']) : 'PGK';
        $nm_customer = isset($data['nm_customer']) ? cleanText($data['nm_customer']) : '';
        $status_customer = isset($data['status_customer']) ? cleanText($data['status_customer']) : 'Aktif';
        $alamat = isset($data['alamat_kirim']) ? cleanText($data['alamat_kirim']) : '';
        $ekspedisi = isset($data['no_kendaraan']) ? cleanText($data['no_kendaraan']) : '';
        $nama_ekspedisi = isset($data['nama_ekspedisi']) ? cleanText($data['nama_ekspedisi']) : '';
        $alamat_ekspedisi = isset($data['alamat_ekspedisi']) ? cleanText($data['alamat_ekspedisi']) : '';
        $ttl_berat = isset($data['ttl_berat']) ? cleanText($data['ttl_berat']) : '';
        $status = isset($data['status']) ? cleanText($data['status']) : 'Terkirim';
        $tgl_input = isset($data['tgl_input']) ? $data['tgl_input'] : date('Y-m-d H:i:s');
        
        $update_header = "UPDATE tbl_p1 SET 
            plant = ?, tgl_sj = ?, nm_customer = ?, status_customer = ?, alamat = ?, 
            ekspedisi = ?, nama_ekspedisi = ?, alamat_ekspedisi = ?, ttl_berat = ?, status = ?, 
            tujuan = ?, tgl_input = ?, updated = NOW() 
            WHERE id_p1 = ?";
        $stmt_upd_header = mysqli_prepare($con, $update_header);
        mysqli_stmt_bind_param($stmt_upd_header, 'ssssssssssssi', 
            $plant, $tgl_pesan, $nm_customer, $status_customer, $alamat,
            $ekspedisi, $nama_ekspedisi, $alamat_ekspedisi, $ttl_berat, $status, $tujuan, $tgl_input, $id_p1);
        if (!mysqli_stmt_execute($stmt_upd_header)) {
            throw new Exception('Gagal update header: ' . mysqli_error($con));
        }
        mysqli_stmt_close($stmt_upd_header);
        
        $existing_details_map = [];
        $query_exist = "SELECT detail_id, kd_barang, nm_barang, quality, jml, no_po, real_kode, real_warna FROM tbl_p1_detail WHERE no_sj = ?";
        $stmt_exist = mysqli_prepare($con, $query_exist);
        mysqli_stmt_bind_param($stmt_exist, 's', $no_sj);
        mysqli_stmt_execute($stmt_exist);
        $res_exist = mysqli_stmt_get_result($stmt_exist);
        while ($row = mysqli_fetch_assoc($res_exist)) {
            $key = $row['kd_barang'] . '|' . $row['quality'] . '|' . $row['no_po'];
            $existing_details_map[$key] = $row;
        }
        mysqli_stmt_close($stmt_exist);
        
        $new_details_map = [];
        $detail_list_notif = [];
        foreach ($data['detil_barang'] as $item) {
            $kd = isset($item['kode_barang']) ? cleanText($item['kode_barang']) : '';
            $ql = isset($item['quality']) ? cleanText($item['quality']) : '';
            $po = isset($item['no_po']) ? cleanText($item['no_po']) : '-';
            $key = $kd . '|' . $ql . '|' . $po;
            $new_details_map[$key] = $item;
        }
        
        $deleted = [];
        foreach ($existing_details_map as $key => $old) {
            if (!isset($new_details_map[$key])) {
                $del = mysqli_prepare($con, "DELETE FROM tbl_p1_detail WHERE detail_id = ?");
                mysqli_stmt_bind_param($del, 's', $old['detail_id']);
                if (!mysqli_stmt_execute($del)) throw new Exception('Gagal hapus detail');
                $deleted[] = $old['detail_id'];
                mysqli_stmt_close($del);
            }
        }
        
        $inserted = [];
        $updated = [];
        $total_jumlah = 0;
        $detail_id_base = uniqid() . '_' . time();
        $idx = 0;
        
        $stmt_ins = mysqli_prepare($con, "INSERT INTO tbl_p1_detail (detail_id, no_po, kd_barang, nm_barang, quality, satuan, jml, tgl, no_sj, keterangan, itshade, itsize, sub_plant, real_kode, real_warna) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt_upd = mysqli_prepare($con, "UPDATE tbl_p1_detail SET nm_barang=?, satuan=?, jml=?, tgl=?, keterangan=?, itshade=?, itsize=?, sub_plant=?, real_kode=?, real_warna=? WHERE detail_id=?");
        
        foreach ($data['detil_barang'] as $item) {
            $no_po = isset($item['no_po']) ? cleanText($item['no_po']) : '-';
            $kd_barang = isset($item['kode_barang']) ? cleanText($item['kode_barang']) : '';
            $nm_barang = isset($item['nama_barang']) ? cleanText($item['nama_barang']) : '';
            $quality = isset($item['quality']) ? cleanText($item['quality']) : '';
            $satuan = isset($item['satuan']) ? cleanText($item['satuan']) : 'M2';
            $keterangan = isset($item['keterangan']) ? cleanText($item['keterangan']) : '';
            $itshade = isset($item['itshade']) ? cleanText($item['itshade']) : '';
            $itsize = isset($item['itsize']) ? cleanText($item['itsize']) : '';
            $sub_plant = isset($item['sub_plant']) ? cleanText($item['sub_plant']) : '';
            $jml = isset($item['jumlah']) ? floatval($item['jumlah']) : 0;
            $tgl_detail = date('Y-m-d');
            $total_jumlah += $jml;
            
            $parsing = parsingBarang($nm_barang, $masterData);
            $real_kode = $parsing['real_kode'];
            $real_warna = $parsing['warna_pisah'];
            
            $detail_list_notif[] = [
                'motif' => $real_kode,
                'warna' => $real_warna,
                'kualitas' => $quality,
                'qty' => $jml,
                'subplant' => $sub_plant
            ];
            
            $key = $kd_barang . '|' . $quality . '|' . $no_po;
            if (isset($existing_details_map[$key])) {
                $old = $existing_details_map[$key];
                mysqli_stmt_bind_param($stmt_upd, 'ssdssssssss', $nm_barang, $satuan, $jml, $tgl_detail, $keterangan, $itshade, $itsize, $sub_plant, $real_kode, $real_warna, $old['detail_id']);
                if (!mysqli_stmt_execute($stmt_upd)) throw new Exception('Gagal update detail');
                $updated[] = $old['detail_id'];
            } else {
                $detail_id_item = $detail_id_base . '_' . $idx++;
                mysqli_stmt_bind_param($stmt_ins, 'ssssssdssssssss', $detail_id_item, $no_po, $kd_barang, $nm_barang, $quality, $satuan, $jml, $tgl_detail, $no_sj, $keterangan, $itshade, $itsize, $sub_plant, $real_kode, $real_warna);
                if (!mysqli_stmt_execute($stmt_ins)) throw new Exception('Gagal insert detail');
                $inserted[] = $detail_id_item;
            }
        }
        mysqli_stmt_close($stmt_ins);
        mysqli_stmt_close($stmt_upd);
        
        $is_header_changed = false;
        $changes = [];
        if ($old_header['plant'] != $plant) { $is_header_changed = true; $changes[] = "Plant: {$old_header['plant']} -> $plant"; }
        if ($old_header['tgl_sj'] != $tgl_pesan) { $is_header_changed = true; $changes[] = "Tgl SJ: {$old_header['tgl_sj']} -> $tgl_pesan"; }
        if ($old_header['nm_customer'] != $nm_customer) { $is_header_changed = true; $changes[] = "Customer: {$old_header['nm_customer']} -> $nm_customer"; }
        if ($old_header['status_customer'] != $status_customer) { $is_header_changed = true; $changes[] = "Status Customer: {$old_header['status_customer']} -> $status_customer"; }
        if ($old_header['alamat'] != $alamat) { $is_header_changed = true; $changes[] = "Alamat: {$old_header['alamat']} -> $alamat"; }
        if ($old_header['ttl_berat'] != $ttl_berat) { $is_header_changed = true; $changes[] = "Ttl Berat: {$old_header['ttl_berat']} -> $ttl_berat"; }
        if ($old_header['tujuan'] != $tujuan) { $is_header_changed = true; $changes[] = "Tujuan: {$old_header['tujuan']} -> $tujuan"; }
        
        $is_detail_changed = (count($inserted) > 0 || count($updated) > 0 || count($deleted) > 0);
        
        if ($is_header_changed) {
            $message = "🔄 *UPDATE SURAT JALAN* 🔄\n\n";
            $message .= "📌 Plant: $plant\n";
            $message .= "🧾 No SJ: " . str_replace('BJK-', '', $no_sj) . "\n";
            $message .= "👤 Customer: $nm_customer\n";
            $message .= "🚚 Tujuan: $tujuan\n";
            $message .= "🏷️ Status Customer: $status_customer\n";
            $message .= "📅 Tgl SJ: " . date('d/m/Y', strtotime($tgl_pesan)) . "\n";
            $message .= "🕒 Tgl Input: " . date('d/m/Y H:i', strtotime($tgl_input)) . "\n";
            if ($is_header_changed && !empty($changes)) {
                $message .= "\n📝 Perubahan Header:\n";
                $message .= implode("\n", $changes);
            }
            $message .= "\n📦 *DETAIL BARANG TERBARU:*\n";
            foreach ($detail_list_notif as $no => $d) {
                $kwalitas_display = ($d['kualitas'] == 'EXPORT') ? 'EXP' : 'ECO';
                $message .= ($no+1) . ". {$d['motif']} | {$d['warna']} | {$kwalitas_display} | {$d['qty']} | {$d['subplant']}\n";
            }
            sendFonnte($message);
        }
        
        mysqli_commit($con);
        sendResponse(true, 'Data berhasil diupdate', [
            'id_p1' => $id_p1,
            'no_surat_jalan' => $no_sj,
            'updated_header' => $is_header_changed,
            'updated_detail' => $is_detail_changed,
            'total_jumlah' => $total_jumlah
        ]);
        
    } catch (Exception $e) {
        mysqli_rollback($con);
        sendResponse(false, 'Gagal update data: ' . $e->getMessage(), null, 500);
    }
    
// ========== PROSES INSERT BARU ==========
} else {
    mysqli_begin_transaction($con);
    try {
        $detail_id = uniqid() . '_' . time();
        $tgl_pesan = !empty($data['tgl_pesan']) ? date('Y-m-d', strtotime($data['tgl_pesan'])) : date('Y-m-d');
        $tujuan_raw = isset($data['tujuan']) ? $data['tujuan'] : 'G';
        $tujuan = ($tujuan_raw == 'G') ? 'GUDANG' : 'BLK';
        $plant = isset($data['plant']) ? cleanText($data['plant']) : 'PGK';
        $nm_customer = isset($data['nm_customer']) ? cleanText($data['nm_customer']) : '';
        $status_customer = isset($data['status_customer']) ? cleanText($data['status_customer']) : 'Aktif';
        $alamat = isset($data['alamat_kirim']) ? cleanText($data['alamat_kirim']) : '';
        $ekspedisi = isset($data['no_kendaraan']) ? cleanText($data['no_kendaraan']) : '';
        $nama_ekspedisi = isset($data['nama_ekspedisi']) ? cleanText($data['nama_ekspedisi']) : '';
        $alamat_ekspedisi = isset($data['alamat_ekspedisi']) ? cleanText($data['alamat_ekspedisi']) : '';
        $ttl_berat = isset($data['ttl_berat']) ? cleanText($data['ttl_berat']) : '';
        $status = isset($data['status']) ? cleanText($data['status']) : 'Terkirim';
        $tgl_input = isset($data['tgl_input']) ? $data['tgl_input'] : date('Y-m-d H:i:s');
        
        $query_header = "INSERT INTO tbl_p1 (plant, tgl_sj, no_sj, nm_customer, status_customer, alamat, ekspedisi, nama_ekspedisi, alamat_ekspedisi, ttl_berat, status, tujuan, tgl_input, wa_notif_sent, created, updated) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,0,NOW(),NOW())";
        $stmt_header = mysqli_prepare($con, $query_header);
        mysqli_stmt_bind_param($stmt_header, 'sssssssssssss', $plant, $tgl_pesan, $no_sj, $nm_customer, $status_customer, $alamat, $ekspedisi, $nama_ekspedisi, $alamat_ekspedisi, $ttl_berat, $status, $tujuan, $tgl_input);
        if (!mysqli_stmt_execute($stmt_header)) throw new Exception('Gagal insert header: ' . mysqli_error($con));
        $id_p1 = mysqli_insert_id($con);
        mysqli_stmt_close($stmt_header);
        
        $stmt_detail = mysqli_prepare($con, "INSERT INTO tbl_p1_detail (detail_id, no_po, kd_barang, nm_barang, quality, satuan, jml, tgl, no_sj, keterangan, itshade, real_kode, real_warna, itsize, sub_plant) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $detail_list_notif = [];
        $total_jumlah = 0;
        foreach ($data['detil_barang'] as $idx => $item) {
            $detail_id_item = $detail_id . '_' . $idx;
            $no_po = isset($item['no_po']) ? cleanText($item['no_po']) : '-';
            $kd_barang = isset($item['kode_barang']) ? cleanText($item['kode_barang']) : '';
            $nm_barang = isset($item['nama_barang']) ? cleanText($item['nama_barang']) : '';
            $quality = isset($item['quality']) ? cleanText($item['quality']) : '';
            $satuan = isset($item['satuan']) ? cleanText($item['satuan']) : 'M2';
            $keterangan = isset($item['keterangan']) ? cleanText($item['keterangan']) : '';
            $itshade = isset($item['itshade']) ? cleanText($item['itshade']) : '';
            $itsize = isset($item['itsize']) ? cleanText($item['itsize']) : '';
            $sub_plant = isset($item['sub_plant']) ? cleanText($item['sub_plant']) : '';
            $jml = isset($item['jumlah']) ? floatval($item['jumlah']) : 0;
            $tgl_detail = date('Y-m-d');
            $total_jumlah += $jml;
            $parsing = parsingBarang($nm_barang, $masterData);
            $real_kode = $parsing['real_kode'];
            $real_warna = $parsing['warna_pisah'];
            
            $detail_list_notif[] = [
                'motif' => $real_kode,
                'warna' => $real_warna,
                'kualitas' => $quality,
                'qty' => $jml,
                'subplant' => $sub_plant
            ];
            
            mysqli_stmt_bind_param($stmt_detail, 'ssssssdssssssss', $detail_id_item, $no_po, $kd_barang, $nm_barang, $quality, $satuan, $jml, $tgl_detail, $no_sj, $keterangan, $itshade, $real_kode, $real_warna, $itsize, $sub_plant);
            if (!mysqli_stmt_execute($stmt_detail)) throw new Exception('Gagal insert detail ke-' . ($idx+1));
        }
        mysqli_stmt_close($stmt_detail);
        
        mysqli_commit($con);
        
        $message = "*SURAT JALAN BARU*\n\n";
        $message .= "📌 Plant: $plant\n";
        $message .= "🧾 No SJ: " . str_replace('BJK-', '', $no_sj) . "\n";
        $message .= "👤 Customer: $nm_customer\n";
        $message .= "🚚 Tujuan: $tujuan\n";
        $message .= "🏷️ Status Customer: $status_customer\n";
        $message .= "📅 Tgl SJ: " . date('d/m/Y', strtotime($tgl_pesan)) . "\n";
        $message .= "🕒 Tgl Input: " . date('d/m/Y H:i', strtotime($tgl_input)) . "\n";
        $message .= "\n📦 *DETAIL BARANG:*\n";
        foreach ($detail_list_notif as $no => $d) {
            $kwalitas_display = ($d['kualitas'] == 'EXPORT') ? 'EXP' : 'ECO';
            $message .= ($no+1) . ". {$d['motif']} | {$d['warna']} | {$kwalitas_display} | {$d['qty']} | {$d['subplant']}\n";
        }
        sendFonnte($message);
        
        $update_notif = "UPDATE tbl_p1 SET wa_notif_sent = 1 WHERE id_p1 = ?";
        $stmt_upd_notif = mysqli_prepare($con, $update_notif);
        mysqli_stmt_bind_param($stmt_upd_notif, 'i', $id_p1);
        mysqli_stmt_execute($stmt_upd_notif);
        mysqli_stmt_close($stmt_upd_notif);
        
        sendResponse(true, 'Data baru berhasil disimpan', [
            'id_p1' => $id_p1,
            'no_surat_jalan' => $no_sj,
            'total_detail' => count($detail_list_notif),
            'total_jumlah' => $total_jumlah,
            'wa_notification_sent' => true
        ], 201);
        
    } catch (Exception $e) {
        mysqli_rollback($con);
        sendResponse(false, 'Gagal menyimpan data baru: ' . $e->getMessage(), null, 500);
    }
}
?>