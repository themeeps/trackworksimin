<?php
require_once '../config.php';
//SETTING WAKTU INDONESIA
date_default_timezone_set('Asia/Jakarta');
ini_set('date.timezone', 'Asia/Jakarta');

// ========== FUNGSI KIRIM WHATSAPP VIA FONNTE ==========
function sendFonnte($message) {
    $apiKey = 'NknFcVud2cfmHa3FqN2J';
    $groupId = '120363423101812480@g.us';
    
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
        CURLOPT_TIMEOUT => 30,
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

// ========== FUNGSI AMBIL TOTAL DUS DAN M2 UNTUK TANGGAL TERTENTU ==========
function getTotals($plant, $tanggal, $sub_plant = null) {
    global $con;
    $table_header = "tbl_$plant";
    $table_detail = "tbl_{$plant}_detail";
    
    $query = "SELECT d.jml, h.no_sj 
              FROM $table_header h
              JOIN $table_detail d ON h.no_sj = d.no_sj
              WHERE h.tgl_sj = ?";
    
    if ($sub_plant !== null) {
        $query .= " AND d.sub_plant = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $tanggal, $sub_plant);
    } else {
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 's', $tanggal);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    $total_dus = 0;
    $total_m2 = 0;
    
    while ($row = mysqli_fetch_assoc($result)) {
        $jml = (float) $row['jml'];
        $total_dus += $jml;
        
        $no_sj = $row['no_sj'];
        // Format: BJK-Xxxxxx, ambil karakter ke-5 (indeks ke-4)
        if (strlen($no_sj) >= 5) {
            $huruf = substr($no_sj, 4, 1);
            if (in_array($huruf, ['L', 'W', 'N', 'S'])) {
                $total_m2 += $jml * 1.44;
            } else {
                $total_m2 += $jml; // untuk P, tetap 1 Dus = 1 M2
            }
        } else {
            $total_m2 += $jml;
        }
    }
    mysqli_stmt_close($stmt);
    return ['dus' => $total_dus, 'm2' => $total_m2];
}

// ========== FUNGSI BUAT PESAN UNTUK SATU TANGGAL ==========
function buildMessage($tanggal, $label) {
    // Plant 1, 2, 3
    $totals_plant1 = getTotals('p1', $tanggal);
    $totals_plant2 = getTotals('p2', $tanggal);
    $totals_plant3 = getTotals('p3', $tanggal);
    
    // Plant 4
    $totals_p4_all = getTotals('p4', $tanggal);
    $totals_4d = getTotals('p4', $tanggal, '4D');
    $totals_p4_excluding_4d = [
        'dus' => $totals_p4_all['dus'] - $totals_4d['dus'],
        'm2' => $totals_p4_all['m2'] - $totals_4d['m2']
    ];
    
    // Plant 5
    $totals_5a = getTotals('p5', $tanggal, '5A');
    $totals_5b = getTotals('p5', $tanggal, '5B');
    $totals_5c = getTotals('p5', $tanggal, '5C');
    
    // Grand Total
    $grand_dus = $totals_plant1['dus'] + $totals_plant2['dus'] + $totals_plant3['dus'] 
               + $totals_p4_all['dus'] + $totals_5a['dus'] + $totals_5b['dus'] + $totals_5c['dus'];
    $grand_m2 = $totals_plant1['m2'] + $totals_plant2['m2'] + $totals_plant3['m2'] 
              + $totals_p4_all['m2'] + $totals_5a['m2'] + $totals_5b['m2'] + $totals_5c['m2'];
    
    // Format pesan
    $message = "📊 *TOTAL KIRIMAN REALTIME* 📊\n";
    $message .= "📅 Tanggal SJ: " . date('d/m/Y', strtotime($tanggal)) . "\n\n";
    
    $message .= "🏭 Plant 1: " . number_format($totals_plant1['dus']) . " Dus | " . number_format($totals_plant1['m2']) . " M2\n";
    $message .= "🏭 Plant 2: " . number_format($totals_plant2['dus']) . " Dus | " . number_format($totals_plant2['m2']) . " M2\n";
    $message .= "🏭 Plant 3: " . number_format($totals_plant3['dus']) . " Dus | " . number_format($totals_plant3['m2']) . " M2\n";
    $message .= "🏭 Plant 4AB: " . number_format($totals_p4_excluding_4d['dus']) . " Dus | " . number_format($totals_p4_excluding_4d['m2']) . " M2\n";
    $message .= "🏭 Plant 4D: " . number_format($totals_4d['dus']) . " Dus | " . number_format($totals_4d['m2']) . " M2\n";
    $message .= "🏭 Plant 5A: " . number_format($totals_5a['dus']) . " Dus | " . number_format($totals_5a['m2']) . " M2\n";
    $message .= "🏭 Plant 5B: " . number_format($totals_5b['dus']) . " Dus | " . number_format($totals_5b['m2']) . " M2\n";
    $message .= "🏭 Plant 5C: " . number_format($totals_5c['dus']) . " Dus | " . number_format($totals_5c['m2']) . " M2\n";
    
    $message .= "\n✅ *GRAND TOTAL: " . number_format($grand_dus) . " Dus | " . number_format($grand_m2) . " M2*\n";
    $message .= "\n⏰ Dikirim: " . date('d/m/Y H:i:s');
    return $message;
}

// ========== KIRIM UNTUK HARI INI DAN KEMARIN ==========
$today = date('Y-m-d');
$yesterday = date('Y-m-d', strtotime('-1 day'));

// Pesan untuk hari ini
$msg_today = buildMessage($today, 'Hari Ini');
if (sendFonnte($msg_today)) {
    echo "WA terkirim untuk hari ini (" . date('d/m/Y', strtotime($today)) . ")\n";
} else {
    echo "Gagal kirim WA untuk hari ini\n";
}

// Pesan untuk kemarin
$msg_yesterday = buildMessage($yesterday, 'H-1');
if (sendFonnte($msg_yesterday)) {
    echo "WA terkirim untuk kemarin (" . date('d/m/Y', strtotime($yesterday)) . ")\n";
} else {
    echo "Gagal kirim WA untuk kemarin\n";
}
?>