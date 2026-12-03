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

        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Data Master PO Detail');
        $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', $bulan.' '.$tahun.'');

        $sheet->getStyle("A4:Z4")->applyFromArray($styleTipe);
        $sheet->getStyle("A1")->applyFromArray($uk);

        $objPHPExcel->getActiveSheet()->getColumnDimension('A')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('B')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('C')->setWidth("20");
        $objPHPExcel->getActiveSheet()->getColumnDimension('D')->setWidth("40");
        $objPHPExcel->getActiveSheet()->getColumnDimension('E')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('F')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('G')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('H')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('I')->setWidth("30");
        $objPHPExcel->getActiveSheet()->getColumnDimension('J')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('K')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('L')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('M')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('N')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('O')->setWidth("10");
        $objPHPExcel->getActiveSheet()->getColumnDimension('P')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('Q')->setWidth("15");
        $objPHPExcel->getActiveSheet()->getColumnDimension('R')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('S')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('T')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('U')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('V')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('W')->setWidth('15');
        $objPHPExcel->getActiveSheet()->getColumnDimension('X')->setWidth('15');

        $objPHPExcel->setActiveSheetIndex(0)
            ->setCellValue('A4', 'Plant')
            ->setCellValue('B4', 'Daerah')
            ->setCellValue('C4', 'Gudang / BLK')
            ->setCellValue('D4', 'Customer')
            ->setCellValue('E4', 'Parent')
            ->setCellValue('F4', 'Parent Daerah')
            ->setCellValue('G4', 'Tgl PO')
            ->setCellValue('H4', 'No PO')
            ->setCellValue('I4', 'Ket PO')
            ->setCellValue('J4', 'Motif')
            ->setCellValue('K4', 'Kwalitas')
            ->setCellValue('L4', 'Warna')
            ->setCellValue('M4', 'Ukuran')
            ->setCellValue('N4', 'Tipe')
            ->setCellValue('O4', 'Forecast')
            ->setCellValue('P4', 'PO (Dus)')
            ->setCellValue('Q4', 'PO (Meter)')
            ->setCellValue('R4', 'Realisasi (Dus)')
            ->setCellValue('S4', 'Realisasi (Meter)')
            ->setCellValue('T4', 'Outstanding (Dus)')
            ->setCellValue('U4', 'Outstanding (Meter)')
            ->setCellValue('V4', 'Point')
            ->setCellValue('W4', 'Status Point')
            ->setCellValue('X4', 'Ket Switching')
            ->setCellValue('Y4', 'Periode PO')
            ->setCellValue('Z4', 'Created');

            $sql_laporan = mysqli_query($con, "SELECT plant, id_customer, daerah, nama_customer, nama_cabang,tujuan,ukuran,tipe,motif,warna,jml_forecast,IFNULL(jmlPO,'0') AS jmlPO,jml_real,
jml_out,user_created,tglpo,nopo,switching,ket_po,id_po_detail, kwalitas, id_po, id_barang, id_po_transaksi FROM(
SELECT DISTINCT a.plant,a.id_customer,a.daerah,a.nama_customer,a.nama_cabang,a.tujuan, a.ukuran, a.tipe,a.motif, a.warna, b.jml_forecast, 
a.jmlPO,IFNULL(c.jml_realisasi,'0') AS jml_real, 
IFNULL(a.jmlPO-c.jml_realisasi,'0') AS jml_out,a.user_created,a.tglpo,a.nopo,d.switching,a.ket_po,a.id_po_detail, a.kwalitas, a.id_po, a.id_barang, a.id_po_transaksi FROM (

SELECT DISTINCT plant,id_customer,daerah,nama_customer,nama_cabang,tujuan,ukuran,tipe,motif, warna,SUM(jmlPO) AS jmlPO,id_barang,id_po_detail,
GROUP_CONCAT(DISTINCT keterangan) AS ket_po,user_created,GROUP_CONCAT(DISTINCT tgl_po) AS tglpo,GROUP_CONCAT(DISTINCT no_po) AS nopo, kwalitas, id_po, id_po_transaksi FROM (
SELECT DISTINCT a.plant,d.id_customer,d.daerah,d.nama_customer,e.nama_cabang,d.tujuan,a.ukuran,a.tipe,a.motif, a.warna,z.jml_po AS jmlPO,a.id_barang,a.id_po_detail,z.keterangan,a.user_created,z.tgl_po,z.no_po, a.kwalitas, a.id_po, a.id_po_transaksi
FROM tbl_po_transaksi a 
LEFT JOIN tbl_po_transaksi_detail z ON a.id_po_detail = z.id_po_detail AND a.id_barang = z.id_barang
LEFT JOIN tbl_po c ON a.id_po = c.id_po 
LEFT JOIN tbl_po_detail d ON a.id_po_detail = d.id_po_detail LEFT JOIN tbl_cabang e ON d.daerah = e.kode_cabang 
WHERE c.bln_po = '$bulan' AND c.thn_po = '$tahun' $fltr) AS v GROUP BY plant, motif, warna, id_po_detail, kwalitas

) AS a LEFT JOIN(
SELECT c.plant,b.nama_customer,d.nama_cabang,b.tujuan,c.ukuran,c.tipe,c.motif, c.warna,c.jml_forecast,c.jml_po,c.id_barang,c.id_po_detail,
a.user_created,c.tgl_po,c.no_po,c.kwalitas
FROM tbl_po a, tbl_po_detail b, tbl_po_transaksi c,tbl_cabang d WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail AND b.daerah = d.kode_cabang
AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr GROUP BY c.plant,c.motif,c.warna,c.id_po_detail,c.kwalitas
) AS b ON a.id_barang = b.id_barang AND a.id_po_detail = b.id_po_detail  LEFT JOIN (
SELECT DISTINCT SUM(c.total) AS jml_realisasi,c.motif,c.warna,c.plant,c.id_po_detail,c.id_barang FROM tbl_po a, tbl_po_detail b,
tbl_po_realisasi c WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr
GROUP BY c.motif,c.warna,c.plant,c.id_po_detail ASC 
) AS c ON b.id_barang = c.id_barang AND b.id_po_detail = c.id_po_detail LEFT JOIN (
SELECT GROUP_CONCAT(DISTINCT ket_switching) AS switching,c.motif,c.warna,c.plant,c.id_po_detail,c.id_barang FROM tbl_po a, tbl_po_detail b,
tbl_po_realisasi c WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr
GROUP BY c.plant,c.motif,c.warna, c.id_po_detail
) AS d ON c.id_barang = d.id_barang AND c.id_po_detail = d.id_po_detail GROUP BY a.motif,a.warna,a.plant,a.id_po_detail, a.kwalitas ASC) AS v ORDER BY plant,nama_customer");

        if(mysqli_num_rows($sql_laporan) > 0) {
            $baris = 5;
            while($list = mysqli_fetch_array($sql_laporan)) {

                if($list['tgl_po'] == NULL || $list['tgl_po'] == '0000-00-00') {
                    $tgl_new = '';
                } else {
                    $tgl_new = date('d/m/Y',strtotime($list['tgl_po']));
                }

                if($list['kwalitas'] == 'Exp') {
                    $query_switch = mysqli_query($con,"SELECT a.motif, a.tgl_po, a.no_po, a.periode_po, a.ket_po, b.switching, b.switch FROM(
                        SELECT DISTINCT b.motif, GROUP_CONCAT(DISTINCT a.tgl_po) AS tgl_po, GROUP_CONCAT(DISTINCT a.no_po) AS no_po, GROUP_CONCAT(DISTINCT a.periode_po) AS periode_po, GROUP_CONCAT(DISTINCT a.keterangan) AS ket_po FROM tbl_po_transaksi_detail a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Exp'
                    AND a.id_po_transaksi = b.id_po_transaksi AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang
                    ) AS a LEFT JOIN (
                    SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Exp' AND a.exp != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang) AS b ON a.motif = b.motif");
                    $data_switch = mysqli_fetch_array($query_switch);

                    $query_total = mysqli_query($con,"SELECT IFNULL(a.jmlForecast,'0') AS jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter, IFNULL(c.tot,'0') AS tot, IFNULL(c.tot_meter,'0') AS tot_meter, IFNULL(c.tot_point,'0') AS tot_point, c.status_point FROM (SELECT IFNULL(jml_forecast,'0') AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
                    WHERE id_po_transaksi = '".$list['id_po_transaksi']."' AND kwalitas = 'Exp' GROUP BY id_po_transaksi
                    ) AS a LEFT JOIN (SELECT IFNULL(jmlPo,'0') AS jmlPo, IFNULL(jmlPoMeter,'0') AS jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT IFNULL(SUM(b.jml_po),'0') AS jmlPo, IFNULL(SUM(b.jml_po_meter),'0') AS jmlPoMeter,
                    a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
                    AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
                    ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_transaksi = '".$list['id_po_transaksi']."' AND a.kwalitas = 'Exp'
                    GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_transaksi
                    ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
                    SELECT IFNULL(SUM(exp),'0') AS tot, IFNULL(SUM(total_meter),'0') AS tot_meter, IFNULL(SUM(CASE WHEN status_point = 'checked' THEN total_point ELSE 0 END), '0') AS tot_point, status_point, plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
                    WHERE motif='".$list['motif']."' AND warna='".$list['warna']."' AND plant='".$list['plant']."' AND id_po_detail = '".$list['id_po_detail']."' AND exp != '0'
                    ) AS c ON b.id_po_detail = c.id_po_detail");
                } else if($list['kwalitas'] == 'Eco') {
                    $query_switch = mysqli_query($con,"SELECT a.motif, a.tgl_po, a.no_po, a.periode_po, a.ket_po, b.switching, b.switch FROM(
                        SELECT DISTINCT b.motif, GROUP_CONCAT(DISTINCT a.tgl_po) AS tgl_po, GROUP_CONCAT(DISTINCT a.no_po) AS no_po, GROUP_CONCAT(DISTINCT a.periode_po) AS periode_po, GROUP_CONCAT(DISTINCT a.keterangan) AS ket_po FROM tbl_po_transaksi_detail a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Eco'
                    AND a.id_po_transaksi = b.id_po_transaksi AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang
                    ) AS a LEFT JOIN (
                    SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Eco' AND a.eco != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang) AS b ON a.motif = b.motif");
                    $data_switch = mysqli_fetch_array($query_switch);

                    $query_total = mysqli_query($con,"SELECT IFNULL(a.jmlForecast,'0') AS jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter, IFNULL(c.tot,'0') AS tot, IFNULL(c.tot_meter,'0') AS tot_meter, IFNULL(c.tot_point,'0') AS tot_point, c.status_point FROM (SELECT IFNULL(jml_forecast,'0') AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
                    WHERE id_po_transaksi = '".$list['id_po_transaksi']."' AND kwalitas = 'Eco' GROUP BY id_po_transaksi
                    ) AS a LEFT JOIN (SELECT IFNULL(jmlPo,'0') AS jmlPo, IFNULL(jmlPoMeter,'0') AS jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT IFNULL(SUM(b.jml_po),'0') AS jmlPo, IFNULL(SUM(b.jml_po_meter),'0') AS jmlPoMeter,
                    a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
                    AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
                    ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_transaksi = '".$list['id_po_transaksi']."' AND a.kwalitas = 'Eco'
                    GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_transaksi
                    ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
                    SELECT IFNULL(SUM(eco),'0') AS tot, IFNULL(SUM(total_meter),'0') AS tot_meter, IFNULL(SUM(CASE WHEN status_point = 'checked' THEN total_point ELSE 0 END), '0') AS tot_point, status_point, plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
                    WHERE motif='".$list['motif']."' AND warna='".$list['warna']."' AND plant='".$list['plant']."' AND id_po_detail = '".$list['id_po_detail']."' AND eco != '0'
                    ) AS c ON b.id_po_detail = c.id_po_detail");
                }

                $data_total = mysqli_fetch_array($query_total);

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
                    ->setCellValue('A'.$baris.'', $list['plant'])
                    ->setCellValue('B'.$baris.'', strtoupper($list['nama_cabang']))
                    ->setCellValue('C'.$baris.'', $list['tujuan'])
                    ->setCellValue('D'.$baris.'', $list['nama_customer'])
                    ->setCellValue('E'.$baris.'', $induk)
                    ->setCellValue('F'.$baris.'', $induk_daerah)
                    ->setCellValue('G'.$baris.'', str_replace(","," / ",$data_switch['tgl_po']))
                    ->setCellValue('H'.$baris.'', str_replace(",","/",$data_switch['no_po']))
                    ->setCellValue('I'.$baris.'', str_replace(","," / ",$data_switch['ket_po']))
                    ->setCellValue('J'.$baris.'', $list['motif'])
                    ->setCellValue('K'.$baris.'', $list['kwalitas'])
                    ->setCellValue('L'.$baris.'', $list['warna'])
                    ->setCellValue('M'.$baris.'', $list['ukuran'])
                    ->setCellValue('N'.$baris.'', $list['tipe'])
                    ->setCellValue('O'.$baris.'', $data_total['jml_forecast'])
                    ->setCellValue('P'.$baris.'', $data_total['jmlPo'])
                    ->setCellValue('Q'.$baris.'', $data_total['jmlPoMeter'])
                    ->setCellValue('R'.$baris.'', $data_total['tot'])
                    ->setCellValue('S'.$baris.'', $data_total['tot_meter'])
                    ->setCellValue('T'.$baris.'', $data_total['jmlPo']-$data_total['tot'])
                    ->setCellValue('U'.$baris.'', $data_total['jmlPoMeter']-$data_total['tot_meter'])
                    ->setCellValue('V'.$baris.'', $data_total['tot_point'])
                    ->setCellValue('W'.$baris.'', $data_total['status_point'])
                    ->setCellValue('X'.$baris.'', str_replace(","," / ",$data_switch['switch']))
                    ->setCellValue('Y'.$baris.'', str_replace(","," / ",$data_switch['periode_po']))
                    ->setCellValue('Z'.$baris.'', strtoupper($list['user_created']));

                    $sheet->getStyle("O".$baris.":V".$baris."")->getNumberFormat()->setFormatCode("#,##0");
                $baris++;
            }
        }

        // Redirect output to a client's web browser (Excel2007)
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="Master PO Detail '.$bulan.' '.$tahun.'.xlsx"');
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
        // unset($objPHPExcel);
    }
?>