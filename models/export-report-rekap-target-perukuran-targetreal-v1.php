<?php
require_once "../Classes/PHPExcel.php";
include "../config.php";
include "../fungsi.php";

$kode = $_GET["kode"];
$bln = $_GET["bln"];
$thn = $_GET["thn"];

$satuan = isset($_GET['satuan']) ? $_GET['satuan'] : 'Dus';
$brand = isset($_GET['brand']) ? $_GET['brand'] : [];

$brandQuery = $brand;

if (in_array('all', $brandQuery) || empty($brandQuery)) {
    $whereBrandB = "";
    $whereBrandC = "";
} else {
    $brandQuery = array_map(function($v) use ($con){
        return "'" . mysqli_real_escape_string($con, $v) . "'";
    }, $brandQuery);

    $brandIn = implode(",", $brandQuery);

    $whereBrandB = " AND b.kategori IN ($brandIn) ";
    $whereBrandC = " AND c.kategori IN ($brandIn) ";
}

if ($satuan == 'Dus') {
    $sqlSatuan = "b.total";
} else {
    $sqlSatuan = "b.total_meter";
}

// Konversi bulan ke angka
// $bulan_konversi = array_search($bln, [
//     1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
//     'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
// ]);
// $bln_angka = $bulan_konversi ?: 0;

$bulan = [
    'Januari'  => 1,
    'Februari' => 2,
    'Maret'    => 3,
    'April'    => 4,
    'Mei'      => 5,
    'Juni'     => 6,
    'Juli'     => 7,
    'Agustus'  => 8,
    'September'=> 9,
    'Oktober'  => 10,
    'November' => 11,
    'Desember' => 12
];

$bln_angka = isset($bulan[$bln]) ? $bulan[$bln] : 0;

// Ambil user
$q_forecast = mysqli_query($con, "SELECT user_created FROM tbl_forecast WHERE id_forecast = '$kode'");
$d_forecast = mysqli_fetch_assoc($q_forecast);
$user = $d_forecast['user_created'];

// Ambil region
$q_region_blk = mysqli_query($con, "SELECT c.`kode_region` FROM tbl_po_detail a LEFT JOIN tbl_customer b ON a.`id_customer` = b.`id_customer` LEFT JOIN tbl_cabang c ON b.`kode_cabang` = c.`kode_cabang` WHERE a.id_forecast = '$kode' AND a.user_created = '$user' AND a.tujuan = 'BLK' AND a.bln_po = '$bln' AND a.thn_po = '$thn' GROUP BY c.`kode_region`");

$regions = [];
while ($qr = mysqli_fetch_assoc($q_region_blk)) {
    if ($qr['kode_region'] !== null && $qr['kode_region'] !== '') {
        $regions[] = "'" . mysqli_real_escape_string($con, $qr['kode_region']) . "'";
    }
}
$region_in = $regions ? implode(',', $regions) : "''";

// Ambil cabang
$cabang = [];
$q_cabang = mysqli_query($con, "SELECT DISTINCT c.kode_cabang, c.nama_cabang FROM tbl_cabang c INNER JOIN (
    SELECT daerah
    FROM tbl_po_detail
    WHERE id_forecast = '$kode'
    AND user_created = '$user'
    AND tujuan = 'GUDANG'
    AND bln_po = '$bln'
    AND thn_po = '$thn'

    UNION ALL

    SELECT b.kode_cabang AS daerah
    FROM tbl_target a
    LEFT JOIN tbl_cabang b ON a.`nm_cabang` = b.nama_cabang
    WHERE a.bulan = '$bln_angka'
    AND a.tahun = '$thn'
    AND a.tujuan = 'GUDANG'
    AND b.`kode_region` IN ($region_in)
    GROUP BY b.kode_cabang
) x ON c.kode_cabang = x.daerah 
ORDER BY c.nama_cabang ASC");
while($r = mysqli_fetch_assoc($q_cabang)) {
    $cabang[] = $r;
}

