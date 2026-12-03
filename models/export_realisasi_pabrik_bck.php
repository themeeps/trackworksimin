<?php
require_once "../config.php";
require_once "../Classes/PHPExcel.php";

if (isset($_POST['tglawal']) && isset($_POST['tglakhir'])) {
    $tglawal = mysqli_real_escape_string($con, $_POST['tglawal']);
    $tglakhir = mysqli_real_escape_string($con, $_POST['tglakhir']);
    $plant_filter = isset($_POST['plant']) ? mysqli_real_escape_string($con, $_POST['plant']) : '';
    $subplant_filter = isset($_POST['subplant_filter']) ? $_POST['subplant_filter'] : array(); // MULTIPLE
    
    // Filter plant dari session (untuk user yang sudah punya plant tertentu)
    $user_plant = $_SESSION['role'];
    $filterPlant = "";
    $filterSubplant = "";
    
    // Jika user adalah plant tertentu, otomatis difilter
    if($_SESSION['role'] == 'Plant 1' || $_SESSION['role'] == 'Plant 2' || $_SESSION['role'] == 'Plant 3' || $_SESSION['role'] == 'Plant 4' || $_SESSION['role'] == 'Plant 5') {
        $filterPlant .= "AND a.plant = '$user_plant'";
    } 
    // Jika user memilih plant di form
    else if (!empty($plant_filter)) {
        $filterPlant .= "AND a.plant = '$plant_filter'";
    }
    
    // Filter Subplant (MULTIPLE)
    if (!empty($subplant_filter) && is_array($subplant_filter)) {
        $subplant_conditions = array();
        foreach ($subplant_filter as $sub) {
            $sub = mysqli_real_escape_string($con, $sub);
            if ($sub === '0') {
                $subplant_conditions[] = "(b.subplant = '0' OR b.subplant IS NULL OR b.subplant = '')";
            } else {
                $subplant_conditions[] = "b.subplant LIKE '%$sub%'";
            }
        }
        if (!empty($subplant_conditions)) {
            $filterSubplant = "AND (" . implode(' OR ', $subplant_conditions) . ")";
        }
    }
    
    $objPHPExcel = new PHPExcel();
    $sheet = $objPHPExcel->getActiveSheet();

    // Set properties
    $objPHPExcel->getProperties()->setCreator("Saepul Anwar")
        ->setLastModifiedBy("Program Realisasi")
        ->setTitle("Office 2007 XLSX")
        ->setSubject("Office 2007 XLSX")
        ->setDescription("Realisasi Pabrik")
        ->setKeywords("office 2007 openxml php")
        ->setCategory("REALISASI PABRIK");

    // Style definitions
    $styleTipe = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT, 'vertical' => PHPExcel_Style_Alignment::HORIZONTAL_LEFT, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'f7d21c')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => '000000'), 'name' => 'Arial')
    );

    $styleUkuran = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'fbe2c9')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('bold' => true, 'size' => 10, 'name' => 'Arial')
    );

    $styleUkuranNumb = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'fbe2c9')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('bold' => true, 'size' => 10, 'name' => 'Arial')
    );

    $styleOri = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'ffffff')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('size' => 10, 'name' => 'Arial')
    );

    $styleOriNmrSeri = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'ffffff')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('size' => 10, 'name' => 'Arial')
    );

    $styleOriJml = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER, 'rotation' => 0),
        'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'dddddd')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('size' => 10, 'name' => 'Arial', 'bold' => true)
    );

    $bold = array('font' => array('bold' => true, 'size' => 20, 'name' => 'Arial'));
    $tgl = array('font' => array('size' => 10, 'name' => 'Arial'));

    // GRIDLINES
    $objPHPExcel->getActiveSheet()->setShowGridlines(false);

    // ========== AMBIL DATA ==========
    $query = "
        SELECT 
            a.id_realisasi,
            a.nmr_sj,
            a.tanggal,
            a.tujuan,
            a.ekspedisi,
            a.plant,
            a.tipe_kendaraan,
            a.username,
            a.kd_customer,
            b.id_subrealisasi,
            b.nmr_seri,
            b.warna,
            b.up,
            b.exp,
            b.eco,
            b.jumlah,
            b.no_do,
            b.no_po,
            b.no_cont,
            b.shading,
            b.subplant,
            b.kondisi,
            b.ket_1,
            b.ket_2,
            b.timbangan,
            c.nama_customer
        FROM tb_realisasi a
        LEFT JOIN tb_subrealisasi b ON a.id_realisasi = b.id_realisasi
        LEFT JOIN tbl_customer c ON a.kd_customer = c.id_customer
        WHERE a.tanggal_real BETWEEN '$tglawal' AND '$tglakhir' $filterPlant $filterSubplant
        ORDER BY a.nmr_sj ASC, b.id_subrealisasi ASC
    ";

    $result = mysqli_query($con, $query);

    // ========== KOLEKSI SUBPLANT UNTUK DINAMIS ==========
    $subplant_list = array();
    $temp_data = array();
    
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $temp_data[] = $row;
            if ($row['id_subrealisasi'] > 0 && !empty($row['subplant'])) {
                // Ekstrak huruf dari subplant
                $sub_val = $row['subplant'];
                if (is_numeric($sub_val)) {
                    $letter = '0';
                } else {
                    preg_match('/[A-Za-z]+/', $sub_val, $matches);
                    $letter = !empty($matches) ? strtoupper($matches[0]) : '';
                }
                if (!empty($letter) && !in_array($letter, $subplant_list)) {
                    $subplant_list[] = $letter;
                }
            }
        }
        sort($subplant_list);
    }

    // ========== SET LEBAR KOLOM ==========
    // Kolom tetap: A sampai Q (17 kolom)
    $fixedColumns = array(
        'A' => 10, // Daerah
        'B' => 14, // Gudang / Toko
        'C' => 14, // TGL SJ
        'D' => 13, // NO.SJ
        'E' => 8,  // TYPE
        'F' => 8,  // WARNA
        'G' => 10, // EXP
        'H' => 10, // ECO
        'I' => 10, // TOTAL
        'J' => 10, // DO
        'K' => 11, // PO
        'L' => 18, // NO.CONT
        'M' => 18, // EXPEDISI / NO.POL
        'N' => 15, // TIPE KIRIMAN
        'O' => 16, // KETERANGAN
        'P' => 10, // SHADING
        'Q' => 10, // TIMBANGAN
        'R' => 8   // KONDISI
    );
    
    // Kolom Subplant dinamis (setelah SHADING / kolom P)
    // SHADING di kolom P, TIMBANGAN di kolom Q, KONDISI di kolom R
    // Subplant akan dimulai dari kolom S, T, U, dst
    $subplantColumns = array();
    $startColIndex = 19; // S = 19
    foreach ($subplant_list as $index => $letter) {
        $colLetter = PHPExcel_Cell::stringFromColumnIndex($startColIndex + $index);
        $subplantColumns[$letter] = $colLetter;
    }

    // ========== SET HEADER ==========
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Realisasi Harian');
    
    $plant_display = !empty($plant_filter) ? $plant_filter : $user_plant;
    if($_SESSION['role'] != 'Plant 1' && $_SESSION['role'] != 'Plant 2' && $_SESSION['role'] != 'Plant 3' && $_SESSION['role'] != 'Plant 4' && $_SESSION['role'] != 'Plant 5') {
        $plant_display = !empty($plant_filter) ? $plant_filter : 'Semua Plant';
    }
    
    // Display subplant yang dipilih
    $subplant_display = 'Semua Subplant';
    if (!empty($subplant_filter) && is_array($subplant_filter)) {
        $subplant_display = implode(', ', $subplant_filter);
    }
    
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', 'Periode ' . date('d/m/Y', strtotime($tglawal)) . ' s/d ' . date('d/m/Y', strtotime($tglakhir)));
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A3', 'Plant: ' . $plant_display . ' | Subplant: ' . $subplant_display);

    $sheet->getStyle("A1")->applyFromArray($bold);
    $sheet->getStyle("A2")->applyFromArray($tgl);
    $sheet->getStyle("A3")->applyFromArray($tgl);

    // ========== SET LEBAR KOLOM ==========
    foreach ($fixedColumns as $colLetter => $width) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($colLetter)->setWidth($width);
    }
    foreach ($subplantColumns as $colLetter) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($colLetter)->setWidth(10);
    }

    // ========== HEADER TABEL ==========
    $headerRow = 4;
    
    // Header kolom tetap
    $headerLabels = array(
        'DAERAH', 'GUDANG / TOKO', 'UP', 'NO.SJ', 'TYPE', 'WARNA', 
        'EXP', 'ECO', 'TOTAL', 'DO', 'PO', 'NO.CONT', 'EXPEDISI / NO.POL',
        'TIPE KIRIMAN', 'KETERANGAN', 'SHADING'
    );
    
    $colIndex = 0;
    foreach ($headerLabels as $label) {
        $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue($colLetter . $headerRow, $label);
        $sheet->getStyle($colLetter . $headerRow)->applyFromArray($styleTipe);
        $colIndex++;
    }
    
    // Header Subplant (setelah SHADING)
    foreach ($subplant_list as $letter) {
        $colLetter = PHPExcel_Cell::stringFromColumnIndex($colIndex);
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue($colLetter . $headerRow, $letter);
        $sheet->getStyle($colLetter . $headerRow)->applyFromArray($styleTipe);
        $colIndex++;
    }
    
    // Header TIMBANGAN & KONDISI (setelah subplant)
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $headerRow, 'TIMBANGAN');
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $headerRow)->applyFromArray($styleTipe);
    $colIndex++;
    
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $headerRow, 'KONDISI');
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $headerRow)->applyFromArray($styleTipe);

    // ========== GRAND TOTAL ==========
    $query_grand = mysqli_query($con, "
        SELECT 
            COALESCE(SUM(b.exp), 0) as total_exp, 
            COALESCE(SUM(b.eco), 0) as total_eco, 
            COALESCE(SUM(b.jumlah), 0) as total_jumlah,
            CASE 
                WHEN b.subplant REGEXP '^[0-9]+$' THEN '0'
                WHEN b.subplant REGEXP '[A-Za-z]+' THEN UPPER(REGEXP_SUBSTR(b.subplant, '[A-Za-z]+'))
                ELSE ''
            END as subplant_letter,
            SUM(b.exp + b.eco) as total_subplant
        FROM tb_realisasi a
        LEFT JOIN tb_subrealisasi b ON a.id_realisasi = b.id_realisasi
        WHERE a.tanggal_real BETWEEN '$tglawal' AND '$tglakhir' $filterPlant $filterSubplant
        GROUP BY subplant_letter
    ");
    
    $grand_total = array(
        'total_exp' => 0,
        'total_eco' => 0,
        'total_jumlah' => 0
    );
    $grand_subplant = array();
    while ($row = mysqli_fetch_assoc($query_grand)) {
        $grand_total['total_exp'] += $row['total_exp'];
        $grand_total['total_eco'] += $row['total_eco'];
        $grand_total['total_jumlah'] += $row['total_jumlah'];
        if (!empty($row['subplant_letter'])) {
            $grand_subplant[$row['subplant_letter']] = $row['total_subplant'];
        }
    }

    $baris = 5;

    // Grand Total
    $colIndex = 0;
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, 'GRAND TOTAL');
    $objPHPExcel->getActiveSheet()->mergeCells(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris . ':' . PHPExcel_Cell::stringFromColumnIndex($colIndex + 5) . $baris);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris . ':' . PHPExcel_Cell::stringFromColumnIndex($colIndex + 5) . $baris)->applyFromArray($styleUkuran);
    $colIndex += 6;
    
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $grand_total['total_exp']);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->applyFromArray($styleUkuranNumb);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
    $colIndex++;
    
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $grand_total['total_eco']);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->applyFromArray($styleUkuranNumb);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
    $colIndex++;
    
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $grand_total['total_jumlah']);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->applyFromArray($styleUkuranNumb);
    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
    $colIndex++;
    
    // Skip DO, PO, NO.CONT, EXPEDISI, TIPE KIRIMAN, KETERANGAN (6 kolom)
    $colIndex += 6;
    
    // SKIP SHADING (1 kolom) - karena SHADING di kolom P
    $colIndex += 1;
    
    // Grand Total per subplant
    foreach ($subplant_list as $letter) {
        $value = isset($grand_subplant[$letter]) ? $grand_subplant[$letter] : 0;
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $value);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->applyFromArray($styleUkuranNumb);
        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
        $colIndex++;
    }
    
    // TIMBANGAN & KONDISI (kosong untuk grand total)
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
    $colIndex++;
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');

    $baris++;

    // ========== TAMPILKAN DATA PER SJ ==========
    if (count($temp_data) > 0) {
        $data_group = array();
        
        // Group data by nmr_sj
        foreach ($temp_data as $row) {
            $key = $row['nmr_sj'];
            if (!isset($data_group[$key])) {
                $data_group[$key] = array(
                    'header' => $row,
                    'details' => array()
                );
            }
            if ($row['id_subrealisasi'] > 0) {
                $data_group[$key]['details'][] = $row;
            }
        }

        foreach ($data_group as $sj => $group) {
            $header = $group['header'];
            $details = $group['details'];
            
            // Tentukan customer name
            if (empty($header['kd_customer']) || $header['kd_customer'] == 0 || $header['kd_customer'] == '0') {
                $customer_name = 'GUDANG';
            } else {
                $customer_name = !empty($header['nama_customer']) ? $header['nama_customer'] : '-';
            }

            // ========== GROUPING DETAIL BERDASARKAN MOTIF, WARNA, KUALITAS ==========
            $grouped_details = array();
            foreach ($details as $detail) {
                // Buat key unik berdasarkan nmr_seri (motif), warna, dan up (kualitas)
                $key = $detail['nmr_seri'] . '|' . $detail['warna'] . '|' . $detail['up'];
                
                if (!isset($grouped_details[$key])) {
                    $grouped_details[$key] = array(
                        'nmr_seri' => $detail['nmr_seri'],
                        'warna' => $detail['warna'],
                        'up' => $detail['up'],
                        'exp' => 0,
                        'eco' => 0,
                        'jumlah' => 0,
                        'no_do' => $detail['no_do'],
                        'no_po' => $detail['no_po'],
                        'no_cont' => $detail['no_cont'],
                        'shading' => $detail['shading'],
                        'subplant' => $detail['subplant'],
                        'kondisi' => $detail['kondisi'],
                        'ket_1' => $detail['ket_1'],
                        'ket_2' => $detail['ket_2'],
                        'timbangan' => $detail['timbangan'],
                        'id_realisasi' => $detail['id_realisasi']
                    );
                }
                
                // SUM nilai
                $grouped_details[$key]['exp'] += $detail['exp'];
                $grouped_details[$key]['eco'] += $detail['eco'];
                $grouped_details[$key]['jumlah'] += ($detail['exp'] + $detail['eco']);
            }

            // ========== DETAIL BARANG YANG SUDAH DI GROUP ==========
            if (count($grouped_details) > 0) {
                foreach ($grouped_details as $key => $detail) {
                    // Ekstrak subplant letter
                    $detail_subplant = '';
                    if (isset($detail['subplant'])) {
                        $sub_val = $detail['subplant'];
                        if (is_numeric($sub_val)) {
                            $detail_subplant = '0';
                        } else {
                            preg_match('/[A-Za-z]+/', $sub_val, $matches);
                            $detail_subplant = !empty($matches) ? strtoupper($matches[0]) : '';
                        }
                    }

                    // UP
                    $up_value = isset($detail['up']) ? $detail['up'] : 0;
                    
                    // Ekspedisi
                    $ekspedisi = !empty($header['ekspedisi']) ? $header['ekspedisi'] : '-';
                    
                    // Shading
                    $shading = !empty($detail['shading']) ? $detail['shading'] : '-';
                    
                    // Timbangan
                    $timbangan = !empty($detail['timbangan']) ? $detail['timbangan'] : '-';
                    
                    // Kondisi
                    $kondisi = !empty($detail['kondisi']) ? $detail['kondisi'] : '-';

                    // Jumlah = EXP + ECO (sudah di SUM)
                    $jumlah = $detail['jumlah'];

                    // Nilai subplant = EXP + ECO (sudah di SUM)
                    $subplant_value = ($detail_subplant !== '') ? ($detail['exp'] + $detail['eco']) : 0;

                    $colIndex = 0;
                    
                    // Kolom tetap: Daerah, Gudang/Toko, UP, NO.SJ, TYPE, WARNA
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['tujuan']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $customer_name);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['up']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['nmr_sj']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['nmr_seri']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['warna']);
                    $colIndex++;
                    
                    // EXP, ECO, TOTAL - di set center
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['exp']);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $colIndex++;
                    
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['eco']);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $colIndex++;
                    
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $jumlah);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $colIndex++;
                    
                    // DO, PO, NO.CONT, EXPEDISI, TIPE KIRIMAN, KETERANGAN
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['no_po']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['no_cont']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $ekspedisi);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['tipe_kendaraan']);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $detail['ket_1']." | ".$detail['ket_2']);
                    $colIndex++;
                    
                    // SHADING
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $shading);
                    $colIndex++;
                    
                    // Kolom Subplant (setelah SHADING)
                    foreach ($subplant_list as $letter) {
                        $value = ($detail_subplant == $letter) ? $subplant_value : 0;
                        $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $value);
                        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
                        $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                        $colIndex++;
                    }
                    
                    // TIMBANGAN & KONDISI
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $timbangan);
                    $colIndex++;
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $kondisi);
                    $colIndex++;

                    // Apply styles
                    $startCol = 'A';
                    $endCol = PHPExcel_Cell::stringFromColumnIndex($colIndex - 1);
                    $sheet->getStyle($startCol . $baris . ':' . $endCol . $baris)->applyFromArray($styleOri);
                    $sheet->getStyle("G" . $baris . ":I" . $baris)->getNumberFormat()->setFormatCode("#,##0");

                    $baris++;
                }
            } else {
                // Jika tidak ada detail, tampilkan satu baris kosong
                $colIndex = 0;
                
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['tujuan']);
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $customer_name);
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['nmr_sj']);
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;
                
                // EXP, ECO, TOTAL - di set center
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, 0);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $colIndex++;
                
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, 0);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $colIndex++;
                
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, 0);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $colIndex++;
                
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, !empty($header['ekspedisi']) ? $header['ekspedisi'] : '-');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $header['tipe_kendaraan']);
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;
                
                // Subplant columns
                foreach ($subplant_list as $letter) {
                    $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, 0);
                    $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                    $colIndex++;
                }
                
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '-');
                $colIndex++;

                $startCol = 'A';
                $endCol = PHPExcel_Cell::stringFromColumnIndex($colIndex - 1);
                $sheet->getStyle($startCol . $baris . ':' . $endCol . $baris)->applyFromArray($styleOri);
                $sheet->getStyle("G" . $baris . ":I" . $baris)->getNumberFormat()->setFormatCode("#,##0");

                $baris++;
            }

            // ========== TOTAL PER SJ ==========
            $query_total_sj = mysqli_query($con, "
                SELECT COALESCE(SUM(exp), 0) as total_exp, 
                       COALESCE(SUM(eco), 0) as total_eco, 
                       COALESCE(SUM(jumlah), 0) as total_jumlah 
                FROM tb_subrealisasi 
                WHERE id_realisasi = '" . $header['id_realisasi'] . "'
            ");
            $total_sj = mysqli_fetch_assoc($query_total_sj);

            // Total per subplant untuk SJ ini
            $query_total_subplant = mysqli_query($con, "
                SELECT 
                    CASE 
                        WHEN subplant REGEXP '^[0-9]+$' THEN '0'
                        WHEN subplant REGEXP '[A-Za-z]+' THEN UPPER(REGEXP_SUBSTR(subplant, '[A-Za-z]+'))
                        ELSE ''
                    END as subplant_letter,
                    SUM(exp + eco) as total
                FROM tb_subrealisasi 
                WHERE id_realisasi = '" . $header['id_realisasi'] . "'
                GROUP BY subplant_letter
            ");
            
            $subplant_totals = array();
            while ($row_sub = mysqli_fetch_assoc($query_total_subplant)) {
                if (!empty($row_sub['subplant_letter'])) {
                    $subplant_totals[$row_sub['subplant_letter']] = $row_sub['total'];
                }
            }

            // Baris Total SJ
            $colIndex = 0;
            
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
            $objPHPExcel->getActiveSheet()->mergeCells(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris . ':' . PHPExcel_Cell::stringFromColumnIndex($colIndex + 5) . $baris);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris . ':' . PHPExcel_Cell::stringFromColumnIndex($colIndex + 5) . $baris)->applyFromArray($styleOriJml);
            $colIndex += 6;
            
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $total_sj['total_exp']);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $colIndex++;
            
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $total_sj['total_eco']);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $colIndex++;
            
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $total_sj['total_jumlah']);
            $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $colIndex++;
            
            // Skip DO, PO, NO.CONT, EXPEDISI, TIPE KIRIMAN, KETERANGAN
            $colIndex += 6;
            
            // Skip SHADING
            $colIndex += 1;
            
            // Total per subplant
            foreach ($subplant_list as $letter) {
                $value = isset($subplant_totals[$letter]) ? $subplant_totals[$letter] : 0;
                $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, $value);
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getNumberFormat()->setFormatCode("#,##0");
                $sheet->getStyle(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
                $colIndex++;
            }
            
            // TIMBANGAN & KONDISI (kosong untuk total)
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');
            $colIndex++;
            $objPHPExcel->setActiveSheetIndex(0)->setCellValue(PHPExcel_Cell::stringFromColumnIndex($colIndex) . $baris, '');

            $startCol = 'A';
            $endCol = PHPExcel_Cell::stringFromColumnIndex($colIndex - 1);
            $sheet->getStyle($startCol . $baris . ':' . $endCol . $baris)->applyFromArray($styleOriJml);
            $sheet->getStyle("G" . $baris . ":I" . $baris)->getNumberFormat()->setFormatCode("#,##0");

            $baris++;
            
            // ========== TAMBAHKAN 1 BARIS KOSONG SETELAH TOTAL SJ ==========
            $baris++;
        }
    }

    $objPHPExcel->getActiveSheet()->setTitle('Sheet');

    // Set active sheet
    $objPHPExcel->setActiveSheetIndex(0);

    // Header untuk download
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Realisasi_Pabrik_' . date('Ymd', strtotime($tglawal)) . '_sampai_' . date('Ymd', strtotime($tglakhir)) . '.xlsx"');
    header('Cache-Control: max-age=0');
    header('Cache-Control: max-age=1');
    header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
    header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    header('Cache-Control: cache, must-revalidate');
    header('Pragma: public');

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    exit();
}
?>