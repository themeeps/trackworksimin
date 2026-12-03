<?php
require_once '../config.php';

// ========== FUNGSI AMBIL TOTAL DUS DAN M2 ==========
function getTotalWithM2($plant, $sub_plant = null) {
    global $con, $yesterday;
    $table_header = "tbl_$plant";
    $table_detail = "tbl_{$plant}_detail";
    
    // Query untuk menghitung total Dus dan total M2
    // Kasus: jika no_sj diawali BJK-L, BJK-W, BJK-N, BJK-S -> faktor 1.44, else 1
    $query = "SELECT 
                SUM(d.jml) as total_dus,
                SUM(
                    CASE 
                        WHEN h.no_sj LIKE 'BJK-L%' OR h.no_sj LIKE 'BJK-W%' OR h.no_sj LIKE 'BJK-N%' OR h.no_sj LIKE 'BJK-S%' 
                        THEN d.jml * 1.44
                        ELSE d.jml
                    END
                ) as total_m2
              FROM $table_header h
              JOIN $table_detail d ON h.no_sj = d.no_sj
              WHERE h.tgl_sj = ?";
    
    if ($sub_plant !== null) {
        $query .= " AND d.sub_plant = ?";
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $yesterday, $sub_plant);
    } else {
        $stmt = mysqli_prepare($con, $query);
        mysqli_stmt_bind_param($stmt, 's', $yesterday);
    }
    
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    
    return [
        'dus' => $row['total_dus'] ? (float) $row['total_dus'] : 0,
        'm2' => $row['total_m2'] ? (float) $row['total_m2'] : 0
    ];
}

// ========== AMBIL DATA TOTAL PER PLANT DENGAN RINCIAN ==========
$yesterday = date('Y-m-d', strtotime('-1 day'));

// Plant 1, 2, 3 (total semua sub_plant)
$p1 = getTotalWithM2('p1');
$p2 = getTotalWithM2('p2');
$p3 = getTotalWithM2('p3');

// Plant 4: total semua, lalu 4D, lalu sisanya (tanpa 4D)
$p4_all = getTotalWithM2('p4');
$p4_4d = getTotalWithM2('p4', '4D');
$p4_excluding = [
    'dus' => $p4_all['dus'] - $p4_4d['dus'],
    'm2' => $p4_all['m2'] - $p4_4d['m2']
];

// Plant 5: hanya 5A, 5B, 5C masing-masing
$p5_5a = getTotalWithM2('p5', '5A');
$p5_5b = getTotalWithM2('p5', '5B');
$p5_5c = getTotalWithM2('p5', '5C');

// Grand Total (semua termasuk 4D dan 5A/5B/5C)
$grand_dus = $p1['dus'] + $p2['dus'] + $p3['dus'] + $p4_all['dus'] + $p5_5a['dus'] + $p5_5b['dus'] + $p5_5c['dus'];
$grand_m2 = $p1['m2'] + $p2['m2'] + $p3['m2'] + $p4_all['m2'] + $p5_5a['m2'] + $p5_5b['m2'] + $p5_5c['m2'];

// ========== FUNGSI BUAT OUTPUT ==========
function formatLine($label, $dus, $m2) {
    return "$label: " . number_format($dus) . " Dus | " . number_format($m2) . " M2";
}

// ========== TAMPILKAN OUTPUT ==========
header('Content-Type: text/plain; charset=utf-8');
echo "📊 REKAP TOTAL PER PLANT (TANGGAL: " . date('d/m/Y', strtotime($yesterday)) . ")\n";
echo str_repeat("=", 50) . "\n\n";
echo formatLine("🏭 Plant 1", $p1['dus'], $p1['m2']) . "\n";
echo formatLine("🏭 Plant 2", $p2['dus'], $p2['m2']) . "\n";
echo formatLine("🏭 Plant 3", $p3['dus'], $p3['m2']) . "\n";
echo formatLine("🏭 Plant 4 (tanpa 4D)", $p4_excluding['dus'], $p4_excluding['m2']) . "\n";
echo formatLine("🏭 Plant 4D", $p4_4d['dus'], $p4_4d['m2']) . "\n";
echo formatLine("🏭 Plant 5A", $p5_5a['dus'], $p5_5a['m2']) . "\n";
echo formatLine("🏭 Plant 5B", $p5_5b['dus'], $p5_5b['m2']) . "\n";
echo formatLine("🏭 Plant 5C", $p5_5c['dus'], $p5_5c['m2']) . "\n";
echo "\n✅ GRAND TOTAL: " . formatLine("", $grand_dus, $grand_m2) . "\n";
?>