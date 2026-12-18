<?php
require_once "../config.php";
require_once "../fungsi.php";
require_once "../Classes/PHPExcel.php";

error_reporting(0);
ini_set('display_errors', 0);

// Ambil semua parameter POST
$region_json      = isset($_POST['region']) ? $_POST['region'] : '';
$plant_json       = isset($_POST['plant']) ? $_POST['plant'] : '';
$daerah_json      = isset($_POST['daerah']) ? $_POST['daerah'] : '';
$tujuan_json      = isset($_POST['tujuan']) ? $_POST['tujuan'] : '';
$customer_json    = isset($_POST['customer']) ? $_POST['customer'] : '';
$user_created_json = isset($_POST['user_created']) ? $_POST['user_created'] : '';
$ukuran_json      = isset($_POST['ukuran']) ? $_POST['ukuran'] : '';
$motif_json       = isset($_POST['motif']) ? $_POST['motif'] : '';

$bulan  = isset($_POST['bulan'])  ? mysqli_real_escape_string($con, $_POST['bulan'])  : '';
$tahun  = isset($_POST['tahun'])  ? mysqli_real_escape_string($con, $_POST['tahun'])  : '';
$filter = isset($_POST['filter']) ? mysqli_real_escape_string($con, $_POST['filter']) : '';

// Decode JSON arrays
$region_array = json_decode($region_json, true);
$plant_array = json_decode($plant_json, true);
$daerah_array = json_decode($daerah_json, true);
$tujuan_array = json_decode($tujuan_json, true);
$customer_array = json_decode($customer_json, true);
$user_created_array = json_decode($user_created_json, true);
$ukuran_array = json_decode($ukuran_json, true);
$motif_array = json_decode($motif_json, true);

// Filter Outstanding
$fltr_os = '';
if ($filter == 'all') {
    $fltr_os .= "";
} else if($filter == 'more0'){
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) > 0"; 
} else if($filter == 'equal0') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) = 0";
} else if($filter == 'less0') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) < 0";
} else if ($filter == 'more45') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) >= 45";
} else if ($filter == 'more95') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) > 95";
} else if ($filter == 'more100') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) > 100";
} else if ($filter == 'less100') {
    $fltr_os .= "WHERE po.po - IFNULL(realisasi.realisasi,0) <= 100";
}

// 1. BUILD WHERE TREE
$whereTree = array();

// Filter REGION
if(!empty($region_array) && !in_array('all', $region_array)){
    $region = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $region_array)) . "'";
    $whereTree[] = "d.kode_region IN ($region)";
}

// Filter DAERAH
if(!empty($daerah_array) && !in_array('all', $daerah_array)){
    $daerah = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $daerah_array)) . "'";
    $whereTree[] = "a.daerah IN ($daerah)";
}

// Filter TUJUAN (multiple)
$selectedTujuan = array();
if(!empty($tujuan_array) && !in_array('all', $tujuan_array)){
    $selectedTujuan = $tujuan_array;
    $tujuan_filter = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $tujuan_array)) . "'";
    $whereTree[] = "a.tujuan IN ($tujuan_filter)";
}

// Filter PLANT
if(!empty($plant_array) && !in_array('all', $plant_array)){
    $plant = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $plant_array)) . "'";
    $whereTree[] = "b.plant IN ($plant)";
}

// Filter CUSTOMER - Skip jika customer kosong
if(!empty($customer_array) && !in_array('all', $customer_array)){
    // Filter array untuk menghapus nilai kosong
    $customer_array = array_filter($customer_array, function($val) {
        return !empty(trim($val));
    });
    
    if(!empty($customer_array)){
        $customerWhere = array();
        foreach ($customer_array as $cust) {
            if (strpos($cust, 'GUDANG-') === 0) {
                $daerahGudang = substr($cust, strlen('GUDANG-'));
                $customerWhere[] = "(a.nama_customer='GUDANG' AND a.daerah='$daerahGudang')";
            } else {
                $customerWhere[] = "(a.nama_customer='".mysqli_real_escape_string($con, $cust)."')";
            }
        }
        if(!empty($customerWhere)){
            $whereTree[] = "(" . implode(" OR ", $customerWhere) . ")";
        }
    }
}

// Filter USER CREATED
if(!empty($user_created_array) && !in_array('all', $user_created_array)){
    $user_created = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $user_created_array)) . "'";
    $whereTree[] = "a.user_created IN ($user_created)";
}

// Filter UKURAN
if(!empty($ukuran_array) && !in_array('all', $ukuran_array)){
    $ukuran = "'" . implode("','", array_map(function($v) use ($con) { 
        return mysqli_real_escape_string($con, $v); 
    }, $ukuran_array)) . "'";
    $whereTree[] = "b.ukuran IN ($ukuran)";
}

// Filter MOTIF dengan memisahkan motif dan warna
if(!empty($motif_array) && !in_array('all', $motif_array)){
    $motifWhere = array();
    foreach($motif_array as $motif_item) {
        $parts = explode('|', $motif_item);
        $motif = mysqli_real_escape_string($con, $parts[0]);
        $warna = isset($parts[1]) ? mysqli_real_escape_string($con, $parts[1]) : '';
        
        if(!empty($warna)) {
            $motifWhere[] = "(b.motif = '$motif' AND b.warna = '$warna')";
        } else {
            $motifWhere[] = "b.motif = '$motif'";
        }
    }
    if(!empty($motifWhere)) {
        $whereTree[] = "(" . implode(" OR ", $motifWhere) . ")";
    }
}

$whereSQLTreeExtra = count($whereTree) > 0
    ? " AND ".implode(" AND ", $whereTree)
    : "";

// 3. BUILD STRUCTURE PER REGION
$structureByRegion = array();

$qRegion = mysqli_query($con,
    "SELECT DISTINCT d.nama_region
    FROM tbl_po_detail a
    JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
    JOIN tbl_cabang c ON a.daerah = c.kode_cabang
    JOIN tbl_region d ON c.kode_region = d.kode_region
    WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun'
    $whereSQLTreeExtra
    ORDER BY d.nama_region"
);

