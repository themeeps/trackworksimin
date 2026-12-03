<?php
	require_once "../config.php";
    require_once "../fungsi.php";
	require_once "../Classes/PHPExcel.php";

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getActiveSheet()->getStyle("A1:H1")->getFont()->setBold(true);

    $bulan    = $_GET['bln'];
    $tahun    = $_GET['thn'];
    $users    = $_GET['usr'];

    $bln_angka = bulanKeAngka($_GET['bln']);

    $fltr = '';
    if($_SESSION['role'] == 'USER') {
        $fltr .="AND a.user_created = '".$users."'";
    }

    $fltradm = '';
    
    if($users == 'mayvitia') {
        $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.user_created = '".$users."' AND a.bln_poid = '".$bln_angka."' AND a.thn_po = '".$tahun."' AND c.`kode_region` NOT IN ('NCSA') GROUP BY c.`nama_region`");
    } else {
        $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.user_created = '".$users."' AND a.bln_poid = '".$bln_angka."' AND a.thn_po = '".$tahun."' GROUP BY c.`nama_region`");
    }
    
    $i=0;
    while ($data_region = mysqli_fetch_array($region)) {

        if($users == 'mayvitia') {
            if($data_region['kode_region'] == 'SLWS') {
                $fltradm = "AND b.kode_region IN ('SLWS','NCSA')";
            } else {
                $fltradm = "AND b.kode_region = '".$data_region['kode_region']."'";
            }
        } else {
            $fltradm = "AND b.kode_region = '".$data_region['kode_region']."'";
        }
        
        // Add new sheet
        $objWorkSheet = $objPHPExcel->createSheet($i); //Setting index when creating

        // Kuning
        $styleTipe = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => 'f7d21c')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => true,
                    'size' => 10,
                    'color' => array('rgb' => '000000'),
                    'name'  => 'Arial')
        );

        // Abu Abu
        $styleTipe2 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '636060')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => true,
                    'size' => 10,
                    'color' => array('rgb' => 'FFFFFF'),
                    'name'  => 'Arial')
        );

        // Hijau
        $styleTipe3 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '0c7c49')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => true,
                    'size' => 10,
                    'color' => array('rgb' => 'FFFFFF'),
                    'name'  => 'Arial')
        );

        // Blue
        $styleTipe4 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => '337ab7')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => true,
                    'size' => 10,
                    'color' => array('rgb' => 'FFFFFF'),
                    'name'  => 'Arial')
        );

        // Abu Abu Muda
        $styleTipe5 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => 'd2d6de')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => true,
                    'size' => 10,
                    'color' => array('rgb' => '000000'),
                    'name'  => 'Arial')
        );

        // Putih
        $styleTipe6 = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
            'fill'      => array(
                            'type' => PHPExcel_Style_Fill::FILL_SOLID,
                            'color' => array('rgb' => 'FFFFFF')),
            'borders' => array(
                    'allborders' => array(
                    'style' => PHPExcel_Style_Border::BORDER_THIN
                    )),
            'font' => array(
                    'bold' => false,
                    'size' => 10,
                    'color' => array('rgb' => '000000'),
                    'name'  => 'Arial')
        );

        $uk = array(
            'font' => array(
                    'bold' => true,
                    'size' => 14,
                    'color' => array('rgb' => '000000'),
                    'name'  => 'Arial')
        );

        $objPHPExcel->setActiveSheetIndex($i)
            ->setCellValue('B1', ''.$users.'')
            ->setCellValue('B4', ''.$bulan.' '.$tahun.'');

        // Merge Cell
        $objPHPExcel->setActiveSheetIndex($i)
            ->mergeCells('B6:B7')
            ->mergeCells('C6:C7')
            ->mergeCells('D6:D7')
            ->mergeCells('E6:G6')
            ->mergeCells('H6:J6')
            ->mergeCells('K6:M6')
            ->mergeCells('N6:P6')
            ->mergeCells('Q6:S6')
            ->mergeCells('T6:V6')
            ->mergeCells('W6:Y6')
            ->mergeCells('Z6:AB6')
            ->mergeCells('AC6:AE6')
            ->mergeCells('AF6:AH6')
            ->mergeCells('AI6:AK6')
            ->mergeCells('AL6:AN6')
            ->mergeCells('AO6:AQ6')
            ->mergeCells('AR6:AT6')
            ->mergeCells('AU6:AW6')
            ->mergeCells('AX6:AZ6')
            ->mergeCells('BA6:BC6')
            ->mergeCells('BD6:BF6')
            ->mergeCells('BG6:BI6')
            ->mergeCells('BJ6:BL6')
            ->mergeCells('BM6:BO6')
            ->mergeCells('BP6:BR6')
            ->mergeCells('BS6:BU6')
            ->mergeCells('BV6:BW6');


        $sheet       = $objPHPExcel->getActiveSheet($i);
        $sheet->getStyle("B6:D6")->applyFromArray($styleTipe);
        $sheet->getStyle("B7:D7")->applyFromArray($styleTipe);

        $sheet->getStyle("E6:BU6")->applyFromArray($styleTipe2);
        $sheet->getStyle("E7:BU7")->applyFromArray($styleTipe2);

        $sheet->getStyle("BV6:BW6")->applyFromArray($styleTipe3);
        $sheet->getStyle("BV7:BW7")->applyFromArray($styleTipe3);

        $sheet->getStyle("BX6:BX7")->applyFromArray($styleTipe4);

        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth("10");

        $objPHPExcel->setActiveSheetIndex($i)
            ->setCellValue('B6', 'No')
            ->setCellValue('C6', 'Daerah')
            ->setCellValue('D6', 'Nama Customer')
            ->setCellValue('E6', 'UND 25x25')
            ->setCellValue('H6', 'UND 25x40')
            ->setCellValue('K6', 'UND 25x50')
            ->setCellValue('N6', 'UND 30x60')
            ->setCellValue('Q6', 'UDR 30x60')
            ->setCellValue('T6', 'UND 40x40')
            ->setCellValue('W6', 'UDR 40x40')
            ->setCellValue('Z6', 'UND 50x50')
            ->setCellValue('AC6', 'UDR 50x50')
            ->setCellValue('AF6', 'ADI 40x40')
            ->setCellValue('AI6', 'ADR 40x40')
            ->setCellValue('AL6', 'ARW 40x40')
            ->setCellValue('AO6', 'ARR 40x40')
            ->setCellValue('AR6', 'ANR 60x60')
            ->setCellValue('AU6', 'ANS 60x60')
            ->setCellValue('AX6', 'UNO 25x25')
            ->setCellValue('BA6', 'UNO 25x40')
            ->setCellValue('BD6', 'UNO 60x60')
            ->setCellValue('BG6', 'UNO 80x80')
            ->setCellValue('BJ6', 'GLO 25x40')
            ->setCellValue('BM6', 'GLO 50x50')
            ->setCellValue('BP6', 'UDR 60x60')
            ->setCellValue('BS6', 'ANS 60x120')
            ->setCellValue('BV6', 'TOTAL')
            ->setCellValue('BX6', 'Total Exc ARNA')

            ->setCellValue('B7', 'Target')
            ->setCellValue('C7', 'Real')
            ->setCellValue('D7', '%')
            ->setCellValue('E7', 'Target')
            ->setCellValue('F7', 'Real')
            ->setCellValue('G7', '%')
            ->setCellValue('H7', 'Target')
            ->setCellValue('I7', 'Real')
            ->setCellValue('J7', '%')
            ->setCellValue('K7', 'Target')
            ->setCellValue('L7', 'Real')
            ->setCellValue('M7', '%')
            ->setCellValue('N7', 'Target')
            ->setCellValue('O7', 'Real')
            ->setCellValue('P7', '%')
            ->setCellValue('Q7', 'Target')
            ->setCellValue('R7', 'Real')
            ->setCellValue('S7', '%')
            ->setCellValue('T7', 'Target')
            ->setCellValue('U7', 'Real')
            ->setCellValue('V7', '%')
            ->setCellValue('W7', 'Target')
            ->setCellValue('X7', 'Real')
            ->setCellValue('Y7', '%')
            ->setCellValue('Z7', 'Target')
            ->setCellValue('AA7', 'Real')
            ->setCellValue('AB7', '%')
            ->setCellValue('AC7', 'Target')
            ->setCellValue('AD7', 'Real')
            ->setCellValue('AE7', '%')
            ->setCellValue('AF7', 'Target')
            ->setCellValue('AG7', 'Real')
            ->setCellValue('AH7', '%')    
            ->setCellValue('AI7', 'Target')
            ->setCellValue('AJ7', 'Real')
            ->setCellValue('AK7', '%')
            ->setCellValue('AL7', 'Target')
            ->setCellValue('AM7', 'Real')
            ->setCellValue('AN7', '%')
            ->setCellValue('AO7', 'Target')
            ->setCellValue('AP7', 'Real')
            ->setCellValue('AQ7', '%')
            ->setCellValue('AR7', 'Target')
            ->setCellValue('AS7', 'Real')
            ->setCellValue('AT7', '%')
            ->setCellValue('AU7', 'Target')
            ->setCellValue('AV7', 'Real')
            ->setCellValue('AW7', '%')
            ->setCellValue('AX7', 'Target')
            ->setCellValue('AY7', 'Real')
            ->setCellValue('AZ7', '%')
            ->setCellValue('BA7', 'Target')
            ->setCellValue('BB7', 'Real')
            ->setCellValue('BC7', '%')
            ->setCellValue('BD7', 'Target')
            ->setCellValue('BE7', 'Real')
            ->setCellValue('BF7', '%')
            ->setCellValue('BG7', 'Target')
            ->setCellValue('BH7', 'Real')
            ->setCellValue('BI7', '%')
            ->setCellValue('BJ7', 'Target')
            ->setCellValue('BK7', 'Real')
            ->setCellValue('BL7', '%')
            ->setCellValue('BM7', 'Target')
            ->setCellValue('BN7', 'Real')
            ->setCellValue('BO7', '%')
            ->setCellValue('BP7', 'Target')
            ->setCellValue('BQ7', 'Real')
            ->setCellValue('BR7', '%')
            ->setCellValue('BS7', 'Target')
            ->setCellValue('BT7', 'Real')
            ->setCellValue('BU7', '%')
            ->setCellValue('BV7', 'Target')
            ->setCellValue('BW7', 'Real')
            ->setCellValue('BX7', 'Real');

        $sql_cabang = mysqli_query($con,"SELECT 
            a.id_po_detail, 
            a.bln_poid, 
            b.nama_cabang, 
            b.kode_region,
            a.daerah, 
            SUM(CASE WHEN e.nama_ukuran = 'UND 25x25' THEN c.total ELSE 0 END) AS ukuran_1,
            SUM(CASE WHEN e.nama_ukuran = 'UND 25x40' THEN c.total ELSE 0 END) AS ukuran_2,
            SUM(CASE WHEN e.nama_ukuran = 'UND 25x50' THEN c.total ELSE 0 END) AS ukuran_3,
            SUM(CASE WHEN e.nama_ukuran = 'UND 30x60' THEN c.total ELSE 0 END) AS ukuran_4,
            SUM(CASE WHEN e.nama_ukuran = 'UDR 30x60' THEN c.total ELSE 0 END) AS ukuran_5,
            SUM(CASE WHEN e.nama_ukuran = 'UND 40x40' THEN c.total ELSE 0 END) AS ukuran_6,
            SUM(CASE WHEN e.nama_ukuran = 'UDR 40x40' THEN c.total ELSE 0 END) AS ukuran_7,
            SUM(CASE WHEN e.nama_ukuran = 'UND 50x50' THEN c.total ELSE 0 END) AS ukuran_8,
            SUM(CASE WHEN e.nama_ukuran = 'UDR 50x50' THEN c.total ELSE 0 END) AS ukuran_9,
            SUM(CASE WHEN e.nama_ukuran = 'ADI 40x40' THEN c.total ELSE 0 END) AS ukuran_10,
            SUM(CASE WHEN e.nama_ukuran = 'ADR 40x40' THEN c.total ELSE 0 END) AS ukuran_11,
            SUM(CASE WHEN e.nama_ukuran = 'ARW 40x40' THEN c.total ELSE 0 END) AS ukuran_12,
            SUM(CASE WHEN e.nama_ukuran = 'ARR 40x40' THEN c.total ELSE 0 END) AS ukuran_13,
            SUM(CASE WHEN e.nama_ukuran = 'ANR 60x60' THEN c.total ELSE 0 END) AS ukuran_14,
            SUM(CASE WHEN e.nama_ukuran = 'ANS 60x60' THEN c.total ELSE 0 END) AS ukuran_15,
            SUM(CASE WHEN e.nama_ukuran = 'UNO 25x25' THEN c.total ELSE 0 END) AS ukuran_16,
            SUM(CASE WHEN e.nama_ukuran = 'UNO 25x40' THEN c.total ELSE 0 END) AS ukuran_17,
            SUM(CASE WHEN e.nama_ukuran = 'UNO 60x60' THEN c.total ELSE 0 END) AS ukuran_18,
            SUM(CASE WHEN e.nama_ukuran = 'UNO 80x80' THEN c.total ELSE 0 END) AS ukuran_19,
            SUM(CASE WHEN e.nama_ukuran = 'GLO 25x40' THEN c.total ELSE 0 END) AS ukuran_20,
            SUM(CASE WHEN e.nama_ukuran = 'GLO 50x50' THEN c.total ELSE 0 END) AS ukuran_21,
            SUM(CASE WHEN e.nama_ukuran = 'UDR 60x60' THEN c.total ELSE 0 END) AS ukuran_22,
            SUM(CASE WHEN e.nama_ukuran = 'ANS 60x120' THEN c.total ELSE 0 END) AS ukuran_23
        FROM 
            tbl_po_detail a
        JOIN 
            tbl_cabang b ON a.daerah = b.kode_cabang
        JOIN 
            tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
        JOIN 
            tbl_barang d ON c.id_barang = d.id_barang
        JOIN 
            tbl_ukuran e ON d.id_ukuran = e.id_ukuran
        WHERE 
            a.tujuan = 'BLK'
            AND a.user_created = '".$users."'
            AND a.bln_poid = '".$bln_angka."'
            AND a.thn_po = '".$tahun."'
            $fltradm
        GROUP BY 
            b.nama_cabang, 
            a.daerah
        ORDER BY 
            b.nama_cabang ASC");
        
            if(mysqli_num_rows($sql_cabang) > 0) {
                $baris = 7;
                while($data_cabang = mysqli_fetch_array($sql_cabang)) {
                    $total_1 = 0;
                    $total_2 = 0;
                    $total_3 = 0;
                    $total_4 = 0;
                    $total_5 = 0;
                    $total_6 = 0;
                    $total_7 = 0;
                    $total_8 = 0;
                    $total_9 = 0;
                    $total_10 = 0;
                    $total_11 = 0;
                    $total_12 = 0;
                    $total_13 = 0;
                    $total_14 = 0;
                    $total_15 = 0;
                    $total_16 = 0;
                    $total_17 = 0;
                    $total_18 = 0;
                    $total_19 = 0;
                    $total_20 = 0;
                    $total_21 = 0;
                    $total_22 = 0;
                    $total_23 = 0;
                    $total_real = 0;
                    $total_exc = 0;
                    $total_real2 = 0;
                    $total_exc2 = 0;
                    $sql_laporan = mysqli_query($con, "SELECT 
                        a.id_customer, 
                        a.nama_cabang, 
                        a.nama_customer, 
                        a.bln_poid, 
                        
                        -- Realisasi (ukuran) pakai IFNULL
                        IFNULL(a.ukuran_1, 0) AS ukuran_1,
                        IFNULL(a.ukuran_2, 0) AS ukuran_2,
                        IFNULL(a.ukuran_3, 0) AS ukuran_3,
                        IFNULL(a.ukuran_4, 0) AS ukuran_4,
                        IFNULL(a.ukuran_5, 0) AS ukuran_5,
                        IFNULL(a.ukuran_6, 0) AS ukuran_6,
                        IFNULL(a.ukuran_7, 0) AS ukuran_7,
                        IFNULL(a.ukuran_8, 0) AS ukuran_8,
                        IFNULL(a.ukuran_9, 0) AS ukuran_9,
                        IFNULL(a.ukuran_10, 0) AS ukuran_10,
                        IFNULL(a.ukuran_11, 0) AS ukuran_11,
                        IFNULL(a.ukuran_12, 0) AS ukuran_12,
                        IFNULL(a.ukuran_13, 0) AS ukuran_13,
                        IFNULL(a.ukuran_14, 0) AS ukuran_14,
                        IFNULL(a.ukuran_15, 0) AS ukuran_15,
                        IFNULL(a.ukuran_16, 0) AS ukuran_16,
                        IFNULL(a.ukuran_17, 0) AS ukuran_17,
                        IFNULL(a.ukuran_18, 0) AS ukuran_18,
                        IFNULL(a.ukuran_19, 0) AS ukuran_19,
                        IFNULL(a.ukuran_20, 0) AS ukuran_20,
                        IFNULL(a.ukuran_21, 0) AS ukuran_21,
                        IFNULL(a.ukuran_22, 0) AS ukuran_22,
                        IFNULL(a.ukuran_23, 0) AS ukuran_23,

                        -- Exc (ukuran_exc) juga pakai IFNULL
                        IFNULL(b.ukuran_exc_1, 0) AS ukuran_exc_1,
                        IFNULL(b.ukuran_exc_2, 0) AS ukuran_exc_2,
                        IFNULL(b.ukuran_exc_3, 0) AS ukuran_exc_3,
                        IFNULL(b.ukuran_exc_4, 0) AS ukuran_exc_4,
                        IFNULL(b.ukuran_exc_5, 0) AS ukuran_exc_5,
                        IFNULL(b.ukuran_exc_6, 0) AS ukuran_exc_6,
                        IFNULL(b.ukuran_exc_7, 0) AS ukuran_exc_7,
                        IFNULL(b.ukuran_exc_8, 0) AS ukuran_exc_8,
                        IFNULL(b.ukuran_exc_9, 0) AS ukuran_exc_9,
                        IFNULL(b.ukuran_exc_10, 0) AS ukuran_exc_10,
                        IFNULL(b.ukuran_exc_11, 0) AS ukuran_exc_11,
                        IFNULL(b.ukuran_exc_12, 0) AS ukuran_exc_12,
                        IFNULL(b.ukuran_exc_13, 0) AS ukuran_exc_13,
                        IFNULL(b.ukuran_exc_14, 0) AS ukuran_exc_14,
                        IFNULL(b.ukuran_exc_15, 0) AS ukuran_exc_15,
                        IFNULL(b.ukuran_exc_16, 0) AS ukuran_exc_16,
                        IFNULL(b.ukuran_exc_17, 0) AS ukuran_exc_17,
                        IFNULL(b.ukuran_exc_18, 0) AS ukuran_exc_18,
                        IFNULL(b.ukuran_exc_19, 0) AS ukuran_exc_19,
                        IFNULL(b.ukuran_exc_20, 0) AS ukuran_exc_20,
                        IFNULL(b.ukuran_exc_21, 0) AS ukuran_exc_21,
                        IFNULL(b.ukuran_exc_22, 0) AS ukuran_exc_22,
                        IFNULL(b.ukuran_exc_23, 0) AS ukuran_exc_23,

                        -- Total realisasi
                        (
                            IFNULL(a.ukuran_1, 0) + IFNULL(a.ukuran_2, 0) + IFNULL(a.ukuran_3, 0) +
                            IFNULL(a.ukuran_4, 0) + IFNULL(a.ukuran_5, 0) + IFNULL(a.ukuran_6, 0) +
                            IFNULL(a.ukuran_7, 0) + IFNULL(a.ukuran_8, 0) + IFNULL(a.ukuran_9, 0) +
                            IFNULL(a.ukuran_10, 0) + IFNULL(a.ukuran_11, 0) + IFNULL(a.ukuran_12, 0) +
                            IFNULL(a.ukuran_13, 0) + IFNULL(a.ukuran_14, 0) + IFNULL(a.ukuran_15, 0) +
                            IFNULL(a.ukuran_16, 0) + IFNULL(a.ukuran_17, 0) + IFNULL(a.ukuran_18, 0) +
                            IFNULL(a.ukuran_19, 0) + IFNULL(a.ukuran_20, 0) +IFNULL(a.ukuran_21, 0) +
                            IFNULL(a.ukuran_22, 0) + IFNULL(a.ukuran_23, 0)
                        ) AS total_real,

                        -- Total exc
                        (
                            IFNULL(b.ukuran_exc_1, 0) + IFNULL(b.ukuran_exc_2, 0) + IFNULL(b.ukuran_exc_3, 0) +
                            IFNULL(b.ukuran_exc_4, 0) + IFNULL(b.ukuran_exc_5, 0) + IFNULL(b.ukuran_exc_6, 0) +
                            IFNULL(b.ukuran_exc_7, 0) + IFNULL(b.ukuran_exc_8, 0) + IFNULL(b.ukuran_exc_9, 0) +
                            IFNULL(b.ukuran_exc_10, 0) + IFNULL(b.ukuran_exc_11, 0) + IFNULL(b.ukuran_exc_12, 0) +
                            IFNULL(b.ukuran_exc_13, 0) + IFNULL(b.ukuran_exc_14, 0) + IFNULL(b.ukuran_exc_15, 0) +
                            IFNULL(b.ukuran_exc_16, 0) + IFNULL(b.ukuran_exc_17, 0) + IFNULL(b.ukuran_exc_18, 0) +
                            IFNULL(b.ukuran_exc_19, 0) + IFNULL(b.ukuran_exc_20, 0) + IFNULL(b.ukuran_exc_21, 0) +
                            IFNULL(b.ukuran_exc_22, 0) + IFNULL(b.ukuran_exc_23, 0)
                        ) AS total_exc FROM(SELECT 
                        b.id_customer, 
                        b.nama_cabang, 
                        b.nama_customer, 
                        b.bln_poid, 
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_1,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_2,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_3,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_4,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_5,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_6,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_7,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_8,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_9,
                        SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_10,
                        SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_11,
                        SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_12,
                        SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_13,
                        SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_14,
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_15,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_16,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_17,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 25x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_18,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_19,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_20,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_21,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_22,
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_23
                    FROM 
                        (
                            SELECT * 
                            FROM tbl_ukuran 
                            ORDER BY nama_ukuran, kategori ASC
                        ) AS a
                    LEFT JOIN 
                        (
                            SELECT DISTINCT
                                a.id_customer,
                                b.nama_cabang, 
                                f.nama_customer,
                                a.bln_poid,
                                SUM(c.total) AS tot_ukuran_1,
                                e.nama_ukuran
                            FROM tbl_po_detail a
                            JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                            JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                            JOIN tbl_barang d ON c.id_barang = d.id_barang
                            JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                            JOIN tbl_customer f ON a.id_customer = f.id_customer
                            WHERE a.tujuan = 'BLK'
                            AND a.`user_created` = '".$users."'
                            AND a.bln_poid = '".$bln_angka."'
                            AND a.thn_po = '".$tahun."'
                            $fltradm
                            AND a.daerah = '".$data_cabang['daerah']."'
                            GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer, a.bln_poid
                        ) AS b 
                    ON a.nama_ukuran = b.nama_ukuran
                    GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                    ORDER BY b.id_customer ASC
                    ) AS a 
                LEFT JOIN(
                    SELECT 
                        b.id_customer, 
                        b.nama_cabang, 
                        b.nama_customer, 
                        b.bln_poid, 
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_1,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_2,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_3,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_4,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_5,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_6,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_7,
                        SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_8,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_9,
                        SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_10,
                        SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_11,
                        SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_12,
                        SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_13,
                        SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_14,
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_15,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_16,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_17,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_18,
                        SUM(CASE WHEN a.nama_ukuran = 'UNO 80x80' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_19,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_20,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_21,
                        SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_22,
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_23
                    FROM 
                        (
                            SELECT * 
                            FROM tbl_ukuran 
                            ORDER BY nama_ukuran, kategori ASC
                        ) AS a
                    LEFT JOIN 
                        (
                            SELECT DISTINCT
                                a.id_customer,
                                b.nama_cabang, 
                                f.nama_customer,
                                a.bln_poid,
                                SUM(c.total) AS tot_ukuran_1,
                                e.nama_ukuran
                            FROM tbl_po_detail a
                            JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                            JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                            JOIN tbl_barang d ON c.id_barang = d.id_barang
                            JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                            JOIN tbl_customer f ON a.id_customer = f.id_customer
                            WHERE a.tujuan = 'BLK'
                            AND a.`user_created` = '".$users."'
                            AND a.bln_poid = '".$bln_angka."'
                            AND a.thn_po = '".$tahun."'
                            $fltradm
                            AND a.daerah = '".$data_cabang['daerah']."'
                            AND e.kategori IN ('Arwana','UNO')
                            GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer, a.bln_poid
                        ) AS b 
                    ON a.nama_ukuran = b.nama_ukuran
                    GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                    ORDER BY b.id_customer ASC) AS b ON a.id_customer = b.id_customer");

                    if(mysqli_num_rows($sql_laporan) > 0) {
                        $no = 1;
                        $baris = $baris + 1;
                        while($list = mysqli_fetch_array($sql_laporan)) {

                            $sheet->getStyle("E".$baris.":BX".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                            $sheet->getStyle("B".$baris.":BX".$baris."")->applyFromArray($styleTipe6);

                            //Start adding next sheets
                            $objPHPExcel->setActiveSheetIndex($i)
                                ->setCellValue('B'.$baris.'', ''.$no++.'')
                                ->setCellValue('C'.$baris.'', ''.strtoupper($list['nama_cabang']).'')
                                ->setCellValue('D'.$baris.'', ''.$list['nama_customer'].'')
                                ->setCellValue('E'.$baris.'', '0')
                                ->setCellValue('F'.$baris.'', ''.$list['ukuran_1'].'')
                                ->setCellValue('G'.$baris.'', '0')

                                ->setCellValue('H'.$baris.'', '0')
                                ->setCellValue('I'.$baris.'', ''.$list['ukuran_2'].'')
                                ->setCellValue('J'.$baris.'', '0')

                                ->setCellValue('K'.$baris.'', '0')
                                ->setCellValue('L'.$baris.'', ''.$list['ukuran_3'].'')
                                ->setCellValue('M'.$baris.'', '0')

                                ->setCellValue('N'.$baris.'', '0')
                                ->setCellValue('O'.$baris.'', ''.$list['ukuran_4'].'')
                                ->setCellValue('P'.$baris.'', '0')

                                ->setCellValue('Q'.$baris.'', '0')
                                ->setCellValue('R'.$baris.'', ''.$list['ukuran_5'].'')
                                ->setCellValue('S'.$baris.'', '0')

                                ->setCellValue('T'.$baris.'', '0')
                                ->setCellValue('U'.$baris.'', ''.$list['ukuran_6'].'')
                                ->setCellValue('V'.$baris.'', '0')

                                ->setCellValue('W'.$baris.'', '0')
                                ->setCellValue('X'.$baris.'', ''.$list['ukuran_7'].'')
                                ->setCellValue('Y'.$baris.'', '0')

                                ->setCellValue('Z'.$baris.'', '0')
                                ->setCellValue('AA'.$baris.'', ''.$list['ukuran_8'].'')
                                ->setCellValue('AB'.$baris.'', '0')

                                ->setCellValue('AC'.$baris.'', '0')
                                ->setCellValue('AD'.$baris.'', ''.$list['ukuran_9'].'')
                                ->setCellValue('AE'.$baris.'', '0')

                                ->setCellValue('AF'.$baris.'', '0')
                                ->setCellValue('AG'.$baris.'', ''.$list['ukuran_10'].'')
                                ->setCellValue('AH'.$baris.'', '0')  

                                ->setCellValue('AI'.$baris.'', '0')
                                ->setCellValue('AJ'.$baris.'', ''.$list['ukuran_11'].'')
                                ->setCellValue('AK'.$baris.'', '0')

                                ->setCellValue('AL'.$baris.'', '0')
                                ->setCellValue('AM'.$baris.'', ''.$list['ukuran_12'].'')
                                ->setCellValue('AN'.$baris.'', '0')

                                ->setCellValue('AO'.$baris.'', '0')
                                ->setCellValue('AP'.$baris.'', ''.$list['ukuran_13'].'')
                                ->setCellValue('AQ'.$baris.'', '0')

                                ->setCellValue('AR'.$baris.'', '0')
                                ->setCellValue('AS'.$baris.'', ''.$list['ukuran_14'].'')
                                ->setCellValue('AT'.$baris.'', '0')

                                ->setCellValue('AU'.$baris.'', '0')
                                ->setCellValue('AV'.$baris.'', ''.$list['ukuran_15'].'')
                                ->setCellValue('AW'.$baris.'', '0')

                                ->setCellValue('AX'.$baris.'', '0')
                                ->setCellValue('AY'.$baris.'', ''.$list['ukuran_16'].'')
                                ->setCellValue('AZ'.$baris.'', '0')

                                ->setCellValue('BA'.$baris.'', '0')
                                ->setCellValue('BB'.$baris.'', ''.$list['ukuran_17'].'')
                                ->setCellValue('BC'.$baris.'', '0')

                                ->setCellValue('BD'.$baris.'', '0')
                                ->setCellValue('BE'.$baris.'', ''.$list['ukuran_18'].'')
                                ->setCellValue('BF'.$baris.'', '0')

                                ->setCellValue('BG'.$baris.'', '0')
                                ->setCellValue('BH'.$baris.'', ''.$list['ukuran_19'].'')
                                ->setCellValue('BI'.$baris.'', '0')
                                
                                ->setCellValue('BJ'.$baris.'', '0')
                                ->setCellValue('BK'.$baris.'', ''.$list['ukuran_20'].'')
                                ->setCellValue('BL'.$baris.'', '0')
                                
                                ->setCellValue('BM'.$baris.'', '0')
                                ->setCellValue('BN'.$baris.'', ''.$list['ukuran_21'].'')
                                ->setCellValue('BO'.$baris.'', '0')

                                ->setCellValue('BP'.$baris.'', '0')
                                ->setCellValue('BQ'.$baris.'', ''.$list['ukuran_22'].'')
                                ->setCellValue('BR'.$baris.'', '0')

                                ->setCellValue('BS'.$baris.'', '0')
                                ->setCellValue('BT'.$baris.'', ''.$list['ukuran_23'].'')
                                ->setCellValue('BU'.$baris.'', '0')

                                ->setCellValue('BV'.$baris.'', '0')
                                ->setCellValue('BW'.$baris.'', ''.$list['total_real'].'')

                                ->setCellValue('BX'.$baris.'', ''.$list['total_exc'].'');

                        $baris++;

                        $total_1 += $list['ukuran_1'];
                        $total_2 += $list['ukuran_2'];
                        $total_3 += $list['ukuran_3'];
                        $total_4 += $list['ukuran_4'];
                        $total_5 += $list['ukuran_5'];
                        $total_6 += $list['ukuran_6'];
                        $total_7 += $list['ukuran_7'];
                        $total_8 += $list['ukuran_8'];
                        $total_9 += $list['ukuran_9'];
                        $total_10 += $list['ukuran_10'];
                        $total_11 += $list['ukuran_11'];    
                        $total_12 += $list['ukuran_12'];
                        $total_13 += $list['ukuran_13'];
                        $total_14 += $list['ukuran_14'];
                        $total_15 += $list['ukuran_15'];
                        $total_16 += $list['ukuran_16'];
                        $total_17 += $list['ukuran_17'];
                        $total_18 += $list['ukuran_18'];
                        $total_19 += $list['ukuran_19'];
                        $total_20 += $list['ukuran_20'];
                        $total_21 += $list['ukuran_21'];
                        $total_22 += $list['ukuran_22'];
                        $total_23 += $list['ukuran_23'];
                        $total_real2 += $list['total_real'];
                        $total_exc2 += $list['total_exc'];
                    }

                        $baris = $baris;

                        $objPHPExcel->setActiveSheetIndex($i)->mergeCells('C'.$baris.':D'.$baris.'');
                        $sheet->getStyle("B".$baris.":BX".$baris."")->applyFromArray($styleTipe5);
                        $sheet->getStyle("E".$baris.":BX".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                        $objPHPExcel->setActiveSheetIndex($i)
                            ->setCellValue('B'.$baris.'', '')
                            ->setCellValue('C'.$baris.'', ''.strtoupper($data_cabang['nama_cabang']).'')
                            ->setCellValue('D'.$baris.'', '')
                            ->setCellValue('E'.$baris.'', '0')
                            ->setCellValue('F'.$baris.'', ''.$total_1.'')
                            ->setCellValue('G'.$baris.'', '0')

                            ->setCellValue('H'.$baris.'', '0')
                            ->setCellValue('I'.$baris.'', ''.$total_2.'')
                            ->setCellValue('J'.$baris.'', '0')

                            ->setCellValue('K'.$baris.'', '0')
                            ->setCellValue('L'.$baris.'', ''.$total_3.'')
                            ->setCellValue('M'.$baris.'', '0')

                            ->setCellValue('N'.$baris.'', '0')
                            ->setCellValue('O'.$baris.'', ''.$total_4.'')
                            ->setCellValue('P'.$baris.'', '0')

                            ->setCellValue('Q'.$baris.'', '0')
                            ->setCellValue('R'.$baris.'', ''.$total_5.'')
                            ->setCellValue('S'.$baris.'', '0')

                            ->setCellValue('T'.$baris.'', '0')
                            ->setCellValue('U'.$baris.'', ''.$total_6.'')
                            ->setCellValue('V'.$baris.'', '0')

                            ->setCellValue('W'.$baris.'', '0')
                            ->setCellValue('X'.$baris.'', ''.$total_7.'')
                            ->setCellValue('Y'.$baris.'', '0')

                            ->setCellValue('Z'.$baris.'', '0')
                            ->setCellValue('AA'.$baris.'', ''.$total_8.'')
                            ->setCellValue('AB'.$baris.'', '0')

                            ->setCellValue('AC'.$baris.'', '0')
                            ->setCellValue('AD'.$baris.'', ''.$total_9.'')
                            ->setCellValue('AE'.$baris.'', '0')

                            ->setCellValue('AF'.$baris.'', '0')
                            ->setCellValue('AG'.$baris.'', ''.$total_10.'')
                            ->setCellValue('AH'.$baris.'', '0')  

                            ->setCellValue('AI'.$baris.'', '0')
                            ->setCellValue('AJ'.$baris.'', ''.$total_11.'')
                            ->setCellValue('AK'.$baris.'', '0')

                            ->setCellValue('AL'.$baris.'', '0')
                            ->setCellValue('AM'.$baris.'', ''.$total_12.'')
                            ->setCellValue('AN'.$baris.'', '0')

                            ->setCellValue('AO'.$baris.'', '0')
                            ->setCellValue('AP'.$baris.'', ''.$total_13.'')
                            ->setCellValue('AQ'.$baris.'', '0')

                            ->setCellValue('AR'.$baris.'', '0')
                            ->setCellValue('AS'.$baris.'', ''.$total_14.'')
                            ->setCellValue('AT'.$baris.'', '0')

                            ->setCellValue('AU'.$baris.'', '0')
                            ->setCellValue('AV'.$baris.'', ''.$total_15.'')
                            ->setCellValue('AW'.$baris.'', '0')

                            ->setCellValue('AX'.$baris.'', '0')
                            ->setCellValue('AY'.$baris.'', ''.$total_16.'')
                            ->setCellValue('AZ'.$baris.'', '0')

                            ->setCellValue('BA'.$baris.'', '0')
                            ->setCellValue('BB'.$baris.'', ''.$total_17.'')
                            ->setCellValue('BC'.$baris.'', '0')

                            ->setCellValue('BD'.$baris.'', '0')
                            ->setCellValue('BE'.$baris.'', ''.$total_18.'')
                            ->setCellValue('BF'.$baris.'', '0')

                            ->setCellValue('BG'.$baris.'', '0')
                            ->setCellValue('BH'.$baris.'', ''.$total_19.'')
                            ->setCellValue('BI'.$baris.'', '0')
                            
                            ->setCellValue('BJ'.$baris.'', '0')
                            ->setCellValue('BK'.$baris.'', ''.$total_20.'')
                            ->setCellValue('BL'.$baris.'', '0')
                            
                            ->setCellValue('BM'.$baris.'', '0')
                            ->setCellValue('BN'.$baris.'', ''.$total_21.'')
                            ->setCellValue('BO'.$baris.'', '0')

                            ->setCellValue('BP'.$baris.'', '0')
                            ->setCellValue('BQ'.$baris.'', ''.$total_22.'')
                            ->setCellValue('BR'.$baris.'', '0')

                            ->setCellValue('BS'.$baris.'', '0')
                            ->setCellValue('BT'.$baris.'', ''.$total_23.'')
                            ->setCellValue('BU'.$baris.'', '0')

                            ->setCellValue('BV'.$baris.'', '0')
                            ->setCellValue('BW'.$baris.'', ''.$total_real2.'')

                            ->setCellValue('BX'.$baris.'', ''.$total_exc2.'');
                    }

                    // $baris++;
                }
            }

        // Rename sheet
        $objWorkSheet->setTitle($data_region['nama_region']);

        $i++;
    }

    // Redirect output to a client's web browser (Excel2007)
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Master BLK '.$bulan.' '.$tahun.'.xlsx"');
    header('Cache-Control: max-age=0');
    // If you're serving to IE 9, then the following may be needed
    header('Cache-Control: max-age=1');
    // If you're serving to IE over SSL, then the following may be needed
    header ('Expires: Mon, 26 Jul 1997 05:00:00 GMT'); // Date in the past
    header ('Last-Modified: '.gmdate('D, d M Y H:i:s').' GMT'); // always modified
    header ('Cache-Control: cache, must-revalidate'); // HTTP/1.1
    header ('Pragma: public'); // HTTP/1.0

    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    unset($objPHPExcel);
?>