$cabang_blk = [];
$q_cabang_blk = mysqli_query($con, "SELECT DISTINCT c.kode_cabang, c.nama_cabang FROM tbl_cabang c INNER JOIN (
    SELECT daerah
    FROM tbl_po_detail
    WHERE id_forecast = '$kode'
    AND user_created = '$user'
    AND tujuan = 'BLK'
    AND bln_po = '$bln'
    AND thn_po = '$thn'

    UNION ALL

    SELECT b.kode_cabang AS daerah
    FROM tbl_target_blk a
    LEFT JOIN tbl_customer b ON a.`id_customer` = b.id_customer
    LEFT JOIN tbl_cabang c ON b.`kode_cabang` = c.`kode_cabang`
    WHERE a.bulan = '$bln_angka'
    AND a.tahun = '$thn'
    AND a.tujuan = 'BLK'
    AND c.`kode_region` IN ($region_in)
    GROUP BY b.kode_cabang
) x ON c.kode_cabang = x.daerah 
ORDER BY c.nama_cabang ASC");
while($rr = mysqli_fetch_assoc($q_cabang_blk)) {
    $cabang_blk[] = $rr;
}

$cabang_all = [];
$q_cabang_all = mysqli_query($con, "SELECT DISTINCT c.kode_cabang, c.nama_cabang FROM tbl_cabang c INNER JOIN (
    SELECT daerah
    FROM tbl_po_detail
    WHERE id_forecast = '$kode'
    AND user_created = '$user'
    AND tujuan = 'GUDANG'
    AND bln_po = '$bln'
    AND thn_po = '$thn'

    UNION ALL

    SELECT daerah
    FROM tbl_po_detail
    WHERE id_forecast = '$kode'
    AND user_created = '$user'
    AND tujuan = 'BLK'
    AND bln_po = '$bln'
    AND thn_po = '$thn'

    UNION ALL

    SELECT b.kode_cabang AS daerah
    FROM tbl_target a
    LEFT JOIN tbl_cabang b ON a.`nm_cabang` = b.nama_cabang
    WHERE a.bulan = '$bln_angka'
    AND a.tahun = '$thn'
    AND a.tujuan = 'GUDANG'
    AND b.`kode_region` IN ($region_in)
    GROUP BY b.kode_cabang

    UNION ALL

    SELECT b.kode_cabang AS daerah
    FROM tbl_target_blk a
    LEFT JOIN tbl_customer b ON a.`id_customer` = b.id_customer
    LEFT JOIN tbl_cabang c ON b.`kode_cabang` = c.`kode_cabang`
    WHERE a.bulan = '$bln_angka'
    AND a.tahun = '$thn'
    AND a.tujuan = 'BLK'
    AND c.`kode_region` IN ($region_in)
    GROUP BY b.kode_cabang
) x ON c.kode_cabang = x.daerah 
ORDER BY c.nama_cabang ASC");
while($rrr = mysqli_fetch_assoc($q_cabang_all)) {
    $cabang_all[] = $rrr;
}

// Setup PHPExcel
$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle("Update Target vs Real");

$row_info = 1;
// Bulan
$sheet->setCellValue("A$row_info", "Bulan");
$sheet->setCellValue("B$row_info", ": " . ucwords($bln));
$row_info++;

// Tahun
$sheet->setCellValue("A$row_info", "Tahun");
$sheet->setCellValue("B$row_info", ": $thn");
$row_info++;

// User
$sheet->setCellValue("A$row_info", "User");
$sheet->setCellValue("B$row_info", ": " . ucwords($user));
$row_info++;

// Satuan
$sheet->setCellValue("A$row_info", "Satuan");
$sheet->setCellValue("B$row_info", ": " . ucwords($satuan));
$row_info++;

if (empty($brand) || in_array('all', $brand)) {
    $brandText = "Semua Brand";
} else {
    $brandText = implode(", ", array_map("ucwords", $brand));
}

// Brand
$sheet->setCellValue("A$row_info", "Brand");
$sheet->setCellValue("B$row_info", ": " . $brandText);
$row_info++;

$startRow = 7;

// Judul
$total_col = 1 + count($cabang) * 3 + 3;
$last_col_letter = PHPExcel_Cell::stringFromColumnIndex($total_col - 1);

$sheet->mergeCells("A{$startRow}:{$last_col_letter}{$startRow}");
$sheet->setCellValue("A{$startRow}", "UPDATE Target vs Realisasi GUDANG " . strtoupper($bln) . " $thn");

$sheet->mergeCells("A".($startRow+1).":{$last_col_letter}".($startRow+1));
$sheet->setCellValue("A".($startRow+1), "PER TGL " . date("d M Y"));

$sheet->getStyle("A{$startRow}:A".($startRow+1))
      ->getFont()->setBold(true)->setSize(14);

$sheet->getStyle("A{$startRow}:A".($startRow+1))
      ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

