<?php
	require_once "../config.php";
	require_once "../Classes/PHPExcel.php";

    if(isset($_GET['bln'])) {
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->getActiveSheet()->getStyle("A1:L1")->getFont()->setBold(true);
        $sheet       = $objPHPExcel->getActiveSheet();

        $bulan    = $_GET['bln'];
		$tahun    = $_GET['thn'];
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

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Data Master PO');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', $bulan.' '.$tahun.'');

        $sheet->getStyle("A4:K4")->applyFromArray($styleTipe);
        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("15");

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A4', 'Daerah')
            ->setCellValue('B4', 'Gudang / BLK')
            ->setCellValue('C4', 'Customer')
            ->setCellValue('D4', 'Forecast')
            ->setCellValue('E4', 'PO (Dus)')
            ->setCellValue('F4', 'PO (Meter)')
            ->setCellValue('G4', 'Realisasi (Dus)')
            ->setCellValue('H4', 'Realisasi (Meter)')
            ->setCellValue('I4', 'Outstanding (Dus)')
            ->setCellValue('J4', 'Outstanding (Meter)')
            ->setCellValue('K4', 'Created');

                $sql_laporan = mysqli_query($con, "SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang,
IFNULL(b.jmlForecast,'0') AS jmlForecast,IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter,
IFNULL(b.tot+b.tots,'0') AS jml_real,IFNULL(b.tot_meter+b.tots_meter,'0') AS jml_real_meter,
IFNULL(b.jmlPo-(b.tot+b.tots),'0') AS jml_out, IFNULL(b.jmlPoMeter-(b.tot_meter+b.tots_meter),'0') AS jml_out_meter FROM (
SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, b.nama_cabang
FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr
) AS a LEFT JOIN (
SELECT a.id_po_detail,a.jmlForecast, b.jmlPo, b.jmlPoMeter, p.tots_meter, c.tot_meter, c.tot, p.tots FROM (
SELECT SUM(jml_forecast) AS jmlForecast, id_po_detail FROM tbl_po_transaksi GROUP BY id_po_detail
) AS a LEFT JOIN (
SELECT SUM(jml_po) AS jmlPo, SUM(jml_po_meter) AS jmlPoMeter,id_po_detail FROM tbl_po_transaksi_detail GROUP BY id_po_detail
) AS b ON a.id_po_detail = b.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.exp),'0') AS tots,IFNULL(SUM(b.total_meter),'0') AS tots_meter,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Exp' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS p ON a.id_po_detail = p.id_po_detail LEFT JOIN (
SELECT IFNULL(SUM(b.eco),'0') AS tot, IFNULL(SUM(b.total_meter),'0') AS tot_meter,a.id_po_detail, b.motif FROM tbl_po_transaksi a LEFT JOIN tbl_po_realisasi b ON a.motif = b.motif AND a.warna = b.warna 
AND a.kwalitas = 'Eco' AND a.plant = b.plant AND a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail
) AS c ON a.id_po_detail = c.id_po_detail) AS b ON a.id_po_detail = b.id_po_detail GROUP BY a.id_po_detail");

        if(mysqli_num_rows($sql_laporan) > 0) {
            $baris = 5;
            while($list = mysqli_fetch_array($sql_laporan)) {

                if($list['tgl_po'] == NULL || $list['tgl_po'] == '0000-00-00') {
                    $tgl_new = '';
                } else {
                    $tgl_new = date('d/m/Y',strtotime($list['tgl_po']));
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A'.$baris.'', strtoupper($list['nama_cabang']))
                    ->setCellValue('B'.$baris.'', $list['tujuan'])
                    ->setCellValue('C'.$baris.'', $list['nama_customer'])
                    ->setCellValue('D'.$baris.'', $list['jmlForecast'])
                    ->setCellValue('E'.$baris.'', $list['jmlPo'])
                    ->setCellValue('F'.$baris.'', $list['jmlPoMeter'])
                    ->setCellValue('G'.$baris.'', $list['jml_real'])
                    ->setCellValue('H'.$baris.'', $list['jml_real_meter'])
                    ->setCellValue('I'.$baris.'', $list['jml_out'])
                    ->setCellValue('J'.$baris.'', $list['jml_out_meter'])
                    ->setCellValue('K'.$baris.'', strtoupper($list['user_created']));
                    $sheet->getStyle("D".$baris.":K".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                $baris++;
            }
        }

        // Redirect output to a client's web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Master PO '.$bulan.' '.$tahun.'.xlsx"');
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