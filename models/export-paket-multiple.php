<?php
include "../config.php";
include "../fungsi.php";
require_once "../Classes/PHPExcel.php";

// terima banyak id: ?ids=1,2,3
$ids_raw = isset($_GET['ids']) ? $_GET['ids'] : '';
$ids = array_filter(array_map('trim', explode(',', $ids_raw)), 'strlen');

$anakMap = array();
if (isset($_GET['anak'])) {
    $anakMap = json_decode($_GET['anak'], true);
    if (!is_array($anakMap)) $anakMap = array();
}

if (empty($ids)) {
    die('Tidak ada id paket.');
}

$objPHPExcel = new PHPExcel();
$objPHPExcel->removeSheetByIndex(0); // hapus sheet default, akan dibuat per customer

// ===== Style global =====
$borderAll = ['borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]];

$headerStyle = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => '96df8f']]
] + $borderAll;

$totalStyle = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => '96df8f']]
] + $borderAll;

$dataStyle   = $borderAll;
$centerAlign = ['alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER]];
$rightAlign  = ['alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT]];

$bulanArr = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

$sheetIndex = 0;
$firstBln = ''; $firstThn = '';
$usedTitles = array();

foreach ($ids as $rawId) {

    $id = mysqli_real_escape_string($con, $rawId);

    $query = mysqli_query($con, "SELECT a.*, b.id_customer, b.nama_customer, b.bln_poid, b.bln_po, b.thn_po, b.user_created, c.nama_cabang, c.kode_cabang 
                                 FROM tbl_paket a, tbl_po_detail b, tbl_cabang c 
                                 WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_paket = '$id'");
    $data = mysqli_fetch_array($query);

    if (!$data) { continue; }

    $id_po_detail = $data['id_po_detail'];
    $brand  = $data['brand'];
    $satuan = $data['satuan'];
    $users  = $data['user_created'];

    // Kumpulkan id_po_detail induk + anak
    $anakIds = isset($anakMap[$rawId]) ? $anakMap[$rawId] : array();
    $anakIds = array_filter(array_map('trim', (array)$anakIds), 'strlen');

    $id_po_list = array($id_po_detail);

    if (!empty($anakIds)) {
        $anakIdsClean = array_map(function($v) use ($con) {
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $anakIds);
        $anakIdsStr = implode(',', $anakIdsClean);

        // cari id_po_detail milik anak customer, periode/cabang/user sama dgn induk
        $qAnakPo = mysqli_query($con, "SELECT id_po_detail FROM tbl_po_detail 
            WHERE id_customer IN ($anakIdsStr)
            AND thn_po   = '".mysqli_real_escape_string($con, $data['thn_po'])."'
            AND bln_poid = '".mysqli_real_escape_string($con, $data['bln_poid'])."'
            AND daerah   = '".mysqli_real_escape_string($con, $data['kode_cabang'])."'
            AND user_created = '".mysqli_real_escape_string($con, $users)."'");
        while ($rAnak = mysqli_fetch_array($qAnakPo)) {
            $id_po_list[] = $rAnak['id_po_detail'];
        }
    }

    $id_po_list = array_unique($id_po_list);
    $id_po_in = implode(',', array_map(function($v) use ($con) {
        return "'" . mysqli_real_escape_string($con, $v) . "'";
    }, $id_po_list));

    if ($firstBln === '') { $firstBln = $data['bln_po']; $firstThn = $data['thn_po']; }

    $brand_array = explode(',', $brand);
    $brand_array = array_map('trim', $brand_array);
    $brand_array = array_map(function($v) { return "'" . $v . "'"; }, $brand_array);
    $brand_list = implode(', ', $brand_array);

    if ($satuan == 'Dus') {
        $sql_satuan  = "exp, eco";
        $sql_satuan2 = "a.exp, a.eco";
    } else {
        $sql_satuan  = "exp, eco, total_meter";
        $sql_satuan2 = "a.exp, a.eco, a.total_meter";
    }

    // ===== Buat sheet baru untuk customer ini =====
    $sheet = new PHPExcel_Worksheet($objPHPExcel, 'Sheet'); // placeholder title
    $objPHPExcel->addSheet($sheet, $sheetIndex);

    // Judul sheet: nama customer (maks 31 char, unik, tanpa char terlarang)
    $rawTitle = substr(preg_replace('/[\\\\\/\?\*\[\]\:]/', ' ', strtoupper($data['nama_customer'])), 0, 28);
    $title = $rawTitle;
    $suffix = 1;
    while (in_array($title, $usedTitles)) {
        $title = substr($rawTitle, 0, 25) . ' (' . $suffix . ')';
        $suffix++;
    }
    $usedTitles[] = $title;
    $sheet->setTitle($title);
    $sheet->setShowGridlines(false);

    // Lebar kolom
    $columns = ['A','B','C','D','E','F'];
    foreach ($columns as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(false);
        $sheet->getColumnDimension($col)->setWidth(15);
    }

    $row = 1;

    // Header kiri
    $sheet->setCellValue('A'.$row, 'To : Bp. Agustinus');
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, 'Finance Kantor Pusat');
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row += 2;

    // Info paket
    $sheet->setCellValue('A'.$row, 'Total Paket : '.number_format(round($data['total_paket']),0,',','.'));
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, 'Total Perbulan : '.number_format(round($data['total_bulanan']),0,',','.'));
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, 'Periode : '.$data['periode']);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, 'Kategori : '.$data['brand']);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, 'Satuan : '.$data['satuan']);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row += 2;

    // Judul tengah
    $sheet->setCellValue('A'.$row, $data['nama_paket']);
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, $data['bln_po'].' '.$data['thn_po']);
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, strtoupper($data['nama_customer']));
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row++;
    $sheet->setCellValue('A'.$row, strtoupper($data['nama_cabang']));
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row += 2;

    // Header tabel
    $headers = ['Tgl', 'SJ', 'Type', 'Warna', 'Exp', 'Eco'];
    $col = 'A';
    foreach ($headers as $h) {
        $sheet->setCellValue($col.$row, $h);
        $sheet->getStyle($col.$row)->applyFromArray($headerStyle);
        $col++;
    }
    $row++;

    // Data plant
    $sql_plants = mysqli_query($con, "SELECT DISTINCT
        CASE WHEN nama_plant IN ('Plant 5A','Plant 5B','Plant 5C') THEN 'Plant 5' ELSE nama_plant END AS nama_plant
        FROM tbl_plant GROUP BY nama_plant ASC");
    $grand_total = 0;

    while ($plant = mysqli_fetch_array($sql_plants)) {
        $sheet->setCellValue('A'.$row, $plant['nama_plant']);
        $sheet->mergeCells('A'.$row.':F'.$row);
        $sheet->getStyle('A'.$row)->getFont()->setBold(true);
        $sheet->getStyle('A'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('e6e6e6');
        $row++;

        $q_detail = mysqli_query($con, "SELECT tgl_realisasi, nmr_sj, motif, warna, $sql_satuan FROM (
            SELECT a.tgl_realisasi, a.nmr_sj, a.motif, a.warna,
                CASE WHEN a.plant IN ('Plant 5A','Plant 5B','Plant 5C') THEN 'Plant 5' ELSE a.plant END AS plant,
                $sql_satuan2
            FROM tbl_po_realisasi a
            LEFT JOIN tbl_barang b ON a.id_barang = b.id_barang
            LEFT JOIN tbl_ukuran c ON b.id_ukuran = c.id_ukuran
            WHERE a.id_po_detail IN ($id_po_in) AND c.kategori IN ($brand_list)
        ) v WHERE plant = '".$plant['nama_plant']."' ORDER BY tgl_realisasi ASC");

        $total_plant = 0;
        while ($row_detail = mysqli_fetch_array($q_detail)) {
            $sheet->setCellValue('A'.$row, date('d', strtotime($row_detail['tgl_realisasi'])));
            $sheet->setCellValue('B'.$row, $row_detail['nmr_sj']);
            $sheet->setCellValue('C'.$row, $row_detail['motif']);
            $sheet->setCellValue('D'.$row, $row_detail['warna']);

            if ($satuan == 'Dus') {
                $exp = $row_detail['exp'];
                $eco = $row_detail['eco'];
                $sheet->setCellValue('E'.$row, number_format($exp,0,',','.'));
                $sheet->setCellValue('F'.$row, number_format($eco,0,',','.'));
                $total_plant += $exp + $eco;
            } else {
                $exp_m = ($row_detail['exp'] != 0) ? $row_detail['total_meter'] : 0;
                $eco_m = ($row_detail['eco'] != 0) ? $row_detail['total_meter'] : 0;
                $sheet->setCellValue('E'.$row, number_format($exp_m,0,',','.'));
                $sheet->setCellValue('F'.$row, number_format($eco_m,0,',','.'));
                $total_plant += $exp_m + $eco_m;
            }
            $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($dataStyle);
            $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($centerAlign);
            $row++;
        }
        $sheet->setCellValue('A'.$row, 'Total');
        $sheet->mergeCells('A'.$row.':D'.$row);
        $sheet->setCellValue('E'.$row, number_format($total_plant,0,',','.'));
        $sheet->mergeCells('E'.$row.':F'.$row);
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($totalStyle);
        $row++;

        $grand_total += $total_plant;
    }

    // Grand total
    $sheet->setCellValue('A'.$row, 'Grand Total');
    $sheet->mergeCells('A'.$row.':D'.$row);
    $sheet->setCellValue('E'.$row, number_format($grand_total,0,',','.'));
    $sheet->mergeCells('E'.$row.':F'.$row);
    $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($totalStyle);
    $row += 2;

    // id_customer induk + anak untuk Note
    $cust_list = array($data['id_customer']);
    if (!empty($anakIds)) {
        foreach ($anakIds as $ac) { $cust_list[] = $ac; }
    }
    $cust_list = array_unique($cust_list);
    $cust_in = implode(',', array_map(function($v) use ($con) {
        return "'" . mysqli_real_escape_string($con, $v) . "'";
    }, $cust_list));

    // Tabel Note
    $query_total = mysqli_query($con, "WITH LatestPoDetail AS (
        SELECT 
            a.id_customer,
            b.nama_cabang, 
            f.nama_customer,
            a.bln_poid,
            c.total
        FROM tbl_po_detail a
        JOIN tbl_cabang b ON a.daerah = b.kode_cabang
        JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        JOIN tbl_barang d ON c.id_barang = d.id_barang
        JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        JOIN tbl_customer f ON a.id_customer = f.id_customer
        WHERE a.tujuan = 'BLK'
          AND a.`user_created` = '".$users."'
          AND a.bln_poid <= '".$data['bln_poid']."'
          AND a.thn_po = '".$data['thn_po']."'
          AND a.`daerah` = '".$data['kode_cabang']."'
          AND e.kategori IN (".$brand_list.")
          AND a.id_customer IN (".$cust_in.")
    ),
    MaxPoid AS (
        SELECT 
            MAX(id_po_detail) AS id_po_detail, 
            id_customer, 
            MAX(bln_poid) AS max_bln_poid
        FROM tbl_po_detail
        WHERE tujuan = 'BLK'
          AND `user_created` = '".$users."'
          AND bln_poid <= '".$data['bln_poid']."'
          AND thn_po = '".$data['thn_po']."'
          AND `daerah` = '".$data['kode_cabang']."'
          AND id_customer IN (".$cust_in.")
        GROUP BY id_customer
    )
    SELECT 
        max_poid.id_po_detail,
        a.id_customer, 
        a.nama_cabang, 
        a.nama_customer, 
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 1 THEN a.total ELSE 0 END), 0),0) AS bln_1,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 2 THEN a.total ELSE 0 END), 0),0) AS bln_2,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 3 THEN a.total ELSE 0 END), 0),0) AS bln_3,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 4 THEN a.total ELSE 0 END), 0),0) AS bln_4,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 5 THEN a.total ELSE 0 END), 0),0) AS bln_5,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 6 THEN a.total ELSE 0 END), 0),0) AS bln_6,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 7 THEN a.total ELSE 0 END), 0),0) AS bln_7,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 8 THEN a.total ELSE 0 END), 0),0) AS bln_8,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 9 THEN a.total ELSE 0 END), 0),0) AS bln_9,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 10 THEN a.total ELSE 0 END), 0),0) AS bln_10,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 11 THEN a.total ELSE 0 END), 0),0) AS bln_11,
        IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 12 THEN a.total ELSE 0 END), 0),0) AS bln_12
    FROM LatestPoDetail a
    JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
    WHERE a.bln_poid <= max_poid.max_bln_poid
    ORDER BY a.id_customer");
    $row_total = mysqli_fetch_array($query_total);

    $sheet->setCellValue('A'.$row, 'Note');
    $sheet->mergeCells('A'.$row.':B'.$row);
    $row++;
    $sheet->setCellValue('A'.$row, 'Periode');
    $sheet->setCellValue('B'.$row, 'Volume');
    $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($headerStyle);
    $row++;

    $bln_berjalan = (int) $data['bln_poid'];
    if ($bln_berjalan < 1)  { $bln_berjalan = 1;  }
    if ($bln_berjalan > 12) { $bln_berjalan = 12; }

    $total_note = 0;
    for ($i=1; $i<=$bln_berjalan; $i++) {
        $val = $row_total['bln_'.$i];
        $total_note += $val;
        $sheet->setCellValue('A'.$row, $bulanArr[$i-1]);
        $sheet->setCellValue('B'.$row, number_format($val,0,',','.'));
        $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($borderAll);
        $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($centerAlign);
        $row++;
    }
    $sheet->setCellValue('A'.$row, 'TOTAL');
    $sheet->setCellValue('B'.$row, number_format($total_note,0,',','.'));
    $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
    $row++;

    $sheet->setCellValue('A'.$row, 'TOTAL PAKET');
    $sheet->setCellValue('B'.$row, number_format(round($data['total_paket']),0,',','.'));
    $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
    $row++;

    $kekurangan = $data['total_paket'] - $total_note;
    $sheet->setCellValue('A'.$row, 'TOTAL KEKURANGAN');
    $sheet->setCellValue('B'.$row, number_format(round($kekurangan),0,',','.'));
    $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
    $row += 2;

    $sheet->setCellValue('A'.$row, 'Jakarta, '.date('d F Y'));
    $sheet->mergeCells('A'.$row.':B'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row += 1;
    $sheet->setCellValue('A'.$row, 'Mengetahui,');
    $sheet->mergeCells('A'.$row.':B'.$row);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $row += 4;
    $sheet->setCellValue('A'.$row, $data['mengetahui']);
    $sheet->mergeCells('A'.$row.':B'.$row);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);
    $sheet->getStyle('A'.$row)->getFont()->setUnderline(true);
    $row++;
    $sheet->setCellValue('A'.$row, 'General Manager');
    $sheet->mergeCells('A'.$row.':B'.$row);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getAlignment()->setIndent(1);

    $sheet->getColumnDimension('A')->setWidth(20);
    $sheet->getColumnDimension('B')->setWidth(20);

    $sheetIndex++;
}

// jika tidak ada sheet yang berhasil dibuat
if ($objPHPExcel->getSheetCount() == 0) {
    die('Data paket tidak ditemukan.');
}

$objPHPExcel->setActiveSheetIndex(0);

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Report_Paket_'.$firstBln.'_'.$firstThn.'.xlsx"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
?>