// Header
$row = $startRow + 3;
$headerRow = $row;
$col = 0;
$sheet->setCellValueByColumnAndRow($col++, $row, "SIZE");
foreach ($cabang as $cb) {
    $sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
    $sheet->setCellValueByColumnAndRow($col, $row, strtoupper($cb['nama_cabang']));
    $col += 3;
}
$sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
$sheet->setCellValueByColumnAndRow($col, $row, "TOTAL");

// Subheader
$row++;
$col = 1;
foreach ($cabang as $cb) {
    $sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
    $sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
    $sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");
}
$sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
$sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
$sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");

// Styling header
$styleHeader = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'd9ead3']],
    'borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]
];
$sheet->getStyle("A{$headerRow}:{$last_col_letter}".($headerRow+1))
      ->applyFromArray($styleHeader);

// Ambil ukuran dari tbl_target (bukan dari tbl_po_transaksi_detail)
$q_ukuran = mysqli_query($con, "SELECT ukuran FROM (
    SELECT DISTINCT b.ukuran AS ukuran 
    FROM tbl_po_detail a 
    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
    WHERE a.id_forecast = '$kode' 
    AND a.bln_po = '$bln' 
    AND a.thn_po = '$thn'
    AND a.tujuan = 'GUDANG'
    $whereBrandC

    UNION ALL 

    SELECT DISTINCT a.nama_ukuran AS ukuran 
    FROM tbl_target a
    LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
    WHERE a.bulan = '$bln_angka' 
    AND a.tahun = '$thn'
    AND a.tujuan = 'GUDANG'
    $whereBrandB
    ) X
    WHERE ukuran IS NOT NULL
    GROUP BY ukuran
    ORDER BY ukuran ASC");

$row++;
$start_data_row = $row;

while ($u = mysqli_fetch_array($q_ukuran)) {
    $col = 0;
    $ukuran = strtoupper($u['ukuran']);
    $sheet->setCellValueByColumnAndRow($col++, $row, $ukuran);

    $total_real = 0;
    $total_target = 0;

    foreach ($cabang as $cb) {
        $kode_cb = $cb['kode_cabang'];
        $nama_cb = $cb['nama_cabang'];

        $q_real = mysqli_query($con, "SELECT ROUND(IFNULL(SUM($sqlSatuan),0)) AS realisasi FROM tbl_po_detail a 
            LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
            WHERE a.daerah = '$kode_cb' AND a.user_created = '$user'
            AND a.id_forecast = '$kode' AND a.bln_po = '$bln' AND a.thn_po = '$thn' 
            AND a.tujuan = 'GUDANG' AND b.ukuran = '$ukuran'");
        $real = (int)mysqli_fetch_assoc($q_real)['realisasi'];

        $q_target = mysqli_query($con, "SELECT ROUND(IFNULL(SUM(qty),0)) AS target FROM tbl_target 
            WHERE nm_cabang = '$nama_cb' AND bulan = '$bln_angka' AND tahun = '$thn' 
            AND nama_ukuran = '$ukuran' AND tujuan = 'GUDANG'");
        $target = (int)mysqli_fetch_assoc($q_target)['target'];

        $selisih = $real - $target;

        $sheet->setCellValueByColumnAndRow($col++, $row, $target ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $real ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $selisih ?: "-");

        $total_real += $real;
        $total_target += $target;
    }

    $total_selisih = $total_target - $total_real;
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_target ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_real ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_selisih ?: "-");

    $row++;
}

// Baris TOTAL
$sheet->setCellValue("A$row", "TOTAL");
$sheet->getStyle("A$row:$last_col_letter$row")->getFont()->setBold(true);
$sheet->getStyle("A$row:$last_col_letter$row")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
      ->getStartColor()->setRGB('cfe2f3');

// Isi SUM ke semua kolom angka dari baris data
$end_data_row = $row - 1;

for ($colIndex = 1; $colIndex < $total_col; $colIndex++) {
    $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
    $sheet->setCellValue("$colLetter$row", "=SUM($colLetter$start_data_row:$colLetter$end_data_row)");
    $sheet->getStyle("$colLetter$row")->getFont()->setBold(true);
    $sheet->getStyle("$colLetter$row")->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setRGB('cfe2f3');
    $sheet->getStyle("$colLetter$row")->getBorders()->getAllBorders()->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
}

$last_row_gudang = $row;
$row_blk = $last_row_gudang + 3;

// Format angka ribuan
$sheet->getStyle("B$start_data_row:$last_col_letter$row")->getNumberFormat()
    ->setFormatCode('#,##0;(#,##0);-');

// Border semua tabel
$sheet->getStyle("A{$headerRow}:{$last_col_letter}{$row}")->getBorders()->getAllBorders()
    ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);


    
    

