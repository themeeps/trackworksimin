<?php
require_once "../config.php";
require_once "../fungsi.php";
require_once "../Classes/PHPExcel.php";

if(isset($_GET['bln'])) {
    // Bersihkan buffer
    while (ob_get_level()) ob_end_clean();
    set_time_limit(0);
    ini_set('memory_limit', '512M');
    
    $objPHPExcel = new PHPExcel();
    $objPHPExcel->getActiveSheet()->getStyle("A1:AE1")->getFont()->setBold(true);
    $sheet       = $objPHPExcel->getActiveSheet();

    $bulan    = $_GET['bln'];
    $tahun    = $_GET['thn'];
    $users    = $_SESSION['userapp'];

    $bln_angka = bulanKeAngka($bulan);
    
    // ============ FILTER USER ============
    $fltr = '';
    $userFilter = '';
    
    if(isset($_GET['all_user']) && $_GET['all_user'] == '1') {
        // Download semua user - tidak ada filter
        $userFilter = '';
    } elseif(isset($_GET['user_created']) && is_array($_GET['user_created']) && count($_GET['user_created']) > 0) {
        // Filter berdasarkan user yang dipilih
        $userList = array();
        foreach($_GET['user_created'] as $u) {
            $userList[] = "'" . mysqli_real_escape_string($con, $u) . "'";
        }
        $userFilter = " AND x.user_created IN (" . implode(',', $userList) . ")";
    }
    // =====================================

    // ============ FILTER DAERAH ============
    $daerahFilter = '';
    
    if(isset($_GET['all_daerah']) && $_GET['all_daerah'] == '1') {
        // Download semua daerah - tidak ada filter
        $daerahFilter = '';
    } elseif(isset($_GET['daerah']) && is_array($_GET['daerah']) && count($_GET['daerah']) > 0) {
        // Filter berdasarkan daerah yang dipilih
        $daerahList = array();
        foreach($_GET['daerah'] as $d) {
            $daerahList[] = "'" . mysqli_real_escape_string($con, $d) . "'";
        }
        $daerahFilter = " AND x.daerah IN (" . implode(',', $daerahList) . ")";
    }
    // =====================================
    
    $periode = $tahun . '-' . str_pad($bln_angka, 2, '0', STR_PAD_LEFT);

    $styleTipe = array(
        'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER,'rotation'=>0),
        'fill'      => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'f7d21c')),
        'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
        'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => '000000'), 'name'  => 'Arial')
    );

    $uk = array(
        'font' => array('bold' => true, 'size' => 14, 'color' => array('rgb' => '000000'), 'name'  => 'Arial')
    );

    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A1', 'Data Master PO Detail');
    $objPHPExcel->setActiveSheetIndex(0)->setCellValue('A2', $bulan.' '.$tahun);
    $sheet->getStyle("A4:AE4")->applyFromArray($styleTipe);
    $sheet->getStyle("A1")->applyFromArray($uk);

    // Lebar kolom
    $columnWidths = array(
        'A' => "10", 'B' => "10", 'C' => "20", 'D' => "40", 'E' => "10", 'F' => "15",
        'G' => "10", 'H' => "15", 'I' => "30", 'J' => "15", 'K' => "15", 'L' => "15",
        'M' => "15", 'N' => "10", 'O' => "10", 'P' => "15", 'Q' => "15", 'R' => "15",
        'S' => "15", 'T' => "15", 'U' => "15", 'V' => "15", 'W' => "15", 'X' => "15",
        'Y' => "15", 'Z' => "15", 'AA' => "15", 'AB' => "35", 'AC' => "25", 
        'AD' => "20", 'AE' => "35"
    );
    
    foreach($columnWidths as $col => $width) {
        $objPHPExcel->getActiveSheet()->getColumnDimension($col)->setWidth($width);
    }

    // Header kolom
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
        ->setCellValue('K4', 'Warna')
        ->setCellValue('L4', 'Kwalitas')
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
        ->setCellValue('Z4', 'Created')
        ->setCellValue('AA4', 'Tgl Input')
        ->setCellValue('AB4', 'Available')
        ->setCellValue('AC4', 'Produksi')
        ->setCellValue('AD4', 'Status Barang')
        ->setCellValue('AE4', 'Keterangan Status');

    // QUERY STOK PRODUKSI - Mengadopsi dari file DataTable
    $stok_subquery = "
        SELECT 
            motif, 
            warna, 
            ukuran,
            target_kwalitas,
            GROUP_CONCAT(
                CONCAT(REPLACE(plant, 'Plant ', 'P'), ' ', components)
                ORDER BY plant
                SEPARATOR ', '
            ) AS available,
            GROUP_CONCAT(
                tgl_component
                ORDER BY plant
                SEPARATOR ', '
            ) AS tgl_info
        FROM (
            SELECT 
                motif, warna, ukuran, plant, target_kwalitas,
                CONCAT_WS(' & ',
                    IF(SUM(prod_qty) > 0, CONCAT('PROD ', SUM(prod_qty)), NULL),
                    IF(SUM(stok_qty) > 0, CONCAT('STOK ', SUM(stok_qty)), NULL)
                ) AS components,
                IF(SUM(prod_qty) > 0, 
                   CONCAT(REPLACE(plant, 'Plant ', 'P'), ' TGL ',
                          DATE_FORMAT(MIN(tgl_awal), '%d-%m-%Y')
                   ), NULL) AS tgl_component
            FROM (
                -- PROD untuk target Exp
                SELECT motif, warna, ukuran, plant, 'Exp' AS target_kwalitas,
                       qty AS prod_qty, 0 AS stok_qty,
                       tgl_awal,
                       tgl_akhir
                FROM tbl_stok_produksi 
                WHERE ket = 'PROD' 
                  AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
                UNION ALL
                -- PROD untuk target Eco
                SELECT motif, warna, ukuran, plant, 'Eco' AS target_kwalitas,
                       qty AS prod_qty, 0 AS stok_qty,
                       tgl_awal,
                       tgl_akhir
                FROM tbl_stok_produksi 
                WHERE ket = 'PROD'
                  AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
                UNION ALL
                -- STOK sesuai kualitas asli
                SELECT motif, warna, ukuran, plant, kwalitas AS target_kwalitas,
                       0 AS prod_qty, qty AS stok_qty,
                       tgl_awal,
                       NULL AS tgl_akhir
                FROM tbl_stok_produksi 
                WHERE ket = 'STOK'
                  AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
            ) AS base
            GROUP BY motif, warna, ukuran, plant, target_kwalitas
            HAVING SUM(prod_qty) + SUM(stok_qty) > 0
        ) AS per_plant
        GROUP BY motif, warna, ukuran, target_kwalitas
    ";

    // Simpan hasil query stok ke dalam cache untuk akses cepat
    $stokCache = array();
    $qStokAll = mysqli_query($con, $stok_subquery);
    if ($qStokAll) {
        while ($rowStok = mysqli_fetch_assoc($qStokAll)) {
            $key = $rowStok['motif'] . '_' . $rowStok['warna'] . '_' . $rowStok['ukuran'] . '_' . $rowStok['target_kwalitas'];
            $stokCache[$key] = array(
                'available' => $rowStok['available'] ? $rowStok['available'] : '-',
                'tgl_info' => $rowStok['tgl_info'] ? $rowStok['tgl_info'] : ''
            );
        }
    }

    // QUERY UTAMA PO - dengan filter user
    $sql_laporan = mysqli_query($con, "SELECT 
        plant, id_customer, daerah, nama_customer, nama_cabang, tujuan, ukuran, tipe, motif, warna, 
        jml_forecast, IFNULL(jmlPO,'0') AS jmlPO, jml_real, jml_out, user_created, tglpo, nopo, 
        switching, ket_po, id_po_detail, kwalitas, id_po, id_barang, id_po_transaksi, created_at 
    FROM (
        SELECT DISTINCT 
            x.plant, x.id_customer, x.daerah, x.nama_customer, x.nama_cabang, x.tujuan, 
            x.ukuran, x.tipe, x.motif, x.warna, b.jml_forecast, 
            x.jmlPO, IFNULL(c.jml_realisasi,'0') AS jml_real, 
            IFNULL(x.jmlPO - c.jml_realisasi,'0') AS jml_out,
            x.user_created, x.tglpo, x.nopo, d.switching, x.ket_po, 
            x.id_po_detail, x.kwalitas, x.id_po, x.id_barang, x.id_po_transaksi,
            x.created_at
        FROM (
            SELECT 
                plant, id_customer, daerah, nama_customer, nama_cabang, tujuan, 
                ukuran, tipe, motif, warna, SUM(jmlPO) AS jmlPO, 
                id_barang, id_po_detail, GROUP_CONCAT(DISTINCT keterangan) AS ket_po,
                user_created, GROUP_CONCAT(DISTINCT tgl_po) AS tglpo, 
                GROUP_CONCAT(DISTINCT no_po) AS nopo, kwalitas, id_po, 
                id_po_transaksi, MAX(created_at) AS created_at
            FROM (
                SELECT DISTINCT 
                    a.plant, d.id_customer, d.daerah, d.nama_customer, 
                    e.nama_cabang, d.tujuan, a.ukuran, a.tipe, a.motif, a.warna,
                    z.jml_po AS jmlPO, a.id_barang, a.id_po_detail, 
                    z.keterangan, a.user_created, z.tgl_po, z.no_po, 
                    a.kwalitas, a.id_po, a.id_po_transaksi, a.created_at
                FROM tbl_po_transaksi a 
                LEFT JOIN tbl_po_transaksi_detail z ON a.id_po_detail = z.id_po_detail AND a.id_barang = z.id_barang
                LEFT JOIN tbl_po c ON a.id_po = c.id_po 
                LEFT JOIN tbl_po_detail d ON a.id_po_detail = d.id_po_detail 
                LEFT JOIN tbl_cabang e ON d.daerah = e.kode_cabang 
                WHERE c.bln_po = '$bulan' AND c.thn_po = '$tahun' $fltr
            ) AS v 
            GROUP BY plant, motif, warna, id_po_detail, kwalitas
        ) AS x 
        LEFT JOIN (
            SELECT 
                c.plant, b.nama_customer, d.nama_cabang, b.tujuan, 
                c.ukuran, c.tipe, c.motif, c.warna, c.jml_forecast, 
                c.jml_po, c.id_barang, c.id_po_detail, a.user_created, 
                c.tgl_po, c.no_po, c.kwalitas
            FROM tbl_po a, tbl_po_detail b, tbl_po_transaksi c, tbl_cabang d 
            WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail 
                AND b.daerah = d.kode_cabang
                AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr 
            GROUP BY c.plant, c.motif, c.warna, c.id_po_detail, c.kwalitas
        ) AS b ON x.id_barang = b.id_barang AND x.id_po_detail = b.id_po_detail  
        LEFT JOIN (
            SELECT 
                SUM(c.total) AS jml_realisasi, c.motif, c.warna, c.plant, 
                c.id_po_detail, c.id_barang 
            FROM tbl_po a, tbl_po_detail b, tbl_po_realisasi c 
            WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail 
                AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr
            GROUP BY c.motif, c.warna, c.plant, c.id_po_detail 
        ) AS c ON b.id_barang = c.id_barang AND b.id_po_detail = c.id_po_detail 
        LEFT JOIN (
            SELECT 
                GROUP_CONCAT(DISTINCT ket_switching) AS switching, 
                c.motif, c.warna, c.plant, c.id_po_detail, c.id_barang 
            FROM tbl_po a, tbl_po_detail b, tbl_po_realisasi c 
            WHERE a.id_po = b.id_po AND b.id_po_detail = c.id_po_detail 
                AND a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr
            GROUP BY c.plant, c.motif, c.warna, c.id_po_detail
        ) AS d ON c.id_barang = d.id_barang AND c.id_po_detail = d.id_po_detail 
        GROUP BY x.motif, x.warna, x.plant, x.id_po_detail, x.kwalitas 
        HAVING 1=1 $userFilter $daerahFilter
    ) AS hasil
    ORDER BY plant, nama_customer");

    if(mysqli_num_rows($sql_laporan) > 0) {
        $baris = 5;
        $switchCache = array();
        $totalCache = array();
        $indukCache = array();
        
        while($list = mysqli_fetch_array($sql_laporan)) {
            // Ambil data stok dari cache
            $stokKey = $list['motif'] . '_' . $list['warna'] . '_' . $list['ukuran'] . '_' . $list['kwalitas'];
            if (isset($stokCache[$stokKey])) {
                $available = $stokCache[$stokKey]['available'];
                $tgl_info = $stokCache[$stokKey]['tgl_info'];
            } else {
                // Jika tidak ada di cache, coba query langsung dengan pendekatan baru
                $qStok = mysqli_query($con, "
                    SELECT 
                        GROUP_CONCAT(
                            CONCAT(REPLACE(plant, 'Plant ', 'P'), ' ', components)
                            ORDER BY plant
                            SEPARATOR ', '
                        ) AS available,
                        GROUP_CONCAT(
                            tgl_component
                            ORDER BY plant
                            SEPARATOR ', '
                        ) AS tgl_info
                    FROM (
                        SELECT 
                            plant,
                            CONCAT_WS(' & ',
                                IF(SUM(prod_qty) > 0, CONCAT('PROD ', SUM(prod_qty)), NULL),
                                IF(SUM(stok_qty) > 0, CONCAT('STOK ', SUM(stok_qty)), NULL)
                            ) AS components,
                            IF(SUM(prod_qty) > 0, 
                               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' TGL ',
                                      DATE_FORMAT(MIN(tgl_awal), '%d-%m-%Y')
                               ), NULL) AS tgl_component
                        FROM (
                            SELECT plant,
                                   qty AS prod_qty, 0 AS stok_qty,
                                   tgl_awal
                            FROM tbl_stok_produksi 
                            WHERE ket = 'PROD' 
                              AND motif = '".$list['motif']."'
                              AND warna = '".$list['warna']."'
                              AND ukuran = '".$list['ukuran']."'
                              AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
                            UNION ALL
                            SELECT plant,
                                   0 AS prod_qty, qty AS stok_qty,
                                   tgl_awal
                            FROM tbl_stok_produksi 
                            WHERE ket = 'STOK'
                              AND motif = '".$list['motif']."'
                              AND warna = '".$list['warna']."'
                              AND ukuran = '".$list['ukuran']."'
                              AND kwalitas = '".$list['kwalitas']."'
                              AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
                        ) AS base
                        GROUP BY plant
                        HAVING SUM(prod_qty) + SUM(stok_qty) > 0
                    ) AS per_plant
                ");
                
                if ($qStok && mysqli_num_rows($qStok) > 0) {
                    $rowStok = mysqli_fetch_assoc($qStok);
                    $available = $rowStok['available'] ? $rowStok['available'] : '-';
                    $tgl_info = $rowStok['tgl_info'] ? $rowStok['tgl_info'] : '';
                    // Simpan ke cache
                    $stokCache[$stokKey] = array(
                        'available' => $available,
                        'tgl_info' => $tgl_info
                    );
                } else {
                    $available = '-';
                    $tgl_info = '';
                    $stokCache[$stokKey] = array(
                        'available' => '-',
                        'tgl_info' => ''
                    );
                }
            }

            // AMBIL STATUS BARANG DAN KETERANGAN STATUS
            $query_status = mysqli_query($con, "
                SELECT status_barang, keterangan_status 
                FROM tbl_po_transaksi 
                WHERE id_po_transaksi = '".$list['id_po_transaksi']."'
            ");
            $data_status = mysqli_fetch_assoc($query_status);
            
            $status_barang = isset($data_status['status_barang']) ? $data_status['status_barang'] : 'Ready';
            $keterangan_status = isset($data_status['keterangan_status']) ? $data_status['keterangan_status'] : '';

            // Proses tanggal
            if($list['tglpo'] == NULL || $list['tglpo'] == '0000-00-00') {
                $tgl_new = '';
            } else {
                $tgl_new = date('d/m/Y',strtotime($list['tglpo']));
            }

            if($list['created_at'] == NULL || $list['created_at'] == '0000-00-00 00:00:00') {
                $tgl_input = '';
            } else {
                $tgl_input = date('d/m/Y', strtotime($list['created_at']));
            }
            
            // Switch cache
            $switchKey = $list['id_po_detail'] . '_' . $list['motif'] . '_' . $list['warna'] . '_' . $list['plant'] . '_' . $list['kwalitas'] . '_' . $list['id_barang'];
            if(!isset($switchCache[$switchKey])) {
                if($list['kwalitas'] == 'Exp') {
                    $query_switch = mysqli_query($con,"SELECT a.motif, a.tgl_po, a.no_po, a.periode_po, a.ket_po, b.switching, b.switch FROM(
                        SELECT DISTINCT b.motif, GROUP_CONCAT(DISTINCT a.tgl_po) AS tgl_po, GROUP_CONCAT(DISTINCT a.no_po) AS no_po, GROUP_CONCAT(DISTINCT a.periode_po) AS periode_po, GROUP_CONCAT(DISTINCT a.keterangan) AS ket_po FROM tbl_po_transaksi_detail a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Exp'
                    AND a.id_po_transaksi = b.id_po_transaksi AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang
                    ) AS a LEFT JOIN (
                    SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Exp' AND a.exp != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang) AS b ON a.motif = b.motif");
                } else {
                    $query_switch = mysqli_query($con,"SELECT a.motif, a.tgl_po, a.no_po, a.periode_po, a.ket_po, b.switching, b.switch FROM(
                        SELECT DISTINCT b.motif, GROUP_CONCAT(DISTINCT a.tgl_po) AS tgl_po, GROUP_CONCAT(DISTINCT a.no_po) AS no_po, GROUP_CONCAT(DISTINCT a.periode_po) AS periode_po, GROUP_CONCAT(DISTINCT a.keterangan) AS ket_po FROM tbl_po_transaksi_detail a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Eco'
                    AND a.id_po_transaksi = b.id_po_transaksi AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang
                    ) AS a LEFT JOIN (
                    SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
                    WHERE a.motif='".$list['motif']."' AND a.warna='".$list['warna']."' AND a.plant='".$list['plant']."' AND a.id_po = '".$list['id_po']."' AND a.id_po_detail = '".$list['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$list['id_barang']."' AND b.kwalitas = 'Eco' AND a.eco != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang) AS b ON a.motif = b.motif");
                }
                $data_switch = mysqli_fetch_array($query_switch);
                if(!$data_switch) {
                    $data_switch = array('tgl_po' => '', 'no_po' => '', 'ket_po' => '', 'switch' => '', 'periode_po' => '');
                }
                $switchCache[$switchKey] = $data_switch;
            } else {
                $data_switch = $switchCache[$switchKey];
            }

            // Total cache
            $totalKey = $list['id_po_transaksi'] . '_' . $list['kwalitas'] . '_' . $list['motif'] . '_' . $list['warna'] . '_' . $list['plant'] . '_' . $list['id_po_detail'];
            if(!isset($totalCache[$totalKey])) {
                if($list['kwalitas'] == 'Exp') {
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
                } else {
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
                if(!$data_total) $data_total = array('jmlForecast'=>0,'jmlPo'=>0,'jmlPoMeter'=>0,'tot'=>0,'tot_meter'=>0,'tot_point'=>0,'status_point'=>'');
                $totalCache[$totalKey] = $data_total;
            } else {
                $data_total = $totalCache[$totalKey];
            }

            // Induk cache
            $indukKey = $list['daerah'] . '_' . $list['id_customer'];
            if(!isset($indukCache[$indukKey])) {
                $query_induk = mysqli_query($con,"WITH RECURSIVE split_groups AS (
                    SELECT a.kd_daerah, a.id_customer, b.nama_customer,
                        SUBSTRING_INDEX(a.customer_group, ',', 1) AS customer_group,
                        SUBSTRING(a.customer_group, LENGTH(SUBSTRING_INDEX(a.customer_group, ',', 1)) + 2) AS remaining_groups
                    FROM tbl_users_toko a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                    WHERE a.kd_daerah = '".$list['daerah']."'
                    UNION ALL
                    SELECT a.kd_daerah, a.id_customer, b.nama_customer,
                        SUBSTRING_INDEX(a.remaining_groups, ',', 1) AS customer_group,
                        SUBSTRING(a.remaining_groups, LENGTH(SUBSTRING_INDEX(a.remaining_groups, ',', 1)) + 2) AS remaining_groups
                    FROM split_groups a LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                    WHERE a.remaining_groups != ''
                ) SELECT COALESCE(nama_customer, 'GUDANG') AS nama_induk, kd_daerah, customer_group, id_customer FROM split_groups WHERE customer_group = ".$list['id_customer']);
                $data_induk = mysqli_fetch_array($query_induk);
                if(!empty($data_induk['customer_group'])){
                    $induk = !empty($data_induk['nama_induk']) ? $data_induk['nama_induk'] : '-';
                    $induk_daerah = !empty($data_induk['kd_daerah']) ? $data_induk['kd_daerah'] : '-';
                } else {
                    $induk = $list['nama_customer'];
                    $induk_daerah = $list['daerah'];
                }
                $indukCache[$indukKey] = array('induk' => $induk, 'induk_daerah' => $induk_daerah);
            } else {
                $induk = $indukCache[$indukKey]['induk'];
                $induk_daerah = $indukCache[$indukKey]['induk_daerah'];
            }

            // Set data ke Excel
            $objPHPExcel->setActiveSheetIndex(0)
                ->setCellValue('A'.$baris, $list['plant'])
                ->setCellValue('B'.$baris, strtoupper($list['nama_cabang']))
                ->setCellValue('C'.$baris, $list['tujuan'])
                ->setCellValue('D'.$baris, $list['nama_customer'])
                ->setCellValue('E'.$baris, $induk)
                ->setCellValue('F'.$baris, $induk_daerah)
                ->setCellValue('G'.$baris, str_replace(","," / ",$data_switch['tgl_po']))
                ->setCellValue('H'.$baris, str_replace(",","/",$data_switch['no_po']))
                ->setCellValue('I'.$baris, str_replace(","," / ",$data_switch['ket_po']))
                ->setCellValue('J'.$baris, $list['motif'])
                ->setCellValue('K'.$baris, strtoupper($list['warna']))
                ->setCellValue('L'.$baris, $list['kwalitas'])
                ->setCellValue('M'.$baris, $list['ukuran'])
                ->setCellValue('N'.$baris, $list['tipe'])
                ->setCellValue('O'.$baris, $data_total['jmlForecast'])
                ->setCellValue('P'.$baris, $data_total['jmlPo'])
                ->setCellValue('Q'.$baris, $data_total['jmlPoMeter'])
                ->setCellValue('R'.$baris, $data_total['tot'])
                ->setCellValue('S'.$baris, $data_total['tot_meter'])
                ->setCellValue('T'.$baris, $data_total['jmlPo'] - $data_total['tot'])
                ->setCellValue('U'.$baris, $data_total['jmlPoMeter'] - $data_total['tot_meter'])
                ->setCellValue('V'.$baris, $data_total['tot_point'])
                ->setCellValue('W'.$baris, $data_total['status_point'])
                ->setCellValue('X'.$baris, str_replace(","," / ",$data_switch['switch']))
                ->setCellValue('Y'.$baris, str_replace(","," / ",$data_switch['periode_po']))
                ->setCellValue('Z'.$baris, strtoupper($list['user_created']))
                ->setCellValue('AA'.$baris, $tgl_input)
                ->setCellValue('AB'.$baris, $available)
                ->setCellValue('AC'.$baris, $tgl_info)
                ->setCellValue('AD'.$baris, $status_barang)
                ->setCellValue('AE'.$baris, $keterangan_status);

            $sheet->getStyle("O".$baris.":V".$baris)->getNumberFormat()->setFormatCode("#,##0");
            $baris++;
        }
    }

    while (ob_get_level()) ob_end_clean();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="Master PO Detail '.$bulan.' '.$tahun.'.xlsx"');
    header('Cache-Control: max-age=0');
    $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
    $objWriter->save('php://output');
    exit();
}
?>