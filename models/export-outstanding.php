<?php
require_once "../config.php";
require_once "../fungsi.php";
require_once "../Classes/PHPExcel.php";

$objPHPExcel = new PHPExcel();
$objPHPExcel->getActiveSheet()->getStyle("A1:H1")->getFont()->setBold(true);

$bulan    = $_POST['bln'];
$tahun    = $_POST['thn'];
$users    = $_POST['usr'];
$customer = $_POST['customer'];
$filter_by = $_POST['outstandingFilter'];

$bln_angka = bulanKeAngka($_POST['bln']);

// Filter condition
$fltr = "";
if ($filter_by == "all") {
    $fltr .= "";
} elseif ($filter_by === "less0") {
    $fltr .= "WHERE outstanding < 0";
} elseif ($filter_by === "more0") {
    $fltr .= "WHERE outstanding > 0";
} elseif ($filter_by === "less100") {
    $fltr .= "WHERE outstanding <= 100";
} elseif ($filter_by === "more40") {
    $fltr .= "WHERE outstanding >= 40";
} elseif ($filter_by === "more95") {
    $fltr .= "WHERE outstanding > 95";
} elseif ($filter_by === "more100") {
    $fltr .= "WHERE outstanding > 100";
} elseif ($filter_by === "equal0") {
    $fltr .= "WHERE outstanding = 0";
}

// ============================================================
// Subquery stok (available dan tgl_info) - hanya STOK dan PROD terpisah
// ============================================================
$stok_subquery = "
    SELECT 
        motif, 
        warna, 
        ukuran,
        target_kwalitas,
        GROUP_CONCAT(stok_component ORDER BY plant SEPARATOR ' | ') AS available,
        GROUP_CONCAT(prod_component ORDER BY plant SEPARATOR ' | ') AS tgl_info
    FROM (
        SELECT 
            motif, warna, ukuran, plant, target_kwalitas,
            IF(SUM(stok_qty) > 0, 
               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' STOK ', REPLACE(FORMAT(SUM(stok_qty),0), ',', '.')),
               NULL) AS stok_component,
            IF(SUM(prod_qty) > 0,
               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' PROD ', REPLACE(FORMAT(SUM(prod_qty),0), ',', '.'), ' TGL ',
                      CASE 
                          WHEN MIN(prod_tgl_awal_day) = MAX(prod_tgl_akhir_day) 
                          THEN CAST(MIN(prod_tgl_awal_day) AS CHAR)
                          ELSE CONCAT(CAST(MIN(prod_tgl_awal_day) AS CHAR), '-', CAST(MAX(prod_tgl_akhir_day) AS CHAR))
                      END),
               NULL) AS prod_component
        FROM (
            -- PROD untuk target Exp
            SELECT motif, warna, ukuran, plant, 'Exp' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   DAY(tgl_awal) AS prod_tgl_awal_day,
                   DAY(tgl_akhir) AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'PROD' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
            UNION ALL
            -- PROD untuk target Eco
            SELECT motif, warna, ukuran, plant, 'Eco' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   DAY(tgl_awal) AS prod_tgl_awal_day,
                   DAY(tgl_akhir) AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'PROD' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
            UNION ALL
            -- STOK sesuai kualitas asli
            SELECT motif, warna, ukuran, plant, kwalitas AS target_kwalitas,
                   0 AS prod_qty, qty AS stok_qty,
                   NULL AS prod_tgl_awal_day,
                   NULL AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'STOK' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
        ) AS base
        GROUP BY motif, warna, ukuran, plant, target_kwalitas
        HAVING SUM(prod_qty) + SUM(stok_qty) > 0
    ) AS per_plant
    GROUP BY motif, warna, ukuran, target_kwalitas
";

$sheetIndex = 0;