while($r = mysqli_fetch_assoc($qRegion)){

    $region = $r['nama_region'];
    $structureByRegion[$region] = array();

    $qTujuan = mysqli_query($con,
        "SELECT DISTINCT a.tujuan
        FROM tbl_po_detail a
        JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
        JOIN tbl_cabang c ON a.daerah = c.kode_cabang
        JOIN tbl_region d ON c.kode_region = d.kode_region
        WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun'
        $whereSQLTreeExtra
        AND d.nama_region = '$region'
        ORDER BY FIELD(a.tujuan, 'GUDANG', 'BLK')"
    );

    while($t = mysqli_fetch_assoc($qTujuan)){
        $tujuanName = $t['tujuan'];
        $structureByRegion[$region][$tujuanName] = array();

        $qCabang = mysqli_query($con,
            "SELECT DISTINCT c.nama_cabang
            FROM tbl_po_detail a
            JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
            JOIN tbl_cabang c ON a.daerah = c.kode_cabang
            JOIN tbl_region d ON c.kode_region = d.kode_region
            WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun'
            $whereSQLTreeExtra
            AND d.nama_region = '$region'
            AND a.tujuan = '$tujuanName'
            ORDER BY c.nama_cabang"
        );

        while($c = mysqli_fetch_assoc($qCabang)){
            $cabang = $c['nama_cabang'];
            $structureByRegion[$region][$tujuanName][$cabang] = array();

            $qCustomer = mysqli_query($con,
                "SELECT DISTINCT a.nama_customer
                FROM tbl_po_detail a
                JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                JOIN tbl_cabang c ON a.daerah = c.kode_cabang
                JOIN tbl_region d ON c.kode_region = d.kode_region
                WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun'
                $whereSQLTreeExtra
                AND d.nama_region = '$region'
                AND a.tujuan = '$tujuanName'
                AND c.nama_cabang = '$cabang'
                ORDER BY a.nama_customer"
            );

            while($cu = mysqli_fetch_assoc($qCustomer)){
                $structureByRegion[$region][$tujuanName][$cabang][] = $cu['nama_customer'];
            }
        }
    }
}

$noRegion = empty($structureByRegion);

if($noRegion){

    // Jika tidak ada region, tapi ada filter tujuan, gunakan filter tersebut
    if(!empty($selectedTujuan)){
        $structureByRegion = array(
            'REPORT' => array()
        );
        foreach($selectedTujuan as $tujuan) {
            $structureByRegion['REPORT'][$tujuan] = array();
        }
    } else {
        $structureByRegion = array(
            'REPORT' => array(
                'GUDANG' => array(),
                'BLK'    => array()
            )
        );
    }

}

// ============================================================
// 4. AMBIL DATA UTAMA (DIPERBAIKI)
// ============================================================
// PERUBAHAN KUNCI:
// - Subquery PO: e.kwalitas masuk GROUP BY (sebelumnya tidak!)
// - Subquery REALISASI: exp & eco di-UNION ALL jadi literal kwalitas
//   ('Exp'/'Eco'), TIDAK pakai e2.kwalitas dari tbl_po_transaksi
// - Join: id_po_detail + plant + ukuran + motif + warna + kwalitas
// - $whereSQLTreeExtra TIDAK dipakai di subquery realisasi karena
//   alias 'b' tidak ada di sana (filter plant/ukuran/motif sudah
//   diterapkan di subquery PO, jadi realisasi otomatis terfilter)
// ============================================================
$sqlData = "
SELECT 
    po.tujuan, po.plant, po.nama_region, po.nama_cabang, po.nama_customer,
    po.ukuran, po.motif, po.warna, po.kwalitas, po.po,
    IFNULL(realisasi.realisasi,0) AS realisasi,
    po.po - IFNULL(realisasi.realisasi,0) AS outstanding