// TABEL REALISASI BLK

$total_col_blk = 1 + count($cabang_blk) * 3 + 3;
$last_col_letter = PHPExcel_Cell::stringFromColumnIndex($total_col_blk - 1);
$row = $row_blk;

$sheet->mergeCells("A$row:$last_col_letter$row");
$sheet->setCellValue("A$row", "UPDATE Target vs Realisasi BLK " . strtoupper($bln) . " $thn");

$row++;

$sheet->mergeCells("A$row:$last_col_letter$row");
$sheet->setCellValue("A$row", "PER TGL " . date("d M Y"));

$sheet->getStyle("A" . ($row - 1) . ":A$row")
      ->getFont()->setBold(true)->setSize(14);

$sheet->getStyle("A" . ($row - 1) . ":A$row")
      ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


// HEADER
$row += 2;
$header_start_row = $row;

$col = 0;
$sheet->setCellValueByColumnAndRow($col++, $row, "SIZE");

foreach ($cabang_blk as $cb_blk) {
    $sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
    $sheet->setCellValueByColumnAndRow($col, $row, strtoupper($cb_blk['nama_cabang']));
    $col += 3;
}

$sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
$sheet->setCellValueByColumnAndRow($col, $row, "TOTAL");

// SUB HEADER
$row++;
$col = 1;

foreach ($cabang_blk as $cb_blk) {
    $sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
    $sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
    $sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");
}

$sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
$sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
$sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");

// STYLE HEADER
$sheet->getStyle("A{$header_start_row}:{$last_col_letter}{$row}")
      ->applyFromArray($styleHeader);

// DATA UKURAN BLK
$row++;
$start_data_row_blk = $row;

$q_ukuran_blk = mysqli_query($con, "SELECT ukuran FROM (
    SELECT DISTINCT b.ukuran AS ukuran 
    FROM tbl_po_detail a 
    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
    WHERE a.id_forecast = '$kode' 
    AND a.bln_po = '$bln' 
    AND a.thn_po = '$thn'
    AND a.tujuan = 'BLK'
    $whereBrandC

    UNION ALL 

    SELECT DISTINCT a.nama_ukuran AS ukuran 
    FROM tbl_target_blk a
    LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
    WHERE a.bulan = '$bln_angka' 
    AND a.tahun = '$thn'
    AND a.tujuan = 'BLK'
    $whereBrandB
    ) X
    WHERE ukuran IS NOT NULL
    GROUP BY ukuran
    ORDER BY ukuran ASC");

while ($uu = mysqli_fetch_array($q_ukuran_blk)) {

    $col = 0;
    $ukuran = strtoupper($uu['ukuran']);

    $sheet->setCellValueByColumnAndRow($col++, $row, $ukuran);

    $total_target_blk = 0;
    $total_realisasi_blk = 0;

    foreach ($cabang_blk as $cb_blk) {

        $kode_cb_blk = $cb_blk['kode_cabang'];
        $nama_cb_blk = $cb_blk['nama_cabang'];

        // QUERY TARGET BLK
        $q_target_blk = mysqli_query($con, "SELECT IFNULL(SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)), 0) AS target_blk
        FROM tbl_target_blk a
        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
        WHERE a.bulan = '$bln_angka'
        AND a.tahun = '$thn'
        AND c.nama_cabang = '$nama_cb_blk'
        AND a.nama_ukuran = '$ukuran'
        AND a.tujuan = 'BLK'");

        $target_blk = (int) mysqli_fetch_assoc($q_target_blk)['target_blk'];

        // QUERY REALISASI BLK
        $q_realisasi_blk = mysqli_query($con, "SELECT ROUND(IFNULL(SUM($sqlSatuan),0)) AS realisasi_blk 
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.daerah = '$kode_cb_blk' 
        AND a.user_created = '$user'
        AND a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.tujuan = 'BLK' 
        AND b.ukuran = '$ukuran'");

        $realisasi_blk = (int) mysqli_fetch_assoc($q_realisasi_blk)['realisasi_blk'];

        $selisih_blk = $target_blk - $realisasi_blk;

        $sheet->setCellValueByColumnAndRow($col++, $row, $target_blk ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $realisasi_blk ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $selisih_blk ?: "-");

        $total_target_blk += $target_blk;
        $total_realisasi_blk += $realisasi_blk;
    }

    $total_selisih_blk = $total_target_blk - $total_realisasi_blk;

    $sheet->setCellValueByColumnAndRow($col++, $row, $total_target_blk ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_realisasi_blk ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_selisih_blk ?: "-");

    $row++;
}

// TOTAL BLK
$sheet->setCellValue("A$row", "TOTAL");

$sheet->getStyle("A$row:$last_col_letter$row")
      ->getFont()->setBold(true);

$sheet->getStyle("A$row:$last_col_letter$row")
      ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
      ->getStartColor()->setRGB('cfe2f3');

$end_data_row_blk = $row - 1;

for ($colIndex = 1; $colIndex < $total_col_blk; $colIndex++) {

    $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);

    $sheet->setCellValue(
        "$colLetter$row",
        "=SUM($colLetter$start_data_row_blk:$colLetter$end_data_row_blk)"
    );

    $sheet->getStyle("$colLetter$row")
          ->getFont()->setBold(true);

    $sheet->getStyle("$colLetter$row")
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setRGB('cfe2f3');

    $sheet->getStyle("$colLetter$row")
          ->getBorders()->getAllBorders()
          ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
}

$last_row_blk = $row;
$row_all = $last_row_blk + 3;


// FORMAT ANGKA & BORDER


$sheet->getStyle("B{$start_data_row_blk}:{$last_col_letter}{$row}")
      ->getNumberFormat()
      ->setFormatCode('#,##0;(#,##0);-');

$sheet->getStyle("A{$header_start_row}:{$last_col_letter}{$row}")
      ->getBorders()
      ->getAllBorders()
      ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);