for ($i = 0; $i < count($customer); $i++) {
    $exc_customer = explode("-", $customer[$i]);
    $cusId      = $exc_customer[0];
    $cusCabang  = $exc_customer[1];

    $query_cabang = mysqli_query($con, "SELECT * FROM tbl_cabang WHERE kode_cabang = '$cusCabang'");
    $data_cabang  = mysqli_fetch_array($query_cabang);

    $query_customer = mysqli_query($con, "SELECT * FROM tbl_po_detail WHERE id_po_detail = '$cusId'");
    $data_customer  = mysqli_fetch_array($query_customer);
    $cusName = substr($data_customer['nama_customer'], 0, 20);
    $kode = $data_customer['id_po_detail'];
    $usr = $data_customer['user_created'];
    $daerah = $data_customer['daerah'];

    // Cari candidate plants
    $candidatePlants = [];
    $qPlants = mysqli_query($con, "SELECT DISTINCT 
            CASE 
                WHEN plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                ELSE plant 
            END AS plant_group 
        FROM tbl_po_transaksi 
        WHERE id_po_detail = '$kode' AND user_created = '$usr'
        UNION
        SELECT DISTINCT 
            CASE 
                WHEN plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                ELSE plant 
            END 
        FROM tbl_po_realisasi 
        WHERE id_po_detail = '$kode' AND user_created = '$usr' 
        ORDER BY plant_group ASC");
    while ($p = mysqli_fetch_assoc($qPlants)) {
        $candidatePlants[] = $p['plant_group'];
    }

    if (empty($candidatePlants)) {
        continue;
    }

    $plantSections = [];
    $hasAnyData = false;

    foreach ($candidatePlants as $plant) {
        // Query detail dengan modifikasi tgl_realisasi_list (ditambah 'TGL ') dan nmr_sj_list (potong BJK-)
        $detailQuery = "
            SELECT 
                v.plant, 
                v.ukuran, 
                v.motif, 
                v.warna, 
                v.kwalitas,
                v.keterangan,
                v.no_po_list, 
                v.jml_po, 
                v.total, 
                v.outstanding,
                s.available,
                s.tgl_info,
                v.tgl_realisasi_list,
                v.nmr_sj_list
            FROM (
                SELECT  
                    a.plant_group AS plant, 
                    a.ukuran, 
                    a.motif, 
                    a.warna, 
                    a.kwalitas,
                    a.keterangan,
                    a.no_po_list,
                    IFNULL(a.jml_po, 0) AS jml_po, 
                    IFNULL(b.total, 0) AS total, 
                    IFNULL(a.jml_po, 0) - IFNULL(b.total, 0) AS outstanding,
                    b.tgl_realisasi_list,
                    b.nmr_sj_list
                FROM (
                    -- PO (tanpa id_barang, tanpa plant asli)
                    SELECT 
                        CASE 
                            WHEN a.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                            ELSE a.plant 
                        END AS plant_group, 
                        a.ukuran, 
                        a.motif, 
                        a.warna, 
                        a.kwalitas,
                        MAX(b.keterangan) AS keterangan,
                        SUM(b.jml_po) AS jml_po, 
                        SUM(b.jml_po_meter) AS jml_po_meter, 
                        IFNULL(GROUP_CONCAT(DISTINCT b.no_po SEPARATOR ' | '), '-') AS no_po_list   
                    FROM tbl_po_transaksi a 
                    LEFT JOIN tbl_po_transaksi_detail b 
                        ON a.id_po_transaksi = b.id_po_transaksi
                        AND (b.no_po IS NULL OR b.no_po <> 'BY REALISASI')
                    WHERE 
                        a.id_po_detail = '$kode' 
                        AND a.user_created = '$usr'
                    GROUP BY 
                        plant_group, 
                        a.ukuran, 
                        a.motif, 
                        a.warna, 
                        a.kwalitas
                ) AS a 
                LEFT JOIN (
                    -- REALISASI (tanpa id_barang, tanpa plant asli)
                    SELECT 
                        CASE 
                            WHEN plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                            ELSE plant 
                        END AS plant_group, 
                        ukuran, 
                        motif, 
                        warna, 
                        kwalitas,
                        SUM(qty) AS total,
                        GROUP_CONCAT(DISTINCT CONCAT('TGL ', DAY(tgl_realisasi)) ORDER BY tgl_realisasi SEPARATOR ' | ') AS tgl_realisasi_list,
                        GROUP_CONCAT(DISTINCT 
                            IF(nmr_sj LIKE 'BJK-%', SUBSTRING(nmr_sj, 5), nmr_sj) 
                            ORDER BY nmr_sj SEPARATOR ' | ') AS nmr_sj_list
                    FROM (
                        SELECT 
                            plant, ukuran, motif, warna,
                            'Exp' AS kwalitas,
                            exp AS qty,
                            tgl_realisasi,
                            nmr_sj
                        FROM tbl_po_realisasi
                        WHERE exp != 0 AND id_po_detail = '$kode' AND user_created = '$usr'
                        UNION ALL
                        SELECT 
                            plant, ukuran, motif, warna,
                            'Eco' AS kwalitas,
                            eco AS qty,
                            tgl_realisasi,
                            nmr_sj
                        FROM tbl_po_realisasi
                        WHERE eco != 0 AND id_po_detail = '$kode' AND user_created = '$usr'
                    ) x
                    GROUP BY plant_group, ukuran, motif, warna, kwalitas
                ) AS b 
                ON a.plant_group = b.plant_group 
                    AND a.ukuran = b.ukuran 
                    AND a.motif = b.motif 
                    AND a.warna = b.warna 
                    AND a.kwalitas = b.kwalitas
                WHERE a.plant_group = '$plant'
            ) AS v
            LEFT JOIN ($stok_subquery) AS s 
                ON v.motif = s.motif 
                AND v.warna = s.warna 
                AND v.ukuran = s.ukuran
                AND v.kwalitas = s.target_kwalitas
            $fltr
            GROUP BY v.plant, v.ukuran, v.motif, v.warna, v.kwalitas
            ORDER BY v.ukuran, v.motif, v.warna, v.kwalitas
        ";

        $resDetail = mysqli_query($con, $detailQuery);
        if (mysqli_num_rows($resDetail) > 0) {
            $hasAnyData = true;
            $rows = [];
            $total_alokasi = 0;
            $total_realisasi = 0;
            $total_outstanding = 0;
            while ($row = mysqli_fetch_assoc($resDetail)) {
                $rows[] = $row;
                $total_alokasi += $row['jml_po'];
                $total_realisasi += $row['total'];
                $total_outstanding += $row['outstanding'];
            }
            $plantSections[] = [
                'plant' => $plant,
                'rows' => $rows,
                'totals' => [
                    'alokasi' => $total_alokasi,
                    'realisasi' => $total_realisasi,
                    'outstanding' => $total_outstanding
                ]
            ];
        }
    }

    if (!$hasAnyData) {
        continue;
    }

    // Buat sheet Excel
    $objWorkSheet = $objPHPExcel->createSheet($sheetIndex);
    $objPHPExcel->setActiveSheetIndex($sheetIndex);
    $sheet = $objPHPExcel->getActiveSheet();
    $sheet->setShowGridlines(false);

    // Lebar kolom
    $colWidths = ['A'=>10,'B'=>15,'C'=>15,'D'=>15,'E'=>15,'F'=>15,'G'=>15,'H'=>20,'I'=>30,'J'=>30,'K'=>35,'L'=>25,'M'=>30,'N'=>30];
    foreach ($colWidths as $col => $width) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($width);
    }

    // Style definitions
    $styleTipe = [
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER],
        'fill'      => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'f7d21c']],
        'borders'   => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
        'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000'], 'name' => 'Arial']
    ];
    $styleTipe3 = [
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER],
        'fill'      => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => '0c7c49']],
        'borders'   => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
        'font'      => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF'], 'name' => 'Arial']
    ];
    $styleTipe6 = [
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER],
        'fill'      => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => 'FFFFFF']],
        'borders'   => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]],
        'font'      => ['bold' => false, 'size' => 10, 'color' => ['rgb' => '000000'], 'name' => 'Arial']
    ];
    $uk = [
        'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER],
        'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000'], 'name' => 'Arial']
    ];
    $bold = [
        'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => '000000'], 'name' => 'Arial']
    ];

    $baris_header = 4;
    $baris_data = 5;
    $judul1 = 1;
    $judul2 = 2;
    $judul3 = 3;

    foreach ($plantSections as $section) {
        $plant = $section['plant'];
        $rows = $section['rows'];
        $totals = $section['totals'];

        $sheet->setCellValue('G'.$judul1, 'OUTSTANDING '.$data_customer['nama_customer'].' - '.strtoupper($data_cabang['nama_cabang']));
        $kemarin = date('d', strtotime('-1 day'));
        $sheet->setCellValue('G'.$judul2, 'PER ' . $kemarin . ' ' . $bulan . ' ' . $tahun);

        $sheet->setCellValue('B'.$judul3, $plant);
        $sheet->getStyle('G'.$judul1)->applyFromArray($uk);
        $sheet->getStyle('G'.$judul2)->applyFromArray($uk);
        $sheet->getStyle('B'.$judul3)->applyFromArray($bold);

        $sheet->getStyle("B".$baris_header.":N".$baris_header)->applyFromArray($styleTipe);
        $sheet->setCellValue('B'.$baris_header, 'UKURAN')
              ->setCellValue('C'.$baris_header, 'TYPE')
              ->setCellValue('D'.$baris_header, 'WARNA')
              ->setCellValue('E'.$baris_header, 'KWALITAS')
              ->setCellValue('F'.$baris_header, 'ALOKASI')
              ->setCellValue('G'.$baris_header, 'REALISASI')
              ->setCellValue('H'.$baris_header, 'OUTSTANDING')
              ->setCellValue('I'.$baris_header, 'NO PO')
              ->setCellValue('J'.$baris_header, 'KETERANGAN')
              ->setCellValue('K'.$baris_header, 'AVAILABLE')
              ->setCellValue('L'.$baris_header, 'PRODUKSI')
              ->setCellValue('M'.$baris_header, 'TGL KIRIM')
              ->setCellValue('N'.$baris_header, 'NMR SJ');

        foreach ($rows as $row2) {
            $sheet->getStyle("B".$baris_data.":N".$baris_data)->applyFromArray($styleTipe6);
            $sheet->getStyle("F".$baris_data.":H".$baris_data)->getNumberFormat()->setFormatCode("#,##0");
            $sheet->setCellValue('B'.$baris_data, $row2['ukuran'])
                  ->setCellValue('C'.$baris_data, $row2['motif'])
                  ->setCellValue('D'.$baris_data, $row2['warna'])
                  ->setCellValue('E'.$baris_data, $row2['kwalitas'])
                  ->setCellValue('F'.$baris_data, $row2['jml_po'])
                  ->setCellValue('G'.$baris_data, $row2['total'])
                  ->setCellValue('H'.$baris_data, $row2['outstanding'])
                  ->setCellValue('I'.$baris_data, $row2['no_po_list'])
                  ->setCellValue('J'.$baris_data, $row2['keterangan'])
                  ->setCellValue('K'.$baris_data, isset($row2['available']) ? $row2['available'] : '-')
                  ->setCellValue('L'.$baris_data, isset($row2['tgl_info']) ? $row2['tgl_info'] : '')
                  ->setCellValue('M'.$baris_data, isset($row2['tgl_realisasi_list']) ? $row2['tgl_realisasi_list'] : '')
                  ->setCellValue('N'.$baris_data, isset($row2['nmr_sj_list']) ? $row2['nmr_sj_list'] : '');
            $baris_data++;
        }

        $sheet->getStyle("B".$baris_data.":N".$baris_data)->applyFromArray($styleTipe3);
        $sheet->getStyle("F".$baris_data.":H".$baris_data)->getNumberFormat()->setFormatCode("#,##0");
        $sheet->setCellValue('B'.$baris_data, 'TOTAL')
              ->setCellValue('F'.$baris_data, $totals['alokasi'])
              ->setCellValue('G'.$baris_data, $totals['realisasi'])
              ->setCellValue('H'.$baris_data, $totals['outstanding'])
              ->setCellValue('J'.$baris_data, '')
              ->setCellValue('K'.$baris_data, '')
              ->setCellValue('L'.$baris_data, '')
              ->setCellValue('M'.$baris_data, '')
              ->setCellValue('N'.$baris_data, '');
        $baris_data++;

        $judul1 = $baris_data + 1;
        $judul2 = $baris_data + 2;
        $judul3 = $baris_data + 3;
        $baris_header = $judul3 + 1;
        $baris_data = $baris_header + 1;
    }

    $objWorkSheet->setTitle($cusName.' - '.$daerah);
    $sheetIndex++;
}

if ($sheetIndex == 0) {
    $objPHPExcel->createSheet(0);
    $objPHPExcel->setActiveSheetIndex(0);
    $objPHPExcel->getActiveSheet()->setCellValue('A1', 'No data available for the selected criteria');
}

// Bersihkan buffer
while (ob_get_level()) ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="OS_'.$bulan.'_'.$tahun.'.xlsx"');
header('Cache-Control: max-age=0');
header('Cache-Control: max-age=1');
header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
header('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT');
header('Cache-Control: cache, must-revalidate');
header('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
unset($objPHPExcel);
?>