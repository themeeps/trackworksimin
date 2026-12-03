<?php
	require_once "../config.php";
	require_once "../Classes/PHPExcel.php";

    if(isset($_POST['generate'])) {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->getStyle("A1:H1")->getFont()->setBold(true);
        $sheet       = $objPHPExcel->getActiveSheet();

        $bulan    = $_POST['bln'];
		$tahun    = $_POST['thn'];
		$users    = $_SESSION['userapp'];

		$fltr = '';
		if($_SESSION['role'] == 'USER') {
			$fltr .="AND a.user_created = '".$users."'";
		}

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

        $uk = array(
            'font' => array(
                  'bold' => true,
                  'size' => 14,
                  'color' => array('rgb' => '000000'),
                  'name'  => 'Arial')
        );

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Data Realisasi');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', $bulan.' '.$tahun.'');

        $sheet->getStyle("A4:AC4")->applyFromArray($styleTipe);
        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("40");
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth("30");
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth("20");

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A4', 'Tgl')
            ->setCellValue('B4', 'Daerah')
            ->setCellValue('C4', 'Gudang / BLK')
            ->setCellValue('D4', 'Customer')
            ->setCellValue('E4', 'Parent')
            ->setCellValue('F4', 'Parent Daerah')
            ->setCellValue('G4', 'No SJ')
            ->setCellValue('H4', 'Plant')
            ->setCellValue('I4', 'Subplant')
            ->setCellValue('J4', 'Motif')
            ->setCellValue('K4', 'Warna')
            ->setCellValue('L4', 'Ukuran')
            ->setCellValue('M4', 'Tipe')
            ->setCellValue('N4', 'Exp (Dus)')
            ->setCellValue('O4', 'Eco (Dus)')
            ->setCellValue('P4', 'Total (Dus)')
            ->setCellValue('Q4', 'Total (Meter)')
            ->setCellValue('R4', 'Point')
            ->setCellValue('S4', 'Status Point')
            ->setCellValue('T4', 'Switching')
            ->setCellValue('U4', 'Ket Switching')
            ->setCellValue('V4', 'No DO')
            ->setCellValue('W4', 'No PO')
            ->setCellValue('X4', 'No CONT')
            ->setCellValue('Y4', 'Ekspedisi')
            ->setCellValue('Z4', 'Keterangan 1')
            ->setCellValue('AA4', 'Keterangan 2')
            ->setCellValue('AB4', 'Shading')
            ->setCellValue('AC4', 'Timbangan')
            ->setCellValue('AD4', 'Kondisi')
            ->setCellValue('AE4', 'Created');

        $sql_laporan = mysqli_query($con, "SELECT a.id_po_realisasi,a.tgl_realisasi,c.nama_cabang,b.tujuan,b.id_customer,b.nama_customer,b.daerah,a.nmr_sj,a.plant,a.subplant,a.ukuran,a.tipe,a.motif,a.warna,a.exp,a.eco,a.total,a.total_meter,a.no_do,
        a.no_po,a.no_cont,a.ekspedisi,a.ket_1,a.ket_2,a.shading,a.timbangan,a.kondisi,a.user_created,a.switching,a.ket_switching,a.total_point, a.status_point FROM tbl_po_realisasi a, tbl_po_detail b, tbl_cabang c 
        WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND b.bln_po='$bulan' AND b.thn_po='$tahun' $fltr
        ORDER BY a.tgl_realisasi,a.nmr_sj ASC");

        if(mysqli_num_rows($sql_laporan) > 0) {
            $baris = 5;
            while($list = mysqli_fetch_array($sql_laporan)) {

                $query_induk = mysqli_query($con,"WITH RECURSIVE split_groups AS (
                    SELECT 
                        a.kd_daerah,
                        a.id_customer,
                        b.nama_customer,
                        SUBSTRING_INDEX(a.customer_group, ',', 1) AS customer_group,
                        SUBSTRING(a.customer_group, LENGTH(SUBSTRING_INDEX(a.customer_group, ',', 1)) + 2) AS remaining_groups
                    FROM tbl_users_toko a
                    LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                    WHERE a.kd_daerah = '".$list['daerah']."'
                    
                    UNION ALL

                    SELECT 
                        a.kd_daerah,
                        a.id_customer,
                        b.nama_customer,
                        SUBSTRING_INDEX(a.remaining_groups, ',', 1) AS customer_group,
                        SUBSTRING(a.remaining_groups, LENGTH(SUBSTRING_INDEX(a.remaining_groups, ',', 1)) + 2) AS remaining_groups
                    FROM split_groups a
                    LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                    WHERE a.remaining_groups != ''
                )
                SELECT 
                    COALESCE(nama_customer, 'GUDANG') AS nama_induk, 
                    kd_daerah, 
                    customer_group, 
                    id_customer
                FROM split_groups WHERE customer_group = ".$list['id_customer']."");
                $data_induk = mysqli_fetch_array($query_induk);
                
                if(!empty($data_induk['customer_group'])){
                    $induk = !empty($data_induk['nama_induk']) ? $data_induk['nama_induk'] : '-';
                    $induk_daerah = !empty($data_induk['kd_daerah']) ? $data_induk['kd_daerah'] : '-';
                } else {
                    $induk = $list['nama_customer'];
                    $induk_daerah = $list['daerah'];
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A'.$baris.'', date('j',strtotime($list['tgl_realisasi'])))
                    ->setCellValue('B'.$baris.'', strtoupper($list['nama_cabang']))
                    ->setCellValue('C'.$baris.'', $list['tujuan'])
                    ->setCellValue('D'.$baris.'', $list['nama_customer'])
                    ->setCellValue('E'.$baris.'', $induk)
                    ->setCellValue('F'.$baris.'', $induk_daerah)
                    ->setCellValue('G'.$baris.'', $list['nmr_sj'])
                    ->setCellValue('H'.$baris.'', $list['plant'])
                    ->setCellValue('I'.$baris.'', $list['subplant'])
                    ->setCellValue('J'.$baris.'', $list['motif'])
                    ->setCellValue('K'.$baris.'', $list['warna'])
                    ->setCellValue('L'.$baris.'', $list['ukuran'])
                    ->setCellValue('M'.$baris.'', $list['tipe'])
                    ->setCellValue('N'.$baris.'', $list['exp'])
                    ->setCellValue('O'.$baris.'', $list['eco'])
                    ->setCellValue('P'.$baris.'', $list['total'])
                    ->setCellValue('Q'.$baris.'', $list['total_meter'])
                    ->setCellValue('R'.$baris.'', $list['total_point'])
                    ->setCellValue('S'.$baris.'', $list['status_point'])
                    ->setCellValue('T'.$baris.'', $list['switching'])
                    ->setCellValue('U'.$baris.'', $list['ket_switching'])
                    ->setCellValue('V'.$baris.'', $list['no_do'])
                    ->setCellValue('W'.$baris.'', $list['no_po'])
                    ->setCellValue('X'.$baris.'', $list['no_cont'])
                    ->setCellValue('Y'.$baris.'', $list['ekspedisi'])
                    ->setCellValue('Z'.$baris.'', $list['ket_1'])
                    ->setCellValue('AA'.$baris.'', $list['ket_2'])
                    ->setCellValue('AB'.$baris.'', $list['shading'])
                    ->setCellValue('AC'.$baris.'', $list['timbangan'])
                    ->setCellValue('AD'.$baris.'', $list['kondisi'])
                    ->setCellValue('AE'.$baris.'', strtoupper($list['user_created']));

                    $sheet->getStyle("L".$baris.":N".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                $baris++;
            }
        }

        // Redirect output to a client's web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Realisasi Detail All '.$bulan.' '.$tahun.'.xlsx"');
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
    }
?>