// TABEL REALISASI ALL

$total_col_all = 1 + count($cabang_all) * 3 + 3;
$last_col_letter = PHPExcel_Cell::stringFromColumnIndex($total_col_all - 1);
$row = $row_all;

$sheet->mergeCells("A$row:$last_col_letter$row");
$sheet->setCellValue("A$row", "UPDATE Target vs Realisasi ALL " . strtoupper($bln) . " $thn");

$row++;

$sheet->mergeCells("A$row:$last_col_letter$row");
$sheet->setCellValue("A$row", "PER TGL " . date("d M Y"));

$sheet->getStyle("A" . ($row - 1) . ":A$row")
      ->getFont()->setBold(true)->setSize(14);

$sheet->getStyle("A" . ($row - 1) . ":A$row")
      ->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);


// HEADER
$row += 2;
$header_start_row = $row;

$col = 0;
$sheet->setCellValueByColumnAndRow($col++, $row, "SIZE");

foreach ($cabang_all as $cb_all) {
    $sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
    $sheet->setCellValueByColumnAndRow($col, $row, strtoupper($cb_all['nama_cabang']));
    $col += 3;
}

$sheet->mergeCellsByColumnAndRow($col, $row, $col + 2, $row);
$sheet->setCellValueByColumnAndRow($col, $row, "TOTAL");

// SUB HEADER
$row++;
$col = 1;

foreach ($cabang_all as $cb_all) {
    $sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
    $sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
    $sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");
}

$sheet->setCellValueByColumnAndRow($col++, $row, "TARGET");
$sheet->setCellValueByColumnAndRow($col++, $row, "REAL");
$sheet->setCellValueByColumnAndRow($col++, $row, "SELISIH");

$last_col_letter = PHPExcel_Cell::stringFromColumnIndex($col - 1);

// STYLE HEADER
$sheet->getStyle("A{$header_start_row}:{$last_col_letter}{$row}")
      ->applyFromArray($styleHeader);

// DATA UKURAN ALL
$row++;
$start_data_row_all = $row;

$q_ukuran_all = mysqli_query($con, "SELECT ukuran FROM (
    SELECT DISTINCT b.ukuran AS ukuran 
    FROM tbl_po_detail a 
    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
    WHERE a.id_forecast = '$kode' 
    AND a.bln_po = '$bln' 
    AND a.thn_po = '$thn'
    $whereBrandC

    UNION ALL 

    SELECT DISTINCT a.nama_ukuran AS ukuran 
    FROM tbl_target a
    LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
    WHERE a.bulan = '$bln_angka' 
    AND a.tahun = '$thn'
    $whereBrandB
    AND a.nama_ukuran IS NOT NULL

    UNION ALL

    SELECT DISTINCT a.nama_ukuran AS ukuran 
    FROM tbl_target_blk a
    LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
    WHERE a.bulan = '$bln_angka' 
    AND a.tahun = '$thn'
    $whereBrandB
    ) X
    WHERE ukuran IS NOT NULL
    GROUP BY ukuran
    ORDER BY ukuran ASC");

