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
    
    // if($users == 'mayvitia') {
    //     $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.user_created = '".$users."' AND a.bln_poid = '".$bln_angka."' AND a.thn_po = '".$tahun."' AND c.`kode_region` NOT IN ('NCSA') GROUP BY c.`nama_region`");
    // } else {
    //     $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.user_created = '".$users."' AND a.bln_poid = '".$bln_angka."' AND a.thn_po = '".$tahun."' GROUP BY c.`nama_region`");
    // }

    $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.user_created = '".$users."' AND a.bln_poid = '".$bln_angka."' AND a.thn_po = '".$tahun."' GROUP BY c.`nama_region`");
    
    $i=0;
    while ($data_region = mysqli_fetch_array($region)) {

        if($users == 'mayvitia') {
            if($data_region['kode_region'] == 'SLWS') {
                $fltradm = "AND b.kode_region IN ('SLWS','NCSA')";
            } else {
                $fltradm = "AND b.kode_region = '".$data_region['kode_region']."'";
            }
            // if($data_region['kode_region'] == 'SLWS') {
            //     $fltradm = "AND b.kode_region NOT IN ('SLWS')";
            // } else {
            //     $fltradm = "AND b.kode_region = '".$data_region['kode_region']."'";
            // }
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
            ->mergeCells('E6:H6')
            ->mergeCells('I6:L6')
            ->mergeCells('M6:P6')
            ->mergeCells('Q6:T6')
            ->mergeCells('U6:X6')
            ->mergeCells('Y6:AB6')
            ->mergeCells('AC6:AF6')
            ->mergeCells('AG6:AJ6')
            ->mergeCells('AK6:AN6')
            ->mergeCells('AO6:AR6')
            ->mergeCells('AS6:AV6')
            ->mergeCells('AW6:AZ6')
            ->mergeCells('BA6:BD6')
            ->mergeCells('BE6:BH6')
            ->mergeCells('BI6:BL6')
            ->mergeCells('BM6:BP6')
            ->mergeCells('BQ6:BT6')
            ->mergeCells('BU6:BX6')
            ->mergeCells('BY6:CB6')
            ->mergeCells('CC6:CF6')
            ->mergeCells('CG6:CJ6')
            ->mergeCells('CK6:CN6')
            ->mergeCells('CO6:CR6')
            ->mergeCells('CS6:CV6')
            ->mergeCells('CW6:CY6');


        $sheet       = $objPHPExcel->getActiveSheet($i);
        $sheet->getStyle("B6:D6")->applyFromArray($styleTipe);
        $sheet->getStyle("B7:D7")->applyFromArray($styleTipe);

        $sheet->getStyle("E6:CV6")->applyFromArray($styleTipe2);
        $sheet->getStyle("E7:CV7")->applyFromArray($styleTipe2);

        $sheet->getStyle("CW6:CY6")->applyFromArray($styleTipe3);
        $sheet->getStyle("CW7:CY7")->applyFromArray($styleTipe3);

        $sheet->getStyle("CZ6:CZ7")->applyFromArray($styleTipe4);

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
            ->setCellValue('I6', 'UND 25x40')
            ->setCellValue('M6', 'UND 25x50')
            ->setCellValue('Q6', 'UND 30x60')
            ->setCellValue('U6', 'UDR 30x60')
            ->setCellValue('Y6', 'UND 40x40')
            ->setCellValue('AC6', 'UDR 40x40')
            ->setCellValue('AG6', 'UND 50x50')
            ->setCellValue('AK6', 'UDR 50x50')
            ->setCellValue('AO6', 'ADI 40x40')
            ->setCellValue('AS6', 'ADR 40x40')
            ->setCellValue('AW6', 'ARW 40x40')
            ->setCellValue('BA6', 'ARR 40x40')
            ->setCellValue('BE6', 'ANR 60x60')
            ->setCellValue('BI6', 'ANS 60x60')
            ->setCellValue('BM6', 'UNO 25x25')
            ->setCellValue('BQ6', 'UNO 25x40')
            ->setCellValue('BU6', 'UNO 60x60')
            ->setCellValue('BY6', 'UNO 80x80')
            ->setCellValue('CC6', 'GLO 25x40')
            ->setCellValue('CG6', 'GLO 50x50')
            ->setCellValue('CK6', 'UDR 60x60')
            ->setCellValue('CO6', 'ANS 60x120')
            ->setCellValue('CS6', 'GLO 60x60')
            ->setCellValue('CW6', 'TOTAL')
            ->setCellValue('CZ6', 'Total Exc ARNA')

            // ->setCellValue('B7', 'Target')
            // ->setCellValue('C7', 'Real')
            // ->setCellValue('D7', '%')
            ->setCellValue('E7', 'Target')
            ->setCellValue('F7', 'PO')
            ->setCellValue('G7', 'Real')
            ->setCellValue('H7', '%')
            ->setCellValue('I7', 'Target')
            ->setCellValue('J7', 'PO')
            ->setCellValue('K7', 'Real')
            ->setCellValue('L7', '%')
            ->setCellValue('M7', 'Target')
            ->setCellValue('N7', 'PO')
            ->setCellValue('O7', 'Real')
            ->setCellValue('P7', '%')
            ->setCellValue('Q7', 'Target')
            ->setCellValue('R7', 'PO')
            ->setCellValue('S7', 'Real')
            ->setCellValue('T7', '%')
            ->setCellValue('U7', 'Target')
            ->setCellValue('V7', 'PO')
            ->setCellValue('W7', 'Real')
            ->setCellValue('X7', '%')
            ->setCellValue('Y7', 'Target')
            ->setCellValue('Z7', 'PO')
            ->setCellValue('AA7', 'Real')
            ->setCellValue('AB7', '%')
            ->setCellValue('AC7', 'Target')
            ->setCellValue('AD7', 'PO')
            ->setCellValue('AE7', 'Real')
            ->setCellValue('AF7', '%')
            ->setCellValue('AG7', 'Target')
            ->setCellValue('AH7', 'PO')
            ->setCellValue('AI7', 'Real')
            ->setCellValue('AJ7', '%')
            ->setCellValue('AK7', 'Target')
            ->setCellValue('AL7', 'PO')
            ->setCellValue('AM7', 'Real')
            ->setCellValue('AN7', '%')
            ->setCellValue('AO7', 'Target')
            ->setCellValue('AP7', 'PO')
            ->setCellValue('AQ7', 'Real')
            ->setCellValue('AR7', '%')
            ->setCellValue('AS7', 'Target')
            ->setCellValue('AT7', 'PO')
            ->setCellValue('AU7', 'Real')
            ->setCellValue('AV7', '%')
            ->setCellValue('AW7', 'Target')
            ->setCellValue('AX7', 'PO')
            ->setCellValue('AY7', 'Real')
            ->setCellValue('AZ7', '%')
            ->setCellValue('BA7', 'Target')
            ->setCellValue('BB7', 'PO')
            ->setCellValue('BC7', 'Real')
            ->setCellValue('BD7', '%')
            ->setCellValue('BE7', 'Target')
            ->setCellValue('BF7', 'PO')
            ->setCellValue('BG7', 'Real')
            ->setCellValue('BH7', '%')
            ->setCellValue('BI7', 'Target')
            ->setCellValue('BJ7', 'PO')
            ->setCellValue('BK7', 'Real')
            ->setCellValue('BL7', '%')
            ->setCellValue('BM7', 'Target')
            ->setCellValue('BN7', 'PO')
            ->setCellValue('BO7', 'Real')
            ->setCellValue('BP7', '%')
            ->setCellValue('BQ7', 'Target')
            ->setCellValue('BR7', 'PO')
            ->setCellValue('BS7', 'Real')
            ->setCellValue('BT7', '%')
            ->setCellValue('BU7', 'Target')
            ->setCellValue('BV7', 'PO')
            ->setCellValue('BW7', 'Real')
            ->setCellValue('BX7', '%')
            ->setCellValue('BY7', 'Target')
            ->setCellValue('BZ7', 'PO')
            ->setCellValue('CA7', 'Real')
            ->setCellValue('CB7', '%')
            ->setCellValue('CC7', 'Target')
            ->setCellValue('CD7', 'PO')
            ->setCellValue('CE7', 'Real')
            ->setCellValue('CF7', '%')
            ->setCellValue('CG7', 'Target')
            ->setCellValue('CH7', 'PO')
            ->setCellValue('CI7', 'Real')
            ->setCellValue('CJ7', '%')
            ->setCellValue('CK7', 'Target')
            ->setCellValue('CL7', 'PO')
            ->setCellValue('CM7', 'Real')
            ->setCellValue('CN7', '%')
            ->setCellValue('CO7', 'Target')
            ->setCellValue('CP7', 'PO')
            ->setCellValue('CQ7', 'Real')
            ->setCellValue('CR7', '%')
            ->setCellValue('CS7', 'Target')
            ->setCellValue('CT7', 'PO')
            ->setCellValue('CU7', 'Real')
            ->setCellValue('CV7', '%')
            ->setCellValue('CW7', 'Target')
            ->setCellValue('CX7', 'PO')
            ->setCellValue('CY7', 'Real')
            ->setCellValue('CZ7', 'Real');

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
            SUM(CASE WHEN e.nama_ukuran = 'ANS 60x120' THEN c.total ELSE 0 END) AS ukuran_23,
            SUM(CASE WHEN e.nama_ukuran = 'GLO 60x60' THEN c.total ELSE 0 END) AS ukuran_24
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
                    $total_24 = 0;

                    $target_blk_1 = 0;
                    $target_blk_2 = 0;
                    $target_blk_3 = 0;
                    $target_blk_4 = 0;
                    $target_blk_5 = 0;
                    $target_blk_6 = 0;
                    $target_blk_7 = 0;
                    $target_blk_8 = 0;
                    $target_blk_9 = 0;
                    $target_blk_10 = 0;
                    $target_blk_11 = 0;
                    $target_blk_12 = 0;
                    $target_blk_13 = 0;
                    $target_blk_14 = 0;
                    $target_blk_15 = 0;
                    $target_blk_16 = 0;
                    $target_blk_17 = 0;
                    $target_blk_18 = 0;
                    $target_blk_19 = 0;
                    $target_blk_20 = 0;
                    $target_blk_21 = 0;
                    $target_blk_22 = 0;
                    $target_blk_23 = 0;
                    $target_blk_24 = 0;

                    $total_po_1 = 0;
                    $total_po_2 = 0;
                    $total_po_3 = 0;
                    $total_po_4 = 0;
                    $total_po_5 = 0;
                    $total_po_6 = 0;
                    $total_po_7 = 0;
                    $total_po_8 = 0;
                    $total_po_9 = 0;
                    $total_po_10 = 0;
                    $total_po_11 = 0;
                    $total_po_12 = 0;
                    $total_po_13 = 0;
                    $total_po_14 = 0;
                    $total_po_15 = 0;
                    $total_po_16 = 0;
                    $total_po_17 = 0;
                    $total_po_18 = 0;
                    $total_po_19 = 0;
                    $total_po_20 = 0;
                    $total_po_21 = 0;
                    $total_po_22 = 0;
                    $total_po_23 = 0;
                    $total_po_24 = 0;

                    $total_real = 0;
                    $total_exc = 0;
                    $total_real2 = 0;
                    $total_exc2 = 0;
                    $total_po_all = 0;
                    $total_target_blk = 0;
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
                        IFNULL(a.ukuran_24, 0) AS ukuran_24,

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
                        IFNULL(b.ukuran_exc_24, 0) AS ukuran_exc_24,

                        -- target blk
                        IFNULL(c.target_blk_1, 0) AS target_blk_1,
                        IFNULL(c.target_blk_2, 0) AS target_blk_2,
                        IFNULL(c.target_blk_3, 0) AS target_blk_3,
                        IFNULL(c.target_blk_4, 0) AS target_blk_4,
                        IFNULL(c.target_blk_5, 0) AS target_blk_5,
                        IFNULL(c.target_blk_6, 0) AS target_blk_6,
                        IFNULL(c.target_blk_7, 0) AS target_blk_7,
                        IFNULL(c.target_blk_8, 0) AS target_blk_8,
                        IFNULL(c.target_blk_9, 0) AS target_blk_9,
                        IFNULL(c.target_blk_10, 0) AS target_blk_10,
                        IFNULL(c.target_blk_11, 0) AS target_blk_11,
                        IFNULL(c.target_blk_12, 0) AS target_blk_12,
                        IFNULL(c.target_blk_13, 0) AS target_blk_13,
                        IFNULL(c.target_blk_14, 0) AS target_blk_14,
                        IFNULL(c.target_blk_15, 0) AS target_blk_15,
                        IFNULL(c.target_blk_16, 0) AS target_blk_16,
                        IFNULL(c.target_blk_17, 0) AS target_blk_17,
                        IFNULL(c.target_blk_18, 0) AS target_blk_18,
                        IFNULL(c.target_blk_19, 0) AS target_blk_19,
                        IFNULL(c.target_blk_20, 0) AS target_blk_20,
                        IFNULL(c.target_blk_21, 0) AS target_blk_21,
                        IFNULL(c.target_blk_22, 0) AS target_blk_22,
                        IFNULL(c.target_blk_23, 0) AS target_blk_23,
                        IFNULL(c.target_blk_24, 0) AS target_blk_24,

                        -- PO (ukuran) pakai IFNULL
                        IFNULL(d.ukuran_po_1, 0) AS ukuran_po_1,
                        IFNULL(d.ukuran_po_2, 0) AS ukuran_po_2,
                        IFNULL(d.ukuran_po_3, 0) AS ukuran_po_3,
                        IFNULL(d.ukuran_po_4, 0) AS ukuran_po_4,
                        IFNULL(d.ukuran_po_5, 0) AS ukuran_po_5,
                        IFNULL(d.ukuran_po_6, 0) AS ukuran_po_6,
                        IFNULL(d.ukuran_po_7, 0) AS ukuran_po_7,
                        IFNULL(d.ukuran_po_8, 0) AS ukuran_po_8,
                        IFNULL(d.ukuran_po_9, 0) AS ukuran_po_9,
                        IFNULL(d.ukuran_po_10, 0) AS ukuran_po_10,
                        IFNULL(d.ukuran_po_11, 0) AS ukuran_po_11,
                        IFNULL(d.ukuran_po_12, 0) AS ukuran_po_12,
                        IFNULL(d.ukuran_po_13, 0) AS ukuran_po_13,
                        IFNULL(d.ukuran_po_14, 0) AS ukuran_po_14,
                        IFNULL(d.ukuran_po_15, 0) AS ukuran_po_15,
                        IFNULL(d.ukuran_po_16, 0) AS ukuran_po_16,
                        IFNULL(d.ukuran_po_17, 0) AS ukuran_po_17,
                        IFNULL(d.ukuran_po_18, 0) AS ukuran_po_18,
                        IFNULL(d.ukuran_po_19, 0) AS ukuran_po_19,
                        IFNULL(d.ukuran_po_20, 0) AS ukuran_po_20,
                        IFNULL(d.ukuran_po_21, 0) AS ukuran_po_21,
                        IFNULL(d.ukuran_po_22, 0) AS ukuran_po_22,
                        IFNULL(d.ukuran_po_23, 0) AS ukuran_po_23,
                        IFNULL(d.ukuran_po_24, 0) AS ukuran_po_24,

                        -- Total realisasi
                        (
                            IFNULL(a.ukuran_1, 0) + IFNULL(a.ukuran_2, 0) + IFNULL(a.ukuran_3, 0) +
                            IFNULL(a.ukuran_4, 0) + IFNULL(a.ukuran_5, 0) + IFNULL(a.ukuran_6, 0) +
                            IFNULL(a.ukuran_7, 0) + IFNULL(a.ukuran_8, 0) + IFNULL(a.ukuran_9, 0) +
                            IFNULL(a.ukuran_10, 0) + IFNULL(a.ukuran_11, 0) + IFNULL(a.ukuran_12, 0) +
                            IFNULL(a.ukuran_13, 0) + IFNULL(a.ukuran_14, 0) + IFNULL(a.ukuran_15, 0) +
                            IFNULL(a.ukuran_16, 0) + IFNULL(a.ukuran_17, 0) + IFNULL(a.ukuran_18, 0) +
                            IFNULL(a.ukuran_19, 0) + IFNULL(a.ukuran_20, 0) + IFNULL(a.ukuran_21, 0) +
                            IFNULL(a.ukuran_22, 0) + IFNULL(a.ukuran_23, 0) + IFNULL(a.ukuran_24, 0)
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
                            IFNULL(b.ukuran_exc_22, 0) + IFNULL(b.ukuran_exc_23, 0) + IFNULL(b.ukuran_exc_24, 0)
                        ) AS total_exc,
                        
                        -- Total target_blk
                        (
                            IFNULL(c.target_blk_1, 0) + IFNULL(c.target_blk_2, 0) + IFNULL(c.target_blk_3, 0) +
                            IFNULL(c.target_blk_4, 0) + IFNULL(c.target_blk_5, 0) + IFNULL(c.target_blk_6, 0) +
                            IFNULL(c.target_blk_7, 0) + IFNULL(c.target_blk_8, 0) + IFNULL(c.target_blk_9, 0) +
                            IFNULL(c.target_blk_10, 0) + IFNULL(c.target_blk_11, 0) + IFNULL(c.target_blk_12, 0) +
                            IFNULL(c.target_blk_13, 0) + IFNULL(c.target_blk_14, 0) + IFNULL(c.target_blk_15, 0) +
                            IFNULL(c.target_blk_16, 0) + IFNULL(c.target_blk_17, 0) + IFNULL(c.target_blk_18, 0) +
                            IFNULL(c.target_blk_19, 0) + IFNULL(c.target_blk_20, 0) + IFNULL(c.target_blk_21, 0) +
                            IFNULL(c.target_blk_22, 0) + IFNULL(c.target_blk_23, 0) + IFNULL(c.target_blk_24, 0)
                        ) AS total_target_blk, 
                        
                        -- Total PO
                        (
                            IFNULL(d.ukuran_po_1, 0) + IFNULL(d.ukuran_po_2, 0) + IFNULL(d.ukuran_po_3, 0) +
                            IFNULL(d.ukuran_po_4, 0) + IFNULL(d.ukuran_po_5, 0) + IFNULL(d.ukuran_po_6, 0) +
                            IFNULL(d.ukuran_po_7, 0) + IFNULL(d.ukuran_po_8, 0) + IFNULL(d.ukuran_po_9, 0) +
                            IFNULL(d.ukuran_po_10, 0) + IFNULL(d.ukuran_po_11, 0) + IFNULL(d.ukuran_po_12, 0) +
                            IFNULL(d.ukuran_po_13, 0) + IFNULL(d.ukuran_po_14, 0) + IFNULL(d.ukuran_po_15, 0) +
                            IFNULL(d.ukuran_po_16, 0) + IFNULL(d.ukuran_po_17, 0) + IFNULL(d.ukuran_po_18, 0) +
                            IFNULL(d.ukuran_po_19, 0) + IFNULL(d.ukuran_po_20, 0) + IFNULL(d.ukuran_po_21, 0) +
                            IFNULL(d.ukuran_po_22, 0) + IFNULL(d.ukuran_po_23, 0) + IFNULL(d.ukuran_po_24, 0)
                        ) AS total_po FROM(SELECT 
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
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_23,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_24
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
                        SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_23,
                        SUM(CASE WHEN a.nama_ukuran = 'GLO 60x60' THEN b.tot_ukuran_1 ELSE 0 END) AS ukuran_exc_24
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
                            AND e.kategori IN ('Arwana','UNO','Gloria')
                            GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer, a.bln_poid
                        ) AS b 
                    ON a.nama_ukuran = b.nama_ukuran
                    GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                    ORDER BY b.id_customer ASC) AS b ON a.id_customer = b.id_customer LEFT JOIN (
                    SELECT b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.target_blk ELSE 0 END) AS target_blk_1,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.target_blk ELSE 0 END) AS target_blk_2,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.target_blk ELSE 0 END) AS target_blk_3,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.target_blk ELSE 0 END) AS target_blk_4,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.target_blk ELSE 0 END) AS target_blk_5,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_6,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_7,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.target_blk ELSE 0 END) AS target_blk_8,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.target_blk ELSE 0 END) AS target_blk_9,
                    SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_10,
                    SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_11,
                    SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_12,
                    SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.target_blk ELSE 0 END) AS target_blk_13,
                    SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.target_blk ELSE 0 END) AS target_blk_14,
                    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.target_blk ELSE 0 END) AS target_blk_15,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.target_blk ELSE 0 END) AS target_blk_16,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.target_blk ELSE 0 END) AS target_blk_17,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 60x60' THEN b.target_blk ELSE 0 END) AS target_blk_18,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 80x80' THEN b.target_blk ELSE 0 END) AS target_blk_19,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.target_blk ELSE 0 END) AS target_blk_20,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.target_blk ELSE 0 END) AS target_blk_21,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.target_blk ELSE 0 END) AS target_blk_22,
                    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.target_blk ELSE 0 END) AS target_blk_23,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 60x60' THEN b.target_blk ELSE 0 END) AS target_blk_24 FROM (
                        SELECT * 
                        FROM tbl_ukuran 
                        ORDER BY nama_ukuran, kategori ASC
                    ) AS a LEFT JOIN (
                        SELECT DISTINCT a.id_customer, b.nama_cabang, c.nama_customer, a.bln_poid, d.nama_ukuran, d.target_blk
                        FROM tbl_po_detail a
                        JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                        JOIN tbl_customer c ON a.id_customer = c.id_customer
                        JOIN (SELECT id_customer, nama_ukuran, ROUND(qty, 0) AS target_blk FROM tbl_target_blk WHERE bulan = '".$bln_angka."' AND tahun = '".$tahun."' ORDER BY id_customer ASC) AS d ON c.`id_customer` = d.id_customer
                        WHERE a.tujuan = 'BLK'
                        AND a.`user_created` = '".$users."'
                        AND a.bln_poid = '".$bln_angka."'
                        AND a.thn_po = '".$tahun."'
                        $fltradm
                        AND a.daerah = '".$data_cabang['daerah']."'
                    ) AS b ON a.nama_ukuran = b.nama_ukuran
                        GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                        ORDER BY b.id_customer ASC
                ) AS c ON a.id_customer = c.id_customer LEFT JOIN (
                    SELECT b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid, 
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x25' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_1,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_2,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 25x50' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_3,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 30x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_4,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 30x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_5,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_6,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_7,
                    SUM(CASE WHEN a.nama_ukuran = 'UND 50x50' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_8,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 50x50' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_9,
                    SUM(CASE WHEN a.nama_ukuran = 'ADI 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_10,
                    SUM(CASE WHEN a.nama_ukuran = 'ADR 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_11,
                    SUM(CASE WHEN a.nama_ukuran = 'ARW 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_12,
                    SUM(CASE WHEN a.nama_ukuran = 'ARR 40x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_13,
                    SUM(CASE WHEN a.nama_ukuran = 'ANR 60x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_14,
                    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_15,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x25' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_16,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_17,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 25x50' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_18,
                    SUM(CASE WHEN a.nama_ukuran = 'UNO 30x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_19,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 25x40' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_20,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 50x50' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_21,
                    SUM(CASE WHEN a.nama_ukuran = 'UDR 60x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_22,
                    SUM(CASE WHEN a.nama_ukuran = 'ANS 60x120' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_23,
                    SUM(CASE WHEN a.nama_ukuran = 'GLO 60x60' THEN b.tot_ukuran_2 ELSE 0 END) AS ukuran_po_24 FROM (
                        SELECT * 
                        FROM tbl_ukuran 
                        ORDER BY nama_ukuran, kategori ASC
                    ) AS a LEFT JOIN (
                        SELECT DISTINCT a.id_customer, b.nama_cabang, f.nama_customer, a.bln_poid, SUM(c.jml_po) AS tot_ukuran_2, e.nama_ukuran
                        FROM tbl_po_detail a
                        JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                        JOIN tbl_po_transaksi_detail c ON a.id_po_detail = c.id_po_detail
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
                    ) AS b ON a.nama_ukuran = b.nama_ukuran
                    GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                    ORDER BY b.id_customer ASC
                ) AS d ON a.id_customer = d.id_customer");

                    if(mysqli_num_rows($sql_laporan) > 0) {
                        $no = 1;
                        $baris = $baris + 1;
                        while($list = mysqli_fetch_array($sql_laporan)) {

                            $sheet->getStyle("E".$baris.":CZ".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                            $sheet->getStyle("B".$baris.":CZ".$baris."")->applyFromArray($styleTipe6);

                            //Start adding next sheets
                            $objPHPExcel->setActiveSheetIndex($i)
                                ->setCellValue('B'.$baris.'', ''.$no++.'')
                                ->setCellValue('C'.$baris.'', ''.strtoupper($list['nama_cabang']).'')
                                ->setCellValue('D'.$baris.'', ''.$list['nama_customer'].'')
                                ->setCellValue('E'.$baris.'', ''.$list['target_blk_1'].'')
                                ->setCellValue('F'.$baris.'', ''.$list['ukuran_po_1'].'')
                                ->setCellValue('G'.$baris.'', ''.$list['ukuran_1'].'')
                                ->setCellValue('H'.$baris.'', ($list['target_blk_1'] != 0) ? round(($list['ukuran_1'] / $list['target_blk_1']) * 100) . '%' : '0%')

                                ->setCellValue('I'.$baris.'', ''.$list['target_blk_2'].'')
                                ->setCellValue('J'.$baris.'', ''.$list['ukuran_po_2'].'')
                                ->setCellValue('K'.$baris.'', ''.$list['ukuran_2'].'')
                                ->setCellValue('L'.$baris.'', ($list['target_blk_2'] != 0) ? round(($list['ukuran_2'] / $list['target_blk_2']) * 100) . '%' : '0%')

                                ->setCellValue('M'.$baris.'', ''.$list['target_blk_3'].'')
                                ->setCellValue('N'.$baris.'', ''.$list['ukuran_po_3'].'')
                                ->setCellValue('O'.$baris.'', ''.$list['ukuran_3'].'')
                                ->setCellValue('P'.$baris.'', ($list['target_blk_3'] != 0) ? round(($list['ukuran_3'] / $list['target_blk_3']) * 100) . '%' : '0%')

                                ->setCellValue('Q'.$baris.'', ''.$list['target_blk_4'].'')
                                ->setCellValue('R'.$baris.'', ''.$list['ukuran_po_4'].'')
                                ->setCellValue('S'.$baris.'', ''.$list['ukuran_4'].'')
                                ->setCellValue('T'.$baris.'', ($list['target_blk_4'] != 0) ? round(($list['ukuran_4'] / $list['target_blk_4']) * 100) . '%' : '0%')

                                ->setCellValue('U'.$baris.'', ''.$list['target_blk_5'].'')
                                ->setCellValue('V'.$baris.'', ''.$list['ukuran_po_5'].'')
                                ->setCellValue('W'.$baris.'', ''.$list['ukuran_5'].'')
                                ->setCellValue('X'.$baris.'', ($list['target_blk_5'] != 0) ? round(($list['ukuran_5'] / $list['target_blk_5']) * 100) . '%' : '0%')

                                ->setCellValue('Y'.$baris.'', ''.$list['target_blk_6'].'')
                                ->setCellValue('Z'.$baris.'', ''.$list['ukuran_po_6'].'')
                                ->setCellValue('AA'.$baris.'', ''.$list['ukuran_6'].'')
                                ->setCellValue('AB'.$baris.'', ($list['target_blk_6'] != 0) ? round(($list['ukuran_6'] / $list['target_blk_6']) * 100) . '%' : '0%')

                                ->setCellValue('AC'.$baris.'', ''.$list['target_blk_7'].'')
                                ->setCellValue('AD'.$baris.'', ''.$list['ukuran_po_7'].'')
                                ->setCellValue('AE'.$baris.'', ''.$list['ukuran_7'].'')
                                ->setCellValue('AF'.$baris.'', ($list['target_blk_7'] != 0) ? round(($list['ukuran_7'] / $list['target_blk_7']) * 100) . '%' : '0%')

                                ->setCellValue('AG'.$baris.'', ''.$list['target_blk_8'].'')
                                ->setCellValue('AH'.$baris.'', ''.$list['ukuran_po_8'].'')
                                ->setCellValue('AI'.$baris.'', ''.$list['ukuran_8'].'')
                                ->setCellValue('AJ'.$baris.'', ($list['target_blk_8'] != 0) ? round(($list['ukuran_8'] / $list['target_blk_8']) * 100) . '%' : '0%')

                                ->setCellValue('AK'.$baris.'', ''.$list['target_blk_9'].'')
                                ->setCellValue('AL'.$baris.'', ''.$list['ukuran_po_9'].'')
                                ->setCellValue('AM'.$baris.'', ''.$list['ukuran_9'].'')
                                ->setCellValue('AN'.$baris.'', ($list['target_blk_9'] != 0) ? round(($list['ukuran_9'] / $list['target_blk_9']) * 100) . '%' : '0%')

                                ->setCellValue('AO'.$baris.'', ''.$list['target_blk_10'].'')
                                ->setCellValue('AP'.$baris.'', ''.$list['ukuran_po_10'].'')
                                ->setCellValue('AQ'.$baris.'', ''.$list['ukuran_10'].'')
                                ->setCellValue('AR'.$baris.'', ($list['target_blk_10'] != 0) ? round(($list['ukuran_10'] / $list['target_blk_10']) * 100) . '%' : '0%')  

                                ->setCellValue('AS'.$baris.'', ''.$list['target_blk_11'].'')
                                ->setCellValue('AT'.$baris.'', ''.$list['ukuran_po_11'].'')
                                ->setCellValue('AU'.$baris.'', ''.$list['ukuran_11'].'')
                                ->setCellValue('AV'.$baris.'', ($list['target_blk_11'] != 0) ? round(($list['ukuran_11'] / $list['target_blk_11']) * 100) . '%' : '0%')

                                ->setCellValue('AW'.$baris.'', ''.$list['target_blk_12'].'')
                                ->setCellValue('AX'.$baris.'', ''.$list['ukuran_po_12'].'')
                                ->setCellValue('AY'.$baris.'', ''.$list['ukuran_12'].'')
                                ->setCellValue('AZ'.$baris.'', ($list['target_blk_12'] != 0) ? round(($list['ukuran_12'] / $list['target_blk_12']) * 100) . '%' : '0%')

                                ->setCellValue('BA'.$baris.'', ''.$list['target_blk_13'].'')
                                ->setCellValue('BB'.$baris.'', ''.$list['ukuran_po_13'].'')
                                ->setCellValue('BC'.$baris.'', ''.$list['ukuran_13'].'')
                                ->setCellValue('BD'.$baris.'', ($list['target_blk_13'] != 0) ? round(($list['ukuran_13'] / $list['target_blk_13']) * 100) . '%' : '0%')

                                ->setCellValue('BE'.$baris.'', ''.$list['target_blk_14'].'')
                                ->setCellValue('BF'.$baris.'', ''.$list['ukuran_po_14'].'')
                                ->setCellValue('BG'.$baris.'', ''.$list['ukuran_14'].'')
                                ->setCellValue('BH'.$baris.'', ($list['target_blk_14'] != 0) ? round(($list['ukuran_14'] / $list['target_blk_14']) * 100) . '%' : '0%')

                                ->setCellValue('BI'.$baris.'', ''.$list['target_blk_15'].'')
                                ->setCellValue('BJ'.$baris.'', ''.$list['ukuran_po_15'].'')
                                ->setCellValue('BK'.$baris.'', ''.$list['ukuran_15'].'')
                                ->setCellValue('BL'.$baris.'', ($list['target_blk_15'] != 0) ? round(($list['ukuran_15'] / $list['target_blk_15']) * 100) . '%' : '0%')

                                ->setCellValue('BM'.$baris.'', ''.$list['target_blk_16'].'')
                                ->setCellValue('BN'.$baris.'', ''.$list['ukuran_po_16'].'')
                                ->setCellValue('BO'.$baris.'', ''.$list['ukuran_16'].'')
                                ->setCellValue('BP'.$baris.'', ($list['target_blk_16'] != 0) ? round(($list['ukuran_16'] / $list['target_blk_16']) * 100) . '%' : '0%')

                                ->setCellValue('BQ'.$baris.'', ''.$list['target_blk_17'].'')
                                ->setCellValue('BR'.$baris.'', ''.$list['ukuran_po_17'].'')
                                ->setCellValue('BS'.$baris.'', ''.$list['ukuran_17'].'')
                                ->setCellValue('BT'.$baris.'', ($list['target_blk_17'] != 0) ? round(($list['ukuran_17'] / $list['target_blk_17']) * 100) . '%' : '0%')

                                ->setCellValue('BU'.$baris.'', ''.$list['target_blk_18'].'')
                                ->setCellValue('BV'.$baris.'', ''.$list['ukuran_po_18'].'')
                                ->setCellValue('BW'.$baris.'', ''.$list['ukuran_18'].'')
                                ->setCellValue('BX'.$baris.'', ($list['target_blk_18'] != 0) ? round(($list['ukuran_18'] / $list['target_blk_18']) * 100) . '%' : '0%')

                                ->setCellValue('BY'.$baris.'', ''.$list['target_blk_19'].'')
                                ->setCellValue('BZ'.$baris.'', ''.$list['ukuran_po_19'].'')
                                ->setCellValue('CA'.$baris.'', ''.$list['ukuran_19'].'')
                                ->setCellValue('CB'.$baris.'', ($list['target_blk_19'] != 0) ? round(($list['ukuran_19'] / $list['target_blk_19']) * 100) . '%' : '0%')
                                
                                ->setCellValue('CC'.$baris.'', ''.$list['target_blk_20'].'')
                                ->setCellValue('CD'.$baris.'', ''.$list['ukuran_po_20'].'')
                                ->setCellValue('CE'.$baris.'', ''.$list['ukuran_20'].'')
                                ->setCellValue('CF'.$baris.'', ($list['target_blk_20'] != 0) ? round(($list['ukuran_20'] / $list['target_blk_20']) * 100) . '%' : '0%')
                                
                                ->setCellValue('CG'.$baris.'', ''.$list['target_blk_21'].'')
                                ->setCellValue('CH'.$baris.'', ''.$list['ukuran_po_21'].'')
                                ->setCellValue('CI'.$baris.'', ''.$list['ukuran_21'].'')
                                ->setCellValue('CJ'.$baris.'', ($list['target_blk_21'] != 0) ? round(($list['ukuran_21'] / $list['target_blk_21']) * 100) . '%' : '0%')

                                ->setCellValue('CK'.$baris.'', ''.$list['target_blk_22'].'')
                                ->setCellValue('CL'.$baris.'', ''.$list['ukuran_po_22'].'')
                                ->setCellValue('CM'.$baris.'', ''.$list['ukuran_22'].'')
                                ->setCellValue('CN'.$baris.'', ($list['target_blk_22'] != 0) ? round(($list['ukuran_22'] / $list['target_blk_22']) * 100) . '%' : '0%')

                                ->setCellValue('CO'.$baris.'', ''.$list['target_blk_23'].'')
                                ->setCellValue('CP'.$baris.'', ''.$list['ukuran_po_23'].'')
                                ->setCellValue('CQ'.$baris.'', ''.$list['ukuran_23'].'')
                                ->setCellValue('CR'.$baris.'', ($list['target_blk_23'] != 0) ? round(($list['ukuran_23'] / $list['target_blk_23']) * 100) . '%' : '0%')

                                ->setCellValue('CS'.$baris.'', ''.$list['target_blk_24'].'')
                                ->setCellValue('CT'.$baris.'', ''.$list['ukuran_po_24'].'')
                                ->setCellValue('CU'.$baris.'', ''.$list['ukuran_24'].'')
                                ->setCellValue('CV'.$baris.'', ($list['target_blk_24'] != 0) ? round(($list['ukuran_23'] / $list['target_blk_23']) * 100) . '%' : '0%')

                                ->setCellValue('CW'.$baris.'', ''.$list['total_target_blk'].'')
                                ->setCellValue('CX'.$baris.'', ''.$list['total_po'].'')
                                ->setCellValue('CY'.$baris.'', ''.$list['total_real'].'')

                                ->setCellValue('CZ'.$baris.'', ''.$list['total_exc'].'');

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
                        $total_24 += $list['ukuran_24'];
                        $total_real2 += $list['total_real'];
                        $total_exc2 += $list['total_exc'];
                        
                        $target_blk_1 += $list['target_blk_1'];
                        $target_blk_2 += $list['target_blk_2'];
                        $target_blk_3 += $list['target_blk_3'];
                        $target_blk_4 += $list['target_blk_4'];
                        $target_blk_5 += $list['target_blk_5'];
                        $target_blk_6 += $list['target_blk_6'];
                        $target_blk_7 += $list['target_blk_7'];
                        $target_blk_8 += $list['target_blk_8'];
                        $target_blk_9 += $list['target_blk_9'];
                        $target_blk_10 += $list['target_blk_10'];
                        $target_blk_11 += $list['target_blk_11'];
                        $target_blk_12 += $list['target_blk_12'];
                        $target_blk_13 += $list['target_blk_13'];
                        $target_blk_14 += $list['target_blk_14'];
                        $target_blk_15 += $list['target_blk_15'];
                        $target_blk_16 += $list['target_blk_16'];
                        $target_blk_17 += $list['target_blk_17'];
                        $target_blk_18 += $list['target_blk_18'];
                        $target_blk_19 += $list['target_blk_19'];
                        $target_blk_20 += $list['target_blk_20'];
                        $target_blk_21 += $list['target_blk_21'];
                        $target_blk_22 += $list['target_blk_22'];
                        $target_blk_23 += $list['target_blk_23'];
                        $target_blk_24 += $list['target_blk_24'];

                        $total_target_blk += $list['total_target_blk'];

                        $total_po_1 += $list['ukuran_po_1'];
                        $total_po_2 += $list['ukuran_po_2'];
                        $total_po_3 += $list['ukuran_po_3'];
                        $total_po_4 += $list['ukuran_po_4'];
                        $total_po_5 += $list['ukuran_po_5'];
                        $total_po_6 += $list['ukuran_po_6'];
                        $total_po_7 += $list['ukuran_po_7'];
                        $total_po_8 += $list['ukuran_po_8'];
                        $total_po_9 += $list['ukuran_po_9'];
                        $total_po_10 += $list['ukuran_po_10'];
                        $total_po_11 += $list['ukuran_po_11'];
                        $total_po_12 += $list['ukuran_po_12'];
                        $total_po_13 += $list['ukuran_po_13'];
                        $total_po_14 += $list['ukuran_po_14'];
                        $total_po_15 += $list['ukuran_po_15'];
                        $total_po_16 += $list['ukuran_po_16'];
                        $total_po_17 += $list['ukuran_po_17'];
                        $total_po_18 += $list['ukuran_po_18'];
                        $total_po_19 += $list['ukuran_po_19'];
                        $total_po_20 += $list['ukuran_po_20'];
                        $total_po_21 += $list['ukuran_po_21'];
                        $total_po_22 += $list['ukuran_po_22'];
                        $total_po_23 += $list['ukuran_po_23'];
                        $total_po_24 += $list['ukuran_po_24'];

                        $total_po_all += $list['total_po'];
                    }

                        $baris = $baris;

                        $objPHPExcel->setActiveSheetIndex($i)->mergeCells('C'.$baris.':D'.$baris.'');
                        $sheet->getStyle("B".$baris.":CZ".$baris."")->applyFromArray($styleTipe5);
                        $sheet->getStyle("E".$baris.":CZ".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                        $objPHPExcel->setActiveSheetIndex($i)
                            ->setCellValue('B'.$baris.'', '')
                            ->setCellValue('C'.$baris.'', ''.strtoupper($data_cabang['nama_cabang']).'')
                            ->setCellValue('D'.$baris.'', '')
                            ->setCellValue('E'.$baris.'', ''.$target_blk_1.'')
                            ->setCellValue('F'.$baris.'', ''.$total_po_1.'')
                            ->setCellValue('G'.$baris.'', ''.$total_1.'')
                            ->setCellValue('H'.$baris.'', '0')

                            ->setCellValue('I'.$baris.'', ''.$target_blk_2.'')
                            ->setCellValue('J'.$baris.'', ''.$total_po_2.'')
                            ->setCellValue('K'.$baris.'', ''.$total_2.'')
                            ->setCellValue('L'.$baris.'', '0')

                            ->setCellValue('M'.$baris.'', ''.$target_blk_3.'')
                            ->setCellValue('N'.$baris.'', ''.$total_po_3.'')
                            ->setCellValue('O'.$baris.'', ''.$total_3.'')
                            ->setCellValue('P'.$baris.'', '0')

                            ->setCellValue('Q'.$baris.'', ''.$target_blk_4.'')
                            ->setCellValue('R'.$baris.'', ''.$total_po_4.'')
                            ->setCellValue('S'.$baris.'', ''.$total_4.'')
                            ->setCellValue('T'.$baris.'', '0')

                            ->setCellValue('U'.$baris.'', ''.$target_blk_5.'')
                            ->setCellValue('V'.$baris.'', ''.$total_po_5.'')
                            ->setCellValue('W'.$baris.'', ''.$total_5.'')
                            ->setCellValue('X'.$baris.'', '0')

                            ->setCellValue('Y'.$baris.'', ''.$target_blk_6.'')
                            ->setCellValue('Z'.$baris.'', ''.$total_po_6.'')
                            ->setCellValue('AA'.$baris.'', ''.$total_6.'')
                            ->setCellValue('AB'.$baris.'', '0')

                            ->setCellValue('AC'.$baris.'', ''.$target_blk_7.'')
                            ->setCellValue('AD'.$baris.'', ''.$total_po_7.'')
                            ->setCellValue('AE'.$baris.'', ''.$total_7.'')
                            ->setCellValue('AF'.$baris.'', '0')

                            ->setCellValue('AG'.$baris.'', ''.$target_blk_8.'')
                            ->setCellValue('AH'.$baris.'', ''.$total_po_8.'')
                            ->setCellValue('AI'.$baris.'', ''.$total_8.'')
                            ->setCellValue('AJ'.$baris.'', '0')

                            ->setCellValue('AK'.$baris.'', ''.$target_blk_9.'')
                            ->setCellValue('AL'.$baris.'', ''.$total_po_9.'')
                            ->setCellValue('AM'.$baris.'', ''.$total_9.'')
                            ->setCellValue('AN'.$baris.'', '0')

                            ->setCellValue('AO'.$baris.'', ''.$target_blk_10.'')
                            ->setCellValue('AP'.$baris.'', ''.$total_po_10.'')
                            ->setCellValue('AQ'.$baris.'', ''.$total_10.'')
                            ->setCellValue('AR'.$baris.'', '0')  

                            ->setCellValue('AS'.$baris.'', ''.$target_blk_11.'')
                            ->setCellValue('AT'.$baris.'', ''.$total_po_11.'')
                            ->setCellValue('AU'.$baris.'', ''.$total_11.'')
                            ->setCellValue('AV'.$baris.'', '0')

                            ->setCellValue('AW'.$baris.'', ''.$target_blk_12.'')
                            ->setCellValue('AX'.$baris.'', ''.$total_po_12.'')
                            ->setCellValue('AY'.$baris.'', ''.$total_12.'')
                            ->setCellValue('AZ'.$baris.'', '0')

                            ->setCellValue('BA'.$baris.'', ''.$target_blk_13.'')
                            ->setCellValue('BB'.$baris.'', ''.$total_po_13.'')
                            ->setCellValue('BC'.$baris.'', ''.$total_13.'')
                            ->setCellValue('BD'.$baris.'', '0')

                            ->setCellValue('BE'.$baris.'', ''.$target_blk_14.'')
                            ->setCellValue('BF'.$baris.'', ''.$total_po_14.'')
                            ->setCellValue('BG'.$baris.'', ''.$total_14.'')
                            ->setCellValue('BH'.$baris.'', '0')

                            ->setCellValue('BI'.$baris.'', ''.$target_blk_15.'')
                            ->setCellValue('BJ'.$baris.'', ''.$total_po_15.'')
                            ->setCellValue('BK'.$baris.'', ''.$total_15.'')
                            ->setCellValue('BL'.$baris.'', '0')

                            ->setCellValue('BM'.$baris.'', ''.$target_blk_16.'')
                            ->setCellValue('BN'.$baris.'', ''.$total_po_16.'')
                            ->setCellValue('BO'.$baris.'', ''.$total_16.'')
                            ->setCellValue('BP'.$baris.'', '0')

                            ->setCellValue('BQ'.$baris.'', ''.$target_blk_17.'')
                            ->setCellValue('BR'.$baris.'', ''.$total_po_17.'')
                            ->setCellValue('BS'.$baris.'', ''.$total_17.'')
                            ->setCellValue('BT'.$baris.'', '0')

                            ->setCellValue('BU'.$baris.'', ''.$target_blk_18.'')
                            ->setCellValue('BV'.$baris.'', ''.$total_po_18.'')
                            ->setCellValue('BW'.$baris.'', ''.$total_18.'')
                            ->setCellValue('BX'.$baris.'', '0')

                            ->setCellValue('BY'.$baris.'', ''.$target_blk_19.'')
                            ->setCellValue('BZ'.$baris.'', ''.$total_po_19.'')
                            ->setCellValue('CA'.$baris.'', ''.$total_19.'')
                            ->setCellValue('CB'.$baris.'', '0')
                            
                            ->setCellValue('CC'.$baris.'', ''.$target_blk_20.'')
                            ->setCellValue('CD'.$baris.'', ''.$total_po_20.'')
                            ->setCellValue('CE'.$baris.'', ''.$total_20.'')
                            ->setCellValue('CF'.$baris.'', '0')
                            
                            ->setCellValue('CG'.$baris.'', ''.$target_blk_21.'')
                            ->setCellValue('CH'.$baris.'', ''.$total_po_21.'')
                            ->setCellValue('CI'.$baris.'', ''.$total_21.'')
                            ->setCellValue('CJ'.$baris.'', '0')

                            ->setCellValue('CK'.$baris.'', ''.$target_blk_22.'')
                            ->setCellValue('CL'.$baris.'', ''.$total_po_22.'')
                            ->setCellValue('CM'.$baris.'', ''.$total_22.'')
                            ->setCellValue('CN'.$baris.'', '0')

                            ->setCellValue('CO'.$baris.'', ''.$target_blk_23.'')
                            ->setCellValue('CP'.$baris.'', ''.$total_po_23.'')
                            ->setCellValue('CQ'.$baris.'', ''.$total_23.'')
                            ->setCellValue('CR'.$baris.'', '0')

                            ->setCellValue('CS'.$baris.'', ''.$target_blk_24.'')
                            ->setCellValue('CT'.$baris.'', ''.$total_po_24.'')
                            ->setCellValue('CU'.$baris.'', ''.$total_24.'')
                            ->setCellValue('CV'.$baris.'', '0')

                            ->setCellValue('CW'.$baris.'', ''.$total_target_blk.'')
                            ->setCellValue('CX'.$baris.'', ''.$total_po_all.'')
                            ->setCellValue('CY'.$baris.'', ''.$total_real2.'')

                            ->setCellValue('CZ'.$baris.'', ''.$total_exc2.'');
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