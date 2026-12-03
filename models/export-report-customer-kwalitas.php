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

        $sheet->getStyle("A4:L4")->applyFromArray($styleTipe);
        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth("15");

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A4', 'Daerah')
            ->setCellValue('B4', 'Gudang / BLK')
            ->setCellValue('C4', 'Customer')
            ->setCellValue('D4', 'Kwalitas')
            ->setCellValue('E4', 'Forecast')
            ->setCellValue('F4', 'PO (Dus)')
            ->setCellValue('G4', 'PO (Meter)')
            ->setCellValue('H4', 'Realisasi (Dus)')
            ->setCellValue('I4', 'Realisasi (Meter)')
            ->setCellValue('J4', 'Outstanding (Dus)')
            ->setCellValue('K4', 'Outstanding (Meter)')
            ->setCellValue('L4', 'Created');

        $sql_laporan = mysqli_query($con, "SELECT DISTINCT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, a.nama_cabang,b.kwalitas FROM (SELECT a.id_po_detail,a.id_po,a.id_forecast,a.id_customer,a.bln_po,a.thn_po,a.nama_customer,a.tujuan,a.user_created, b.nama_cabang FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr) AS a LEFT JOIN (SELECT IFNULL(SUM(b.total),'0') AS tot,c.kwalitas,a.id_po_detail FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail LEFT JOIN tbl_po_transaksi c ON a.id_po_detail = c.id_po_detail WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr GROUP BY a.id_po_detail, c.kwalitas) AS b ON a.id_po_detail = b.id_po_detail ORDER BY a.nama_customer, b.kwalitas");

        if(mysqli_num_rows($sql_laporan) > 0) {
            $baris = 5;
            while($list = mysqli_fetch_array($sql_laporan)) {

                if($list['kwalitas'] == 'Exp') {

                    $query_total = mysqli_query($con,"SELECT IFNULL(a.jmlForecast,'0') as jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter, IFNULL(c.tot,'0') AS tot, IFNULL(c.tot_meter,'0') AS tot_meter, IFNULL(b.jmlPo-c.tot,'0') as outstand, IFNULL(b.jmlPoMeter-c.tot_meter,'0') as outstand_meter FROM (
                    SELECT SUM(jml_forecast) AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
                    WHERE id_po_detail = '".$list['id_po_detail']."' AND kwalitas = 'Exp'
                    ) AS a LEFT JOIN (SELECT SUM(jmlPo) AS jmlPo, SUM(jmlPoMeter) AS jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT SUM(b.jml_po) AS jmlPo,SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
                    AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
                    ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_detail = '".$list['id_po_detail']."' AND a.kwalitas = 'Exp'
                    GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_detail
                    ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
                    SELECT SUM(exp) AS tot,SUM(total_meter) AS tot_meter,plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
                    WHERE id_po_detail = '".$list['id_po_detail']."'
                    ) AS c ON b.id_po_detail = c.id_po_detail");
                } else {
                    $query_total = mysqli_query($con,"SELECT IFNULL(a.jmlForecast,'0') as jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter, IFNULL(c.tot,'0') AS tot, IFNULL(c.tot_meter,'0') AS tot_meter, IFNULL(b.jmlPo-c.tot,'0') as outstand, IFNULL(b.jmlPoMeter-c.tot_meter,'0') as outstand_meter FROM (
                        SELECT SUM(jml_forecast) AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
                        WHERE id_po_detail = '".$list['id_po_detail']."' AND kwalitas = 'Eco'
                        ) AS a LEFT JOIN (SELECT SUM(jmlPo) AS jmlPo, SUM(jmlPoMeter) AS jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT SUM(b.jml_po) AS jmlPo,SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
                        AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
                        ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_detail = '".$list['id_po_detail']."' AND a.kwalitas = 'Eco'
                        GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_detail
                        ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
                        SELECT SUM(eco) AS tot,SUM(total_meter) AS tot_meter,plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
                        WHERE id_po_detail = '".$list['id_po_detail']."'
                        ) AS c ON b.id_po_detail = c.id_po_detail");
                }

                $data_total = mysqli_fetch_array($query_total);

                if($list['tgl_po'] == NULL || $list['tgl_po'] == '0000-00-00') {
                    $tgl_new = '';
                } else {
                    $tgl_new = date('d/m/Y',strtotime($list['tgl_po']));
                }

                $objPHPExcel->setActiveSheetIndex(0)
                    ->setCellValue('A'.$baris.'', strtoupper($list['nama_cabang']))
                    ->setCellValue('B'.$baris.'', $list['tujuan'])
                    ->setCellValue('C'.$baris.'', $list['nama_customer'])
                    ->setCellValue('D'.$baris.'', $list['kwalitas'])
                    ->setCellValue('E'.$baris.'', $data_total['jmlForecast'])
                    ->setCellValue('F'.$baris.'', $data_total['jmlPo'])
                    ->setCellValue('G'.$baris.'', $data_total['jmlPoMeter'])
                    ->setCellValue('H'.$baris.'', $data_total['tot'])
                    ->setCellValue('I'.$baris.'', $data_total['tot_meter'])
                    ->setCellValue('J'.$baris.'', $data_total['outstand'])
                    ->setCellValue('K'.$baris.'', $data_total['outstand_meter'])
                    ->setCellValue('L'.$baris.'', strtoupper($list['user_created']));
                    $sheet->getStyle("D".$baris.":L".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                $baris++;
            }
        }

        // Redirect output to a client's web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Master PO Kwalitas '.$bulan.' '.$tahun.'.xlsx"');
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