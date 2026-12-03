<?php
	require_once "../config.php";
    require_once "../fungsi.php";
	require_once "../Classes/PHPExcel.php";

    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getActiveSheet()->getStyle("A1:H1")->getFont()->setBold(true);

    $satuan = isset($_GET['satuan']) ? $_GET['satuan'] : 'Dus';
    $daerah = isset($_GET['daerah']) ? (array)$_GET['daerah'] : [];
    $brand  = isset($_GET['brand'])  ? (array)$_GET['brand']  : [];
    $bulan  = isset($_GET['bulan'])  ? $_GET['bulan']  : '';
    $tahun  = isset($_GET['tahun'])  ? $_GET['tahun']  : '';

    $map_bulan = [
        'Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,
        'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12
    ];
    $bln = isset($map_bulan[$bulan]) ? $map_bulan[$bulan] : (int) date('n');
    $thn = (is_numeric($tahun) && $tahun != '') ? (int) $tahun : (int) date('Y');

    function buildInClause($con, $arr, $kolom) {
        $arr = array_filter($arr, function($v) {
            return $v !== '' && $v !== null && $v !== 'all';
        });
        if (empty($arr)) return '';
        $safe = array_map(function($v) use ($con) {
            return "'".mysqli_real_escape_string($con, $v)."'";
        }, $arr);
        return " AND $kolom IN (".implode(',', $safe).") ";
    }

    $fltr_daerah = buildInClause($con, $daerah, 'a.daerah');
    $fltr_brand  = buildInClause($con, $brand,  'e.kategori');

    // Brand khusus kolom "Exc ARNA" — buang ARNA dari pilihan user
    $brand_exc = array_filter($brand, function($v) {
        return $v !== '' && $v !== null && $v !== 'all' && strtoupper($v) !== 'ARNA';
    });

    if (empty($brand_exc)) {
        // user tidak pilih brand / pilih 'all' / hanya pilih ARNA -> pakai default non-ARNA
        $default_exc = ['Arwana','UNO','Gloria'];
        // kalau user cuma pilih ARNA, hasilnya harus kosong (tidak ada data non-ARNA)
        $only_arna = !empty($brand)
            && count(array_filter($brand, function($v) { return strtoupper($v) === 'ARNA'; }))
            === count(array_filter($brand, function($v) { return $v !== '' && $v !== 'all'; }));
        if ($only_arna) {
            $fltr_brand_exc = " AND 1=0 ";   // tidak ada hasil
        } else {
            $safe = array_map(function($v) use ($con) {
                return "'".mysqli_real_escape_string($con, $v)."'";
            }, $default_exc);
            $fltr_brand_exc = " AND e.kategori IN (".implode(',', $safe).") ";
        }
    } else {
        $safe = array_map(function($v) use ($con) {
            return "'".mysqli_real_escape_string($con, $v)."'";
        }, $brand_exc);
        $fltr_brand_exc = " AND e.kategori IN (".implode(',', $safe).") ";
    }

    // Urutan ukuran sesuai posisi kolom lama (E, I, M, Q, ...)
    $daftar_ukuran = [
        1=>'UND 25x25', 2=>'UND 25x40', 3=>'UND 25x50', 4=>'UND 30x60',
        5=>'UDR 30x60', 6=>'UND 40x40', 7=>'UDR 40x40', 8=>'UND 50x50',
        9=>'UDR 50x50', 10=>'ADI 40x40', 11=>'ADR 40x40', 12=>'ARW 40x40',
        13=>'ARR 40x40', 14=>'ANR 60x60', 15=>'ANS 60x60', 16=>'UNO 25x25',
        17=>'UNO 25x40', 18=>'UNO 60x60', 19=>'UNO 80x80', 20=>'GLO 25x40',
        21=>'GLO 50x50', 22=>'UDR 60x60', 23=>'ANS 60x120', 24=>'GLO 60x60'
    ];

    // index kolom (1=A, 2=B, 5=E, ...) -> huruf
    function col($idx) { return PHPExcel_Cell::stringFromColumnIndex($idx - 1); }

    $region = mysqli_query($con,"SELECT c.kode_region, c.`nama_region` FROM tbl_po_detail a, tbl_cabang b, tbl_region c WHERE a.`daerah` = b.`kode_cabang` AND b.`kode_region` = c.`kode_region` AND a.tujuan = 'BLK' AND a.bln_poid = '".$bln."' AND a.thn_po = '".$thn."' $fltr_daerah GROUP BY c.`nama_region`");
    
    $i=0;
    while ($data_region = mysqli_fetch_array($region)) {
        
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
            ->mergeCells('D6:D7');


        $sheet       = $objPHPExcel->getActiveSheet($i);
        $sheet->getStyle("B6:D6")->applyFromArray($styleTipe);
        $sheet->getStyle("B7:D7")->applyFromArray($styleTipe);

        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("10");

        $objPHPExcel->setActiveSheetIndex($i)
            ->setCellValue('B6', 'No')
            ->setCellValue('C6', 'Daerah')
            ->setCellValue('D6', 'Nama Customer');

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
            AND a.bln_poid = '$bln'
            AND a.thn_po = '$thn'
            AND b.kode_region = '".$data_region['kode_region']."'
            $fltr_daerah
            $fltr_brand
        GROUP BY 
            b.nama_cabang, 
            a.daerah
        ORDER BY 
            b.nama_cabang ASC");
        
            $data_semua = [];

            while ($data_cabang = mysqli_fetch_array($sql_cabang)) {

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
                            AND a.bln_poid = '$bln'
                            AND a.thn_po = '$thn'
                            $fltr_brand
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
                            AND a.bln_poid = '$bln'
                            AND a.thn_po = '$thn'
                            AND a.daerah = '".$data_cabang['daerah']."'
                            $fltr_brand_exc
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
                        JOIN (SELECT id_customer, nama_ukuran, ROUND(qty, 0) AS target_blk FROM tbl_target_blk WHERE bulan = '$bln' AND tahun = '$thn' ORDER BY id_customer ASC) AS d ON c.`id_customer` = d.id_customer
                        JOIN tbl_ukuran e ON d.nama_ukuran = e.nama_ukuran
                        WHERE a.tujuan = 'BLK'
                        AND a.bln_poid = '$bln'
                        AND a.thn_po = '$thn'
                        $fltr_brand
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
                        AND a.bln_poid = '$bln'
                        AND a.thn_po = '$thn'
                        $fltr_brand
                        AND a.daerah = '".$data_cabang['daerah']."'
                        GROUP BY a.id_customer, e.nama_ukuran, b.nama_cabang, f.nama_customer, a.bln_poid
                    ) AS b ON a.nama_ukuran = b.nama_ukuran
                    GROUP BY b.id_customer, b.nama_cabang, b.nama_customer, b.bln_poid HAVING b.id_customer IS NOT NULL
                    ORDER BY b.id_customer ASC
                ) AS d ON a.id_customer = d.id_customer");

                $rows = [];
                while ($list = mysqli_fetch_array($sql_laporan)) {
                    $rows[] = $list;
                }

                if (count($rows) > 0) {
                    $data_semua[] = ['cabang' => $data_cabang, 'rows' => $rows];
                }
            }

            $ukuran_tampil = [];
            foreach ($daftar_ukuran as $n => $nama) {
                $ada = false;
                foreach ($data_semua as $grup) {
                    foreach ($grup['rows'] as $r) {
                        if ($r['target_blk_'.$n] != 0 || $r['ukuran_po_'.$n] != 0 || $r['ukuran_'.$n] != 0) {
                            $ada = true; break 2;
                        }
                    }
                }
                if ($ada) $ukuran_tampil[] = $n;
            }

            $c = 5;                       // mulai kolom E
            $posisi = [];                 // simpan index awal tiap ukuran
            foreach ($ukuran_tampil as $n) {
                $posisi[$n] = $c;
                $objPHPExcel->setActiveSheetIndex($i)
                    ->mergeCells(col($c).'6:'.col($c+3).'6')
                    ->setCellValue(col($c).'6',   $daftar_ukuran[$n])
                    ->setCellValue(col($c).'7',   'Target')
                    ->setCellValue(col($c+1).'7', 'PO')
                    ->setCellValue(col($c+2).'7', 'Real')
                    ->setCellValue(col($c+3).'7', '%');
                $objPHPExcel->getActiveSheet()->getColumnDimension(col($c))->setWidth(10);
                $c += 4;
            }

            $cTot = $c;        // TOTAL: Target, PO, Real
            $cExc = $c + 3;    // Total Exc ARNA

            $objPHPExcel->setActiveSheetIndex($i)
                ->mergeCells(col($cTot).'6:'.col($cTot+2).'6')
                ->setCellValue(col($cTot).'6',   'TOTAL')
                ->setCellValue(col($cTot).'7',   'Target')
                ->setCellValue(col($cTot+1).'7', 'PO')
                ->setCellValue(col($cTot+2).'7', 'Real')
                ->mergeCells(col($cExc).'6:'.col($cExc).'7')
                ->setCellValue(col($cExc).'6',   'Total Exc ARNA');

            // Style header dinamis
            if (!empty($ukuran_tampil)) {
                $sheet->getStyle('E6:'.col($cTot-1).'6')->applyFromArray($styleTipe2);
                $sheet->getStyle('E7:'.col($cTot-1).'7')->applyFromArray($styleTipe2);
            }
            $sheet->getStyle(col($cTot).'6:'.col($cTot+2).'6')->applyFromArray($styleTipe3);
            $sheet->getStyle(col($cTot).'7:'.col($cTot+2).'7')->applyFromArray($styleTipe3);
            $sheet->getStyle(col($cExc).'6:'.col($cExc).'7')->applyFromArray($styleTipe4);

            $colAkhir = col($cExc);   // dipakai untuk range style baris data

            // ---- DATA ----
            $gt_tgt = []; $gt_po = []; $gt_real = [];
            foreach ($ukuran_tampil as $n) { 
                $gt_tgt[$n] = 0; 
                $gt_po[$n] = 0; 
                $gt_real[$n] = 0; 
            }
            $gt_tot_tgt = 0; $gt_tot_po = 0; $gt_tot_real = 0; $gt_tot_exc = 0;

            $baris = 7;
            $baris++;
            foreach ($data_semua as $grup) {
                $data_cabang = $grup['cabang'];
                $no = 1;

                $sub_tgt = []; $sub_po = []; $sub_real = [];
                foreach ($ukuran_tampil as $n) { $sub_tgt[$n] = 0; $sub_po[$n] = 0; $sub_real[$n] = 0; }
                $sub_tot_tgt = 0; $sub_tot_po = 0; $sub_tot_real = 0; $sub_tot_exc = 0;

                foreach ($grup['rows'] as $list) {
                    $sheet->getStyle('B'.$baris.':'.$colAkhir.$baris)->applyFromArray($styleTipe6);
                    $sheet->getStyle('E'.$baris.':'.$colAkhir.$baris)->getNumberFormat()->setFormatCode("#,##0");

                    $objPHPExcel->setActiveSheetIndex($i)
                        ->setCellValue('B'.$baris, $no++)
                        ->setCellValue('C'.$baris, strtoupper($list['nama_cabang']))
                        ->setCellValue('D'.$baris, $list['nama_customer']);

                    foreach ($ukuran_tampil as $n) {
                        $p    = $posisi[$n];
                        $tgt  = $list['target_blk_'.$n];
                        $po   = $list['ukuran_po_'.$n];
                        $real = $list['ukuran_'.$n];

                        $objPHPExcel->setActiveSheetIndex($i)
                            ->setCellValue(col($p).$baris,   $tgt)
                            ->setCellValue(col($p+1).$baris, $po)
                            ->setCellValue(col($p+2).$baris, $real)
                            ->setCellValue(col($p+3).$baris, ($tgt != 0) ? round(($real/$tgt)*100).'%' : '0%');

                        $sub_tgt[$n]  += $tgt;
                        $sub_po[$n]   += $po;
                        $sub_real[$n] += $real;
                    }

                    $objPHPExcel->setActiveSheetIndex($i)
                        ->setCellValue(col($cTot).$baris,   $list['total_target_blk'])
                        ->setCellValue(col($cTot+1).$baris, $list['total_po'])
                        ->setCellValue(col($cTot+2).$baris, $list['total_real'])
                        ->setCellValue(col($cExc).$baris,   $list['total_exc']);

                    $sub_tot_tgt  += $list['total_target_blk'];
                    $sub_tot_po   += $list['total_po'];
                    $sub_tot_real += $list['total_real'];
                    $sub_tot_exc  += $list['total_exc'];

                    $baris++;
                }

                // ---- BARIS SUBTOTAL CABANG ----
                $objPHPExcel->setActiveSheetIndex($i)->mergeCells('C'.$baris.':D'.$baris);
                $sheet->getStyle('B'.$baris.':'.$colAkhir.$baris)->applyFromArray($styleTipe5);
                $sheet->getStyle('E'.$baris.':'.$colAkhir.$baris)->getNumberFormat()->setFormatCode("#,##0");

                $objPHPExcel->setActiveSheetIndex($i)
                    ->setCellValue('B'.$baris, '')
                    ->setCellValue('C'.$baris, strtoupper($data_cabang['nama_cabang']))
                    ->setCellValue('D'.$baris, '');

                foreach ($ukuran_tampil as $n) {
                    $p = $posisi[$n];
                    $objPHPExcel->setActiveSheetIndex($i)
                        ->setCellValue(col($p).$baris,   $sub_tgt[$n])
                        ->setCellValue(col($p+1).$baris, $sub_po[$n])
                        ->setCellValue(col($p+2).$baris, $sub_real[$n])
                        ->setCellValue(col($p+3).$baris, ($sub_tgt[$n] != 0) ? round(($sub_real[$n]/$sub_tgt[$n])*100).'%' : '0%');

                    // akumulasi grand total dari subtotal daerah
                    $gt_tgt[$n]  += $sub_tgt[$n];
                    $gt_po[$n]   += $sub_po[$n];
                    $gt_real[$n] += $sub_real[$n];
                }

                $objPHPExcel->setActiveSheetIndex($i)
                    ->setCellValue(col($cTot).$baris,   $sub_tot_tgt)
                    ->setCellValue(col($cTot+1).$baris, $sub_tot_po)
                    ->setCellValue(col($cTot+2).$baris, $sub_tot_real)
                    ->setCellValue(col($cExc).$baris,   $sub_tot_exc);

                $gt_tot_tgt  += $sub_tot_tgt;
                $gt_tot_po   += $sub_tot_po;
                $gt_tot_real += $sub_tot_real;
                $gt_tot_exc  += $sub_tot_exc;

                $baris++;
            }

            // ---- GRAND TOTAL (jumlah semua subtotal daerah) ----
            $objPHPExcel->setActiveSheetIndex($i)->mergeCells('B'.$baris.':D'.$baris);
            $sheet->getStyle('B'.$baris.':'.$colAkhir.$baris)->applyFromArray($styleTipe3);
            $sheet->getStyle('E'.$baris.':'.$colAkhir.$baris)->getNumberFormat()->setFormatCode("#,##0");

            $objPHPExcel->setActiveSheetIndex($i)
                ->setCellValue('B'.$baris, 'GRAND TOTAL');

            foreach ($ukuran_tampil as $n) {
                $p = $posisi[$n];
                $objPHPExcel->setActiveSheetIndex($i)
                    ->setCellValue(col($p).$baris,   $gt_tgt[$n])
                    ->setCellValue(col($p+1).$baris, $gt_po[$n])
                    ->setCellValue(col($p+2).$baris, $gt_real[$n])
                    ->setCellValue(col($p+3).$baris, ($gt_tgt[$n] != 0) ? round(($gt_real[$n]/$gt_tgt[$n])*100).'%' : '0%');
            }

            $objPHPExcel->setActiveSheetIndex($i)
                ->setCellValue(col($cTot).$baris,   $gt_tot_tgt)
                ->setCellValue(col($cTot+1).$baris, $gt_tot_po)
                ->setCellValue(col($cTot+2).$baris, $gt_tot_real)
                ->setCellValue(col($cExc).$baris,   $gt_tot_exc);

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