FROM (
    -- ==================== SUBQUERY PO ====================
    SELECT 
        a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`,
        c.`nama_cabang`, a.`nama_customer`,
        b.`ukuran`, b.`motif`, b.`warna`, e.`kwalitas`,
        SUM(b.`jml_po`) AS po
    FROM `tbl_po_detail` a
    JOIN tbl_po_transaksi_detail b ON a.`id_po_detail` = b.`id_po_detail`
    JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang`
    JOIN tbl_region d ON c.`kode_region` = d.`kode_region`
    JOIN tbl_po_transaksi e ON b.id_po_transaksi = e.id_po_transaksi
    WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun'
    $whereSQLTreeExtra
    GROUP BY 
        a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`,
        c.`nama_cabang`, a.`nama_customer`,
        b.`ukuran`, b.`motif`, b.`warna`, e.`kwalitas`
) po 
LEFT JOIN (
    -- ==================== SUBQUERY REALISASI ====================
    -- exp & eco di-UNION ALL, kwalitas jadi literal 'Exp'/'Eco'
    SELECT 
        a2.`id_po_detail`,
        b2.`plant`,
        b2.`ukuran`,
        b2.`motif`,
        b2.`warna`,
        b2.`kwalitas`,
        SUM(b2.`qty`) AS realisasi
    FROM `tbl_po_detail` a2
    JOIN (
        SELECT id_po_detail, plant, ukuran, motif, warna,
               'Exp' AS kwalitas, exp AS qty
        FROM tbl_po_realisasi 
        WHERE exp != 0
        UNION ALL
        SELECT id_po_detail, plant, ukuran, motif, warna,
               'Eco' AS kwalitas, eco AS qty
        FROM tbl_po_realisasi 
        WHERE eco != 0
    ) b2 ON a2.`id_po_detail` = b2.`id_po_detail`
    WHERE a2.bln_po = '$bulan' AND a2.thn_po = '$tahun'
    GROUP BY 
        a2.`id_po_detail`, b2.`plant`, b2.`ukuran`,
        b2.`motif`, b2.`warna`, b2.`kwalitas`
) realisasi 
    ON  po.id_po_detail = realisasi.id_po_detail
    AND po.plant        = realisasi.plant
    AND po.ukuran       = realisasi.ukuran
    AND po.motif        = realisasi.motif
    AND po.warna        = realisasi.warna
    AND po.kwalitas     = realisasi.kwalitas
$fltr_os
ORDER BY po.nama_region, po.nama_cabang, po.tujuan, po.nama_customer, po.plant, po.motif ASC, po.kwalitas ASC
";

$qData = mysqli_query($con, $sqlData);

// Cek error query (sementara untuk debug - bisa dihapus setelah beres)
if (!$qData) {
    die("Query error: " . mysqli_error($con) . "<br><br>SQL:<br>" . nl2br(htmlspecialchars($sqlData)));
}

/* Kelompokkan data per region */
$dataByRegion = array();

while($row = mysqli_fetch_assoc($qData)){

    $region   = $row['nama_region'];
    $cabang   = $row['nama_cabang'];
    $tj       = $row['tujuan'];
    $customer = $row['nama_customer'];
    $plant    = $row['plant'];

    $ukuran = $row['ukuran'];
    $motif  = $row['motif'];
    $warna  = $row['warna'];
    $kwalitas = $row['kwalitas'];

    $po   = $row['po'];
    $real = $row['realisasi'];
    $out  = $row['outstanding'];

    $key = $cabang.'|'.$tj.'|'.$customer.'|'.$plant.'|'.$ukuran.'|'.$motif.'|'.$warna.'|'.$kwalitas;

    if(!isset($dataByRegion[$region][$key])){
        $dataByRegion[$region][$key] = [
            'cabang'   => $cabang,
            'tujuan'   => $tj,
            'customer' => $customer,
            'plant'    => $plant,
            'ukuran'   => $ukuran,
            'motif'    => $motif,
            'warna'    => $warna,
            'kwalitas' => $kwalitas,
            'po'       => 0,
            'real'     => 0,
            'out'      => 0,
            'has_data' => false
        ];
    }

    $dataByRegion[$region][$key]['po']   += $po;
    $dataByRegion[$region][$key]['real'] += $real;
    $dataByRegion[$region][$key]['out']  += $out;
    $dataByRegion[$region][$key]['has_data'] = true;
}

// 5. BUAT WORKBOOK - STRUKTUR HORIZONTAL DENGAN ROWSPAN 3
$objPHPExcel = new PHPExcel();
$objPHPExcel->removeSheetByIndex(0);

$sheetIndex       = 0;
$usedSheetTitles  = array();
$motifCols = array();

foreach($structureByRegion as $regionName => $tujuans){

    $objPHPExcel->createSheet($sheetIndex);
    $sheet = $objPHPExcel->setActiveSheetIndex($sheetIndex);

    $sheetTitle = preg_replace('/[\\\\\/\?\*\[\]\:]/', ' ', $regionName);
    $sheetTitle = trim(substr($sheetTitle, 0, 31));
    $baseTitle  = $sheetTitle;
    $suffix     = 1;
    while(in_array($sheetTitle, $usedSheetTitles)){
        $sheetTitle = substr($baseTitle, 0, 28).'_'.$suffix;
        $suffix++;
    }
    $usedSheetTitles[] = $sheetTitle;
    $sheet->setTitle($sheetTitle);
    
    $currentRow = 1;
    $currentCol = 0;
    
    // Array untuk menyimpan semua data grand total per tujuan
    $grandTotalPerTujuan = array();
    $customerListAll = array();
    $colMapAllTujuan = array();
    
    // Hitung jumlah tujuan yang akan ditampilkan
    $totalTujuan = count($tujuans);
    $tujuanKeys = array_keys($tujuans);
    
    foreach($tujuans as $tujuanName => $cabangs){
        
        // Hitung kolom yang dibutuhkan
        $totalCustomerCols = 0;

        if(!empty($cabangs)){
            foreach($cabangs as $cabangName => $customers){
                $totalCustomerCols += count($customers) * 3;
            }
        }
        
        $tujuanStartCol = $currentCol;
        $tujuanEndCol = $currentCol + 3 + $totalCustomerCols + 2;
        $motifCols[] = $tujuanStartCol + 2;
        
        // Buat colMap
        $colMap = array();

        // posisi TOTAL / customer dimulai setelah WARNA
        $colPos = $currentCol + 5;

        if($noRegion){

            $colMap["TOTAL"] = $colPos;

        }else{

            foreach($cabangs as $cabangName => $customers){

                foreach($customers as $customerName){

                    $key = $tujuanName.'|'.$cabangName.'|'.$customerName;
                    $colMap[$key] = $colPos;
                    $colPos += 3;

                }

            }

        }

        $colMapAllTujuan[$tujuanName] = $colMap;

        $totalStartCol = $colPos;
        $totalEndCol   = $totalStartCol + 2;
        $maxColForTujuan = $totalEndCol;
        $lastColLetter = PHPExcel_Cell::stringFromColumnIndex($maxColForTujuan);

        // HEADER ROW 1: Judul Tujuan (merge semua kolom)
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol, $currentRow, $maxColForTujuan, $currentRow);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol, $currentRow, strtoupper($tujuanName));
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$currentRow.':'.$lastColLetter.$currentRow)
            ->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$currentRow.':'.$lastColLetter.$currentRow)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$currentRow.':'.$lastColLetter.$currentRow)
            ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9B08C');

        // HEADER ROW 2, 3, 4: PLANT, UKURAN, MOTIF, WARNA (rowspan 3)
        $row2 = $currentRow + 1;
        $row3 = $currentRow + 2;
        $row4 = $currentRow + 3;
        
        // PLANT - rowspan 3 (dari row2 ke row4)
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol, $row2, $tujuanStartCol, $row4);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol, $row2, "PLANT");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$row2)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$row2)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        
        // UKURAN - rowspan 3 (dari row2 ke row4)
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol+1, $row2, $tujuanStartCol+1, $row4);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol+1, $row2, "UKURAN");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+1).$row2)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+1).$row2)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        
        // MOTIF - rowspan 3 (dari row2 ke row4)
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol+2, $row2, $tujuanStartCol+2, $row4);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol+2, $row2, "MOTIF");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+2).$row2)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+2).$row2)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        
        // WARNA - rowspan 3 (dari row2 ke row4)
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol+3, $row2, $tujuanStartCol+3, $row4);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol+3, $row2, "WARNA");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+3).$row2)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+3).$row2)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // KWALITAS - rowspan 3
        $sheet->mergeCellsByColumnAndRow($tujuanStartCol+4, $row2, $tujuanStartCol+4, $row4);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol+4, $row2, "KWALITAS");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+4).$row2)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol+4).$row2)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        if($noRegion){

            $sheet->mergeCellsByColumnAndRow(
                $tujuanStartCol + 5,
                $row2,
                $tujuanStartCol + 7,
                $row3
            );

            $sheet->setCellValueByColumnAndRow(
                $tujuanStartCol + 5,
                $row2,
                "TOTAL"
            );

            $totalStartCol = $tujuanStartCol + 5;
            $totalEndCol   = $tujuanStartCol + 7;
            $maxColForTujuan = $tujuanStartCol + 7;

            $lastColLetter = PHPExcel_Cell::stringFromColumnIndex($maxColForTujuan);

        }else{

            // HEADER ROW 2: Nama Cabang (merge horizontal per cabang)
            $colPos = $tujuanStartCol + 5;
            if(!empty($cabangs)){
                foreach($cabangs as $cabangName => $customers){
                    $cabangStartCol = $colPos;
                    $cabangEndCol = $colPos + (count($customers) * 3) - 1;
                    $sheet->mergeCellsByColumnAndRow($cabangStartCol, $row2, $cabangEndCol, $row2);
                    $sheet->setCellValueByColumnAndRow($cabangStartCol, $row2, strtoupper($cabangName));
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($cabangStartCol).$row2.':'.PHPExcel_Cell::stringFromColumnIndex($cabangEndCol).$row2)
                        ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($cabangStartCol).$row2.':'.PHPExcel_Cell::stringFromColumnIndex($cabangEndCol).$row2)
                        ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $colPos = $cabangEndCol + 1;
                }
            }
            
            // TOTAL - rowspan 2 dari row2 ke row3
            $sheet->mergeCellsByColumnAndRow($totalStartCol, $row2, $totalEndCol, $row3);
            $sheet->setCellValueByColumnAndRow($totalStartCol, $row2, "TOTAL");
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($totalStartCol).$row2.':'.PHPExcel_Cell::stringFromColumnIndex($totalEndCol).$row3)
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($totalStartCol).$row2.':'.PHPExcel_Cell::stringFromColumnIndex($totalEndCol).$row3)
                ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        }

        // HEADER ROW 3: Nama Customer (merge horizontal per customer)
        if(!$noRegion && !empty($cabangs)){

            $colPos = $tujuanStartCol + 5;

            foreach($cabangs as $cabangName => $customers){
                foreach($customers as $customerName){
                    $sheet->mergeCellsByColumnAndRow($colPos, $row3, $colPos+2, $row3);
                    $sheet->setCellValueByColumnAndRow($colPos, $row3, strtoupper($customerName));
                    
                    if(strtoupper($tujuanName) == 'GUDANG'){
                        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colPos).$row3.':'.PHPExcel_Cell::stringFromColumnIndex($colPos+2).$row3)
                            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    } else {
                        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colPos).$row3.':'.PHPExcel_Cell::stringFromColumnIndex($colPos+2).$row3)
                            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);
                    }
                    
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colPos).$row3.':'.PHPExcel_Cell::stringFromColumnIndex($colPos+2).$row3)
                        ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $colPos += 3;
                }
            }

        }

        // HEADER ROW 4: PO, REAL, OS
        if(!$noRegion && !empty($cabangs)){

            $colPos = $tujuanStartCol + 5;

            foreach($cabangs as $cabangName => $customers){
                foreach($customers as $customerName){
                    $sheet->setCellValueByColumnAndRow($colPos, $row4, "PO");
                    $sheet->setCellValueByColumnAndRow($colPos+1, $row4, "REAL");
                    $sheet->setCellValueByColumnAndRow($colPos+2, $row4, "OS");
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colPos).$row4.':'.PHPExcel_Cell::stringFromColumnIndex($colPos+2).$row4)
                        ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colPos).$row4.':'.PHPExcel_Cell::stringFromColumnIndex($colPos+2).$row4)
                        ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $colPos += 3;
                }
            }

        }

        $sheet->setCellValueByColumnAndRow($totalStartCol, $row4, "PO");
        $sheet->setCellValueByColumnAndRow($totalStartCol+1, $row4, "REAL");
        $sheet->setCellValueByColumnAndRow($totalStartCol+2, $row4, "OS");
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($totalStartCol).$row4.':'.PHPExcel_Cell::stringFromColumnIndex($totalEndCol).$row4)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($totalStartCol).$row4.':'.PHPExcel_Cell::stringFromColumnIndex($totalEndCol).$row4)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        // STYLE HEADER
        $headerStartRow = $currentRow;
        $headerEndRow = $currentRow + 3;
        
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$headerStartRow.':'.$lastColLetter.$headerEndRow)
            ->getFont()->setBold(true);
        
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).($currentRow+1).':'.$lastColLetter.($currentRow+3))
            ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
            ->getStartColor()->setRGB('D9B08C');
        
        $styleHeaderBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('rgb' => '000000')
                )
            )
        );
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$headerStartRow.':'.$lastColLetter.$headerEndRow)
            ->applyFromArray($styleHeaderBorder);

        // DATA - TAMPILKAN SEMUA CABANG SECARA SEJAJAR
        $dataRow = $currentRow + 4;
        
        if($noRegion){

            $regionData = array();

            foreach($dataByRegion as $rows){

                foreach($rows as $item){

                    $regionData[] = $item;

                }

            }

        }else{

            $regionData = isset($dataByRegion[$regionName])
                ? $dataByRegion[$regionName]
                : array();

        }
        
        
        $masterGroup = array();

        foreach($regionData as $item){

            $groupKey = $item['plant'].'|'.$item['ukuran'].'|'.$item['motif'].'|'.$item['warna'].'|'.$item['kwalitas'];

            if(!isset($masterGroup[$groupKey])){

                $masterGroup[$groupKey] = array(
                    'plant'     => $item['plant'],
                    'ukuran'    => $item['ukuran'],
                    'motif'     => $item['motif'],
                    'warna'     => $item['warna'],
                    'kwalitas'  => $item['kwalitas'],
                    'customers' => array()
                );
            }
        }

        $groupedData = $masterGroup;

        foreach($regionData as $val){

            if($val['tujuan'] != $tujuanName){
                continue;
            }

            $groupKey = $val['plant'].'|'.$val['ukuran'].'|'.$val['motif'].'|'.$val['warna'].'|'.$val['kwalitas'];

            if($noRegion){

                $custKey = "TOTAL";

            }else{

                $custKey =
                    $tujuanName.'|'.
                    $val['cabang'].'|'.
                    $val['customer'];

            }

            if(!isset($groupedData[$groupKey]['customers'][$custKey])){

                $groupedData[$groupKey]['customers'][$custKey] = array(
                    'po'       => 0,
                    'real'     => 0,
                    'out'      => 0,
                    'has_data' => false
                );
            }

            $groupedData[$groupKey]['customers'][$custKey]['po'] += $val['po'];
            $groupedData[$groupKey]['customers'][$custKey]['real'] += $val['real'];
            $groupedData[$groupKey]['customers'][$custKey]['out'] += $val['out'];
            $groupedData[$groupKey]['customers'][$custKey]['has_data'] = true;
        }

        ksort($groupedData);

        if(empty($groupedData)){

            $sheet->mergeCellsByColumnAndRow(
                $tujuanStartCol,
                $dataRow,
                $totalEndCol,
                $dataRow
            );

            $sheet->setCellValueByColumnAndRow(
                $tujuanStartCol,
                $dataRow,
                "TIDAK ADA DATA"
            );

            $sheet->getStyle(
                PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.
                PHPExcel_Cell::stringFromColumnIndex($totalEndCol).$dataRow
            )->getAlignment()->setHorizontal(
                PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            );

            $dataRow++;
        }
        
        $plantTotals = array();
        $lastPlant = null;
        $startRow = $dataRow;
        
        $grandCustomerTotals = array();
        $grandTotalPO = 0;
        $grandTotalReal = 0;
        $grandTotalOut = 0;
        $grandHasData = false;
        
        foreach($groupedData as $groupKey => $group){
            $plant = $group['plant'];
            
            if($lastPlant !== null && $lastPlant != $plant){
                $sheet->mergeCellsByColumnAndRow($tujuanStartCol, $dataRow, $tujuanStartCol+4, $dataRow);
                $sheet->setCellValueByColumnAndRow($tujuanStartCol, $dataRow, "SUBTOTAL ".$lastPlant);
                
                if(isset($plantTotals[$lastPlant]['customers'])){
                    foreach($plantTotals[$lastPlant]['customers'] as $custKey => $totals){
                        if(isset($colMap[$custKey])){
                            $col = $colMap[$custKey];
                            $sheet->setCellValueByColumnAndRow($col, $dataRow, ($totals['has_data'] || $totals['po'] > 0) ? $totals['po'] : '-');
                            $sheet->setCellValueByColumnAndRow($col+1, $dataRow, ($totals['has_data'] || $totals['real'] > 0) ? $totals['real'] : '-');
                            $sheet->setCellValueByColumnAndRow($col+2, $dataRow, ($totals['has_data'] || $totals['out'] > 0) ? $totals['out'] : '-');
                        }
                    }
                }
                
                $sheet->setCellValueByColumnAndRow($totalStartCol, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['po'] > 0) ? $plantTotals[$lastPlant]['po'] : '-');
                $sheet->setCellValueByColumnAndRow($totalStartCol+1, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['real'] > 0) ? $plantTotals[$lastPlant]['real'] : '-');
                $sheet->setCellValueByColumnAndRow($totalStartCol+2, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['out'] > 0) ? $plantTotals[$lastPlant]['out'] : '-');
                
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                    ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('92D050');
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                    ->getFont()->setBold(true);
                
                $styleSubtotalBorder = array(
                    'borders' => array(
                        'allborders' => array(
                            'style' => PHPExcel_Style_Border::BORDER_THIN,
                            'color' => array('rgb' => '000000')
                        )
                    )
                );
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                    ->applyFromArray($styleSubtotalBorder);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                    ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                    ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $dataRow++;
            }
            
            $lastPlant = $plant;
            
            if(!isset($plantTotals[$plant])){
                $plantTotals[$plant] = array(
                    'po' => 0,
                    'real' => 0,
                    'out' => 0,
                    'has_data' => false,
                    'customers' => array()
                );
            }
            
            $sheet->setCellValueByColumnAndRow($tujuanStartCol, $dataRow, $group['plant']);
            $sheet->setCellValueByColumnAndRow($tujuanStartCol+1, $dataRow, $group['ukuran']);
            $sheet->setCellValueByColumnAndRow($tujuanStartCol+2, $dataRow, $group['motif']);
            $sheet->setCellValueByColumnAndRow($tujuanStartCol+3, $dataRow, $group['warna']);
            $sheet->setCellValueByColumnAndRow($tujuanStartCol+4, $dataRow, $group['kwalitas']);
            
            $rowTotalPO = 0;
            $rowTotalReal = 0;
            $rowTotalOut = 0;
            $rowHasData = false;
            
            foreach($colMap as $custKey => $col){
                if(isset($group['customers'][$custKey])){
                    $po = $group['customers'][$custKey]['po'];
                    $real = $group['customers'][$custKey]['real'];
                    $out = $group['customers'][$custKey]['out'];
                    $hasData = $group['customers'][$custKey]['has_data'];
                    
                    $sheet->setCellValueByColumnAndRow($col, $dataRow, ($hasData || $po > 0) ? $po : '-');
                    $sheet->setCellValueByColumnAndRow($col+1, $dataRow, ($hasData || $real > 0) ? $real : '-');
                    $sheet->setCellValueByColumnAndRow($col+2, $dataRow, ($hasData || $out > 0) ? $out : '-');
                    
                    if($hasData || $po > 0 || $real > 0 || $out > 0){
                        $rowHasData = true;
                    }
                    
                    $rowTotalPO += $po;
                    $rowTotalReal += $real;
                    $rowTotalOut += $out;
                    
                    $plantTotals[$plant]['po'] += $po;
                    $plantTotals[$plant]['real'] += $real;
                    $plantTotals[$plant]['out'] += $out;
                    if($hasData || $po > 0 || $real > 0 || $out > 0){
                        $plantTotals[$plant]['has_data'] = true;
                    }
                    
                    if(!isset($plantTotals[$plant]['customers'][$custKey])){
                        $plantTotals[$plant]['customers'][$custKey] = array('po'=>0, 'real'=>0, 'out'=>0, 'has_data'=>false);
                    }
                    $plantTotals[$plant]['customers'][$custKey]['po'] += $po;
                    $plantTotals[$plant]['customers'][$custKey]['real'] += $real;
                    $plantTotals[$plant]['customers'][$custKey]['out'] += $out;
                    if($hasData || $po > 0 || $real > 0 || $out > 0){
                        $plantTotals[$plant]['customers'][$custKey]['has_data'] = true;
                    }
                    
                    if(!isset($grandCustomerTotals[$custKey])){
                        $grandCustomerTotals[$custKey] = array('po'=>0, 'real'=>0, 'out'=>0, 'has_data'=>false);
                    }
                    $grandCustomerTotals[$custKey]['po'] += $po;
                    $grandCustomerTotals[$custKey]['real'] += $real;
                    $grandCustomerTotals[$custKey]['out'] += $out;
                    if($hasData || $po > 0 || $real > 0 || $out > 0){
                        $grandCustomerTotals[$custKey]['has_data'] = true;
                        $grandHasData = true;
                    }
                    
                    $grandTotalPO += $po;
                    $grandTotalReal += $real;
                    $grandTotalOut += $out;
                } else {
                    $sheet->setCellValueByColumnAndRow($col, $dataRow, '-');
                    $sheet->setCellValueByColumnAndRow($col+1, $dataRow, '-');
                    $sheet->setCellValueByColumnAndRow($col+2, $dataRow, '-');
                }
            }
            
            $sheet->setCellValueByColumnAndRow($totalStartCol, $dataRow, ($rowHasData || $rowTotalPO > 0) ? $rowTotalPO : '-');
            $sheet->setCellValueByColumnAndRow($totalStartCol+1, $dataRow, ($rowHasData || $rowTotalReal > 0) ? $rowTotalReal : '-');
            $sheet->setCellValueByColumnAndRow($totalStartCol+2, $dataRow, ($rowHasData || $rowTotalOut > 0) ? $rowTotalOut : '-');
            
            $dataRow++;
        }
        
        if($lastPlant !== null){
            $sheet->mergeCellsByColumnAndRow($tujuanStartCol, $dataRow, $tujuanStartCol+4, $dataRow);
            $sheet->setCellValueByColumnAndRow($tujuanStartCol, $dataRow, "SUBTOTAL ".$lastPlant);
            
            if(isset($plantTotals[$lastPlant]['customers'])){
                foreach($plantTotals[$lastPlant]['customers'] as $custKey => $totals){
                    if(isset($colMap[$custKey])){
                        $col = $colMap[$custKey];
                        $sheet->setCellValueByColumnAndRow($col, $dataRow, ($totals['has_data'] || $totals['po'] > 0) ? $totals['po'] : '-');
                        $sheet->setCellValueByColumnAndRow($col+1, $dataRow, ($totals['has_data'] || $totals['real'] > 0) ? $totals['real'] : '-');
                        $sheet->setCellValueByColumnAndRow($col+2, $dataRow, ($totals['has_data'] || $totals['out'] > 0) ? $totals['out'] : '-');
                    }
                }
            }
            
            $sheet->setCellValueByColumnAndRow($totalStartCol, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['po'] > 0) ? $plantTotals[$lastPlant]['po'] : '-');
            $sheet->setCellValueByColumnAndRow($totalStartCol+1, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['real'] > 0) ? $plantTotals[$lastPlant]['real'] : '-');
            $sheet->setCellValueByColumnAndRow($totalStartCol+2, $dataRow, ($plantTotals[$lastPlant]['has_data'] || $plantTotals[$lastPlant]['out'] > 0) ? $plantTotals[$lastPlant]['out'] : '-');
            
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
                ->getStartColor()->setRGB('92D050');
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                ->getFont()->setBold(true);
            
            $styleSubtotalBorder = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                        'color' => array('rgb' => '000000')
                    )
                )
            );
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                ->applyFromArray($styleSubtotalBorder);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
                ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
            $dataRow++;
        }

        $sheet->mergeCellsByColumnAndRow($tujuanStartCol, $dataRow, $tujuanStartCol+4, $dataRow);
        $sheet->setCellValueByColumnAndRow($tujuanStartCol, $dataRow, "GRAND TOTAL ".strtoupper($tujuanName));

        foreach($grandCustomerTotals as $custKey => $tot){
            if(isset($colMap[$custKey])){
                $col = $colMap[$custKey];
                $sheet->setCellValueByColumnAndRow($col, $dataRow, ($tot['has_data'] || $tot['po'] > 0) ? $tot['po'] : '-');
                $sheet->setCellValueByColumnAndRow($col+1, $dataRow, ($tot['has_data'] || $tot['real'] > 0) ? $tot['real'] : '-');
                $sheet->setCellValueByColumnAndRow($col+2, $dataRow, ($tot['has_data'] || $tot['out'] > 0) ? $tot['out'] : '-');
            }
        }

        $sheet->setCellValueByColumnAndRow($totalStartCol, $dataRow, ($grandHasData || $grandTotalPO > 0) ? $grandTotalPO : '-');
        $sheet->setCellValueByColumnAndRow($totalStartCol+1, $dataRow, ($grandHasData || $grandTotalReal > 0) ? $grandTotalReal : '-');
        $sheet->setCellValueByColumnAndRow($totalStartCol+2, $dataRow, ($grandHasData || $grandTotalOut > 0) ? $grandTotalOut : '-');

        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
            ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFD966');
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
            ->getFont()->setBold(true);

        $styleGrandTotalBorder = array(
            'borders' => array(
                'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN,
                    'color' => array('rgb' => '000000')
                )
            )
        );
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
            ->applyFromArray($styleGrandTotalBorder);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
            ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$dataRow.':'.$lastColLetter.$dataRow)
            ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        $dataRow++;
        
        $grandTotalPerTujuan[$tujuanName] = array(
            'customers' => $grandCustomerTotals,
            'po' => $grandTotalPO,
            'real' => $grandTotalReal,
            'out' => $grandTotalOut,
            'has_data' => $grandHasData,
            'start_col' => $tujuanStartCol,
            'end_col' => $maxColForTujuan,
            'last_col_letter' => $lastColLetter,
            'colMap' => $colMap
        );
        
        if($dataRow > $startRow){
            $styleDataBorder = array(
                'borders' => array(
                    'allborders' => array(
                        'style' => PHPExcel_Style_Border::BORDER_THIN,
                        'color' => array('rgb' => '000000')
                    )
                )
            );
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$startRow.':'.$lastColLetter.($dataRow-1))
                ->applyFromArray($styleDataBorder);
            
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$startRow.':'.$lastColLetter.($dataRow-1))
                ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($tujuanStartCol).$startRow.':'.$lastColLetter.($dataRow-1))
                ->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
        }

        $sheet->getColumnDimensionByColumn($tujuanStartCol)->setWidth(12);
        $sheet->getColumnDimensionByColumn($tujuanStartCol + 1)->setWidth(12);
        $sheet->getColumnDimensionByColumn($tujuanStartCol + 2)->setWidth(12);
        $sheet->getColumnDimensionByColumn($tujuanStartCol + 3)->setWidth(12);
        $sheet->getColumnDimensionByColumn($tujuanStartCol + 4)->setWidth(12);
        
        $currentCol = $maxColForTujuan + 3;
    }
    
    // Hanya tampilkan GRAND TOTAL GUDANG + BLK jika kedua tujuan ada
    $hasGudang = isset($tujuans['GUDANG']);
    $hasBlk = isset($tujuans['BLK']);
    
    if($hasGudang && $hasBlk && $totalTujuan >= 2){
        
        $grandStartCol = $currentCol;
        $motifCols[] = $grandStartCol + 2;

        $row1 = $currentRow;
        $row2 = $currentRow + 1;
        $row3 = $currentRow + 2;
        $row4 = $currentRow + 3;

        $sheet->mergeCellsByColumnAndRow($grandStartCol,$row1,$grandStartCol+7,$row3);
        $sheet->setCellValueByColumnAndRow($grandStartCol,$row1,"GRAND TOTAL GUDANG + BLK");

        $sheet->getStyle(
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row3
        )->getAlignment()->setHorizontal(
            PHPExcel_Style_Alignment::HORIZONTAL_CENTER
        );

        $sheet->getStyle(
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row3
        )->getAlignment()->setVertical(
            PHPExcel_Style_Alignment::VERTICAL_CENTER
        );

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row1)
        ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row1)
        ->getFont()->setBold(true);

        $header = array(
            "PLANT",
            "UKURAN",
            "MOTIF",
            "WARNA",
            "KWALITAS",
            "PO",
            "REAL",
            "OS"
        );

        for($i=0;$i<8;$i++) {

            $sheet->setCellValueByColumnAndRow(
                $grandStartCol+$i,
                $row4,
                $header[$i]
            );

        }

        $sheet->getStyle(
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row4.':'.
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4
        )->getAlignment()->setHorizontal(
            PHPExcel_Style_Alignment::HORIZONTAL_CENTER
        );

        $sheet->getStyle(
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row4.':'.
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4
        )->getAlignment()->setVertical(
            PHPExcel_Style_Alignment::VERTICAL_CENTER
        );

        $sheet->getStyle(
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row4.':'.
            PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4
        )->getFont()->setBold(true);

        $dataRow = $currentRow + 4;

        $grandMerge = array();

        if($noRegion){

            $mergeSource = array();

            foreach($dataByRegion as $rows){

                foreach($rows as $item){

                    $mergeSource[] = $item;

                }

            }

        }else{

            $mergeSource = isset($dataByRegion[$regionName])
                ? $dataByRegion[$regionName]
                : array();

        }

        foreach($mergeSource as $item){

            $groupKey =
                $item['plant'].'|'.
                $item['ukuran'].'|'.
                $item['motif'].'|'.
                $item['warna'].'|'.
                $item['kwalitas'];

            if(!isset($grandMerge[$groupKey])){

                $grandMerge[$groupKey] = array(
                    'plant'  => $item['plant'],
                    'ukuran' => $item['ukuran'],
                    'motif'  => $item['motif'],
                    'warna'  => $item['warna'],
                    'kwalitas'  => $item['kwalitas'],
                    'po'     => 0,
                    'real'   => 0,
                    'out'    => 0
                );

            }

            $grandMerge[$groupKey]['po']   += $item['po'];
            $grandMerge[$groupKey]['real'] += $item['real'];
            $grandMerge[$groupKey]['out']  += $item['out'];

        }

        ksort($grandMerge);

        if(empty($grandMerge)){

            $sheet->mergeCellsByColumnAndRow(
                $grandStartCol,
                $dataRow,
                $grandStartCol + 7,
                $dataRow
            );

            $sheet->setCellValueByColumnAndRow(
                $grandStartCol,
                $dataRow,
                "TIDAK ADA DATA"
            );

            $sheet->getStyle(
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
            )->getAlignment()->setHorizontal(
                PHPExcel_Style_Alignment::HORIZONTAL_CENTER
            );

            $sheet->getStyle(
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
            )->getAlignment()->setVertical(
                PHPExcel_Style_Alignment::VERTICAL_CENTER
            );

            $dataRow++;

        }

        $lastPlant = "";

        $subtotalPO = 0;
        $subtotalReal = 0;
        $subtotalOS = 0;

        $grandPO = 0;
        $grandReal = 0;
        $grandOS = 0;

        foreach($grandMerge as $row) {

            if($lastPlant != "" && $lastPlant != $row['plant']){

                $sheet->mergeCellsByColumnAndRow(
                    $grandStartCol,
                    $dataRow,
                    $grandStartCol+4,
                    $dataRow
                );

                $sheet->setCellValueByColumnAndRow(
                    $grandStartCol,
                    $dataRow,
                    "SUBTOTAL ".$lastPlant
                );

                $sheet->setCellValueByColumnAndRow($grandStartCol+5,$dataRow,$subtotalPO);
                $sheet->setCellValueByColumnAndRow($grandStartCol+6,$dataRow,$subtotalReal);
                $sheet->setCellValueByColumnAndRow($grandStartCol+7,$dataRow,$subtotalOS);

                $sheet->getStyle(
                    PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                    PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
                )
                ->getFill()
                ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
                ->getStartColor()
                ->setRGB('92D050');

                $sheet->getStyle(
                    PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                    PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
                )->getFont()->setBold(true);

                $dataRow++;

                $subtotalPO = 0;
                $subtotalReal = 0;
                $subtotalOS = 0;

            }

            $lastPlant = $row['plant'];

            $sheet->setCellValueByColumnAndRow($grandStartCol,$dataRow,$row['plant']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+1,$dataRow,$row['ukuran']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+2,$dataRow,$row['motif']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+3,$dataRow,$row['warna']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+4,$dataRow,$row['kwalitas']);

            $sheet->setCellValueByColumnAndRow($grandStartCol+5,$dataRow,$row['po']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+6,$dataRow,$row['real']);
            $sheet->setCellValueByColumnAndRow($grandStartCol+7,$dataRow,$row['out']);

            $subtotalPO += $row['po'];
            $subtotalReal += $row['real'];
            $subtotalOS += $row['out'];

            $grandPO += $row['po'];
            $grandReal += $row['real'];
            $grandOS += $row['out'];

            $dataRow++;

        }

        if($lastPlant!="") {

            $sheet->mergeCellsByColumnAndRow(
                $grandStartCol,
                $dataRow,
                $grandStartCol+4,
                $dataRow
            );

            $sheet->setCellValueByColumnAndRow(
                $grandStartCol,
                $dataRow,
                "SUBTOTAL ".$lastPlant
            );

            $sheet->setCellValueByColumnAndRow($grandStartCol+5,$dataRow,$subtotalPO);
            $sheet->setCellValueByColumnAndRow($grandStartCol+6,$dataRow,$subtotalReal);
            $sheet->setCellValueByColumnAndRow($grandStartCol+7,$dataRow,$subtotalOS);

            $sheet->getStyle(
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
            )
            ->getFill()
            ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
            ->getStartColor()
            ->setRGB('92D050');

            $sheet->getStyle(
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
                PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow
            )->getFont()->setBold(true);

            $dataRow++;
        }

        $sheet->mergeCellsByColumnAndRow(
            $grandStartCol,
            $dataRow,
            $grandStartCol+4,
            $dataRow
        );

        $sheet->setCellValueByColumnAndRow(
            $grandStartCol,
            $dataRow,
            "GRAND TOTAL GUDANG + BLK"
        );

        $sheet->setCellValueByColumnAndRow(
            $grandStartCol+5,
            $dataRow,
            empty($grandMerge) ? '-' : $grandPO
        );

        $sheet->setCellValueByColumnAndRow(
            $grandStartCol+6,
            $dataRow,
            empty($grandMerge) ? '-' : $grandReal
        );

        $sheet->setCellValueByColumnAndRow(
            $grandStartCol+7,
            $dataRow,
            empty($grandMerge) ? '-' : $grandOS
        );
        
        $styleBorder = array(
            'borders'=>array(
                'allborders'=>array(
                    'style'=>PHPExcel_Style_Border::BORDER_THIN,
                    'color'=>array('rgb'=>'000000')
                )
            )
        );

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4)
        ->applyFromArray($styleBorder);

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4)
        ->getFill()
        ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
        ->getStartColor()
        ->setRGB('D9B08C');

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$row1.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$row4)
        ->getFont()->setBold(true);

        
        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).($currentRow+4).':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow)
        ->applyFromArray($styleBorder);

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).($currentRow+4).':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow)
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).($currentRow+4).':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow)
        ->getAlignment()
        ->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);

        
        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow)
        ->getFill()
        ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
        ->getStartColor()
        ->setRGB('FFD966');

        $sheet->getStyle(
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol).$dataRow.':'.
        PHPExcel_Cell::stringFromColumnIndex($grandStartCol+7).$dataRow)
        ->getFont()->setBold(true);

        
        $sheet->getColumnDimensionByColumn($grandStartCol)->setWidth(12);
        $sheet->getColumnDimensionByColumn($grandStartCol+1)->setWidth(12);
        $sheet->getColumnDimensionByColumn($grandStartCol+2)->setWidth(12);
        $sheet->getColumnDimensionByColumn($grandStartCol+3)->setWidth(12);
        $sheet->getColumnDimensionByColumn($grandStartCol+4)->setWidth(12);

        $sheet->getColumnDimensionByColumn($grandStartCol+5)->setAutoSize(true);
        $sheet->getColumnDimensionByColumn($grandStartCol+6)->setAutoSize(true);
        $sheet->getColumnDimensionByColumn($grandStartCol+7)->setAutoSize(true);

        $currentCol = $grandStartCol + 10;
    }
}

// Format seluruh angka menjadi 1.000
for ($i = 0; $i < $objPHPExcel->getSheetCount(); $i++) {

    $sheet = $objPHPExcel->getSheet($i);

    $highestRow = $sheet->getHighestRow();
    $highestColumn = PHPExcel_Cell::columnIndexFromString($sheet->getHighestColumn());

    for ($col = 0; $col < $highestColumn; $col++) {
        for ($row = 5; $row <= $highestRow; $row++) {

            $cell = $sheet->getCellByColumnAndRow($col, $row);

            if (is_numeric($cell->getValue())) {

                // Lewati kolom MOTIF -> paksa jadi text agar tidak diformat ribuan
                if (in_array($col, $motifCols)) {
                    $sheet->setCellValueExplicitByColumnAndRow(
                        $col, $row,
                        (string)$cell->getValue(),
                        PHPExcel_Cell_DataType::TYPE_STRING
                    );
                    continue;
                }

                $sheet->getStyleByColumnAndRow($col, $row)
                      ->getNumberFormat()
                      ->setFormatCode('#,##0');

                // Tandai merah untuk angka minus (data, subtotal, maupun grand total)
                if ((float)$cell->getValue() < 0) {
                    $sheet->getStyleByColumnAndRow($col, $row)
                          ->getFont()
                          ->setBold(true)
                          ->getColor()
                          ->setRGB('FF0000');
                }
            }

        }
    }
}

$objPHPExcel->setActiveSheetIndex(0);

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Report_Outstanding_All_Customer.xlsx"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
?>