while ($uuu = mysqli_fetch_array($q_ukuran_all)) {

    $col = 0;
    $ukuran = strtoupper($uuu['ukuran']);

    $sheet->setCellValueByColumnAndRow($col++, $row, $ukuran);

    $total_target_all = 0;
    $total_realisasi_all = 0;

    foreach ($cabang_all as $cb_all) {

        $kode_cb_all = $cb_all['kode_cabang'];
        $nama_cb_all = $cb_all['nama_cabang'];

        // QUERY TARGET ALL
        $q_target_all = mysqli_query($con, "SELECT SUM(target) AS target_all FROM (
        SELECT ROUND(IFNULL(SUM(qty), 0)) AS target 
        FROM tbl_target 
        WHERE nm_cabang = '$nama_cb_all' 
        AND bulan = '$bln_angka' 
        AND tahun = '$thn' 
        AND nama_ukuran = '$ukuran' 
        AND tujuan = 'GUDANG'

        UNION ALL

        SELECT IFNULL(SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)), 0) AS target
        FROM tbl_target_blk a
        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
        WHERE a.bulan = '$bln_angka'
        AND a.tahun = '$thn'
        AND c.nama_cabang = '$nama_cb_all'
        AND a.nama_ukuran = '$ukuran'
        AND a.tujuan = 'BLK'
        ) AS X");

        $target_all = (int) mysqli_fetch_assoc($q_target_all)['target_all'];

        // QUERY REALISASI ALL
        $q_realisasi_all = mysqli_query($con, "SELECT SUM(realisasi) AS realisasi_all FROM (
        SELECT ROUND(IFNULL(SUM($sqlSatuan),0)) AS realisasi 
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.daerah = '$kode_cb_all' 
        AND a.user_created = '$user'
        AND a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.tujuan = 'GUDANG' 
        AND b.ukuran = '$ukuran'

        UNION ALL

        SELECT ROUND(IFNULL(SUM($sqlSatuan),0)) AS realisasi 
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
        WHERE a.daerah = '$kode_cb_all' 
        AND a.user_created = '$user'
        AND a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.tujuan = 'BLK' 
        AND b.ukuran = '$ukuran'
        ) AS X");

        $realisasi_all = (int) mysqli_fetch_assoc($q_realisasi_all)['realisasi_all'];

        $selisih_all = $target_all - $realisasi_all;

        $sheet->setCellValueByColumnAndRow($col++, $row, $target_all ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $realisasi_all ?: "-");
        $sheet->setCellValueByColumnAndRow($col++, $row, $selisih_all ?: "-");

        $total_target_all += $target_all;
        $total_realisasi_all += $realisasi_all;
    }

    $total_selisih_all = $total_target_all - $total_realisasi_all;

    $sheet->setCellValueByColumnAndRow($col++, $row, $total_target_all ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_realisasi_all ?: "-");
    $sheet->setCellValueByColumnAndRow($col++, $row, $total_selisih_all ?: "-");

    $row++;
}

// TOTAL ALL
$sheet->setCellValue("A$row", "TOTAL");

$sheet->getStyle("A$row:$last_col_letter$row")
      ->getFont()->setBold(true);

$sheet->getStyle("A$row:$last_col_letter$row")
      ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
      ->getStartColor()->setRGB('cfe2f3');

$end_data_row_all = $row - 1;

for ($colIndex = 1; $colIndex < $total_col_all; $colIndex++) {

    $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);

    $sheet->setCellValue(
        "$colLetter$row",
        "=SUM($colLetter$start_data_row_all:$colLetter$end_data_row_all)"
    );

    $sheet->getStyle("$colLetter$row")
          ->getFont()->setBold(true);

    $sheet->getStyle("$colLetter$row")
          ->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
          ->getStartColor()->setRGB('cfe2f3');

    $sheet->getStyle("$colLetter$row")
          ->getBorders()->getAllBorders()
          ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
}


// FORMAT ANGKA & BORDER


$sheet->getStyle("B{$start_data_row_blk}:{$last_col_letter}{$row}")
      ->getNumberFormat()
      ->setFormatCode('#,##0;(#,##0);-');

$sheet->getStyle("A{$header_start_row}:{$last_col_letter}{$row}")
      ->getBorders()
      ->getAllBorders()
      ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);
    
// Output Excel
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=Update_TargetvsReal_Gudang_$bln_$thn.xls");
header("Cache-Control: max-age=0");

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel5');
$objWriter->save('php://output');
exit;
?>