<?php

	include "../config.php";
    include "../fungsi.php";

    $bln    = isset($_GET['bln']) ? $_GET['bln'] : '';
    $thn    = isset($_GET['thn']) ? $_GET['thn'] : date('Y');
    $satuan = isset($_GET['satuan']) ? $_GET['satuan'] : 'Dus';

    // terima string koma -> jadikan array
    $region = isset($_GET['region']) && $_GET['region'] !== '' ? explode(',', $_GET['region']) : [];
    $daerah = isset($_GET['daerah']) && $_GET['daerah'] !== '' ? explode(',', $_GET['daerah']) : [];
    $brand  = isset($_GET['brand'])  && $_GET['brand']  !== '' ? explode(',', $_GET['brand'])  : [];
    $user_created = isset($_GET['user_created']) && $_GET['user_created'] !== '' ? explode(',', $_GET['user_created']) : [];

    $user_created = array_map('trim', $user_created);
    $user_created = array_filter($user_created);

    // FILTER KHUSUS TARGET BERDASARKAN CABANG USER*
    $whereUserCreatedTarget = '';
    $whereUserCreatedPO = '';

    if (!empty($user_created) && !in_array('all', $user_created)) {

        $userCreatedTargetList = array_map(function ($v) use ($con) {
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $user_created);

        $whereUserCreatedTarget = "
            AND EXISTS (
                SELECT 1
                FROM tbl_po_detail p
                WHERE p.daerah = c.kode_cabang
                AND p.user_created IN (" . implode(',', $userCreatedTargetList) . ")
            )
        ";
    }

    if (!empty($user_created) && !in_array('all', $user_created)) {

        $userCreatedPOList = array_map(function ($v) use ($con) {
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $user_created);

        $whereUserCreatedPO = "
            AND a.user_created IN (" . implode(',', $userCreatedPOList) . ")
        ";
    }
    
    // kumpulkan kondisi region + daerah ke satu array
    $conds = [];
    if (!in_array('all', $region) && !empty($region)) {
        $regionQuery = array_map(function($v) use ($con){
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $region);
        $conds[] = "c.kode_region IN (" . implode(",", $regionQuery) . ")";
    }

    if (!in_array('all', $daerah) && !empty($daerah)) {
        $daerahQuery = array_map(function($v) use ($con){
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $daerah);
        $conds[] = "c.kode_cabang IN (" . implode(",", $daerahQuery) . ")";
    }

    $whereRegionDaerah = !empty($conds)
    ? " WHERE " . implode(" AND ", $conds) . " "
    : " WHERE 1=1 ";

    $brandQuery = $brand;
    if (in_array('all', $brandQuery) || empty($brandQuery)) {
        $whereBrandB = "";
        $whereBrandC = "";
        $whereBrandD = "";
    } else {
        $brandQuery = array_map(function($v) use ($con){
            return "'" . mysqli_real_escape_string($con, $v) . "'";
        }, $brandQuery);

        $brandIn = implode(",", $brandQuery);

        $whereBrandB = " AND b.kategori IN ($brandIn) ";
        $whereBrandC = " AND c.kategori IN ($brandIn) ";
        $whereBrandD = " AND d.kategori IN ($brandIn) ";
    }
    
    if($bln == 'Januari'){
        $bulan_konversi = '1';
    }else if($bln == 'Februari'){
        $bulan_konversi = '2';
    }else if($bln == 'Maret'){
        $bulan_konversi = '3';
    }else if($bln == 'April'){
        $bulan_konversi = '4';
    }else if($bln == 'Mei'){
        $bulan_konversi = '5';
    }else if($bln == 'Juni'){
        $bulan_konversi = '6';
    }else if($bln == 'Juli'){
        $bulan_konversi = '7';
    }else if($bln == 'Agustus'){
        $bulan_konversi = '8';
    }else if($bln == 'September'){
        $bulan_konversi = '9';
    }else if($bln == 'Oktober'){
        $bulan_konversi = '10';
    }else if($bln == 'November'){
        $bulan_konversi = '11';
    }else if($bln == 'Desember'){
        $bulan_konversi = '12';
    }

    $bln_angka      = $bulan_konversi;
    
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Report Rekap Target.xls");

    if ($satuan == 'Dus') {
        $sql_satuan = "SUM(b.total) AS total_real";
        $sql_satuan2 = "SUM(b.jml_po) AS total_po";
    } else {
        $sql_satuan = "SUM(b.total_meter) AS total_real";
        $sql_satuan2 = "SUM(b.jml_po_meter) AS total_po";
    }

    ?>

    <!-- HEADER INFORMATION -->
    <table style="margin-bottom: 20px; border: none;">
        <tr>
            <td colspan="2" style="font-size: 18px; font-weight: bold; text-align: center; border: none;">
                LAPORAN REKAP TARGET REGION
            </td>
        </tr>
        <tr>
            <td style="border: none; padding: 5px;"><strong>Bulan</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $bln; ?></td>
        </tr>
        <tr>
            <td style="border: none; padding: 5px;"><strong>Tahun</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $thn; ?></td>
        </tr>
        <tr>
            <td style="border: none; padding: 5px;"><strong>Satuan</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $satuan; ?></td>
        </tr>
        <tr>
            <?php
                if (empty($region) || in_array('all', $region)) {
                    $regionText = 'All';
                } else {
                    $regionText = implode(', ', array_map('strtoupper', $region));
                }
            ?>

            <td style="border: none; padding: 5px;"><strong>Region</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $regionText; ?></td>
        </tr>
        <tr>
            <?php
                if (empty($daerah) || in_array('all', $daerah)) {
                    $daerahText = 'All';
                } else {
                    $daerahText = implode(', ', array_map('strtoupper', $daerah));
                }
            ?>

            <td style="border: none; padding: 5px;"><strong>Daerah</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $daerahText; ?></td>
        </tr>
        <tr>
            <?php
                if (empty($brand) || in_array('all', $brand)) {
                    $brandText = 'All';
                } else {
                    $brandText = implode(', ', array_map('strtoupper', $brand));
                }
            ?>

            <td style="border: none; padding: 5px;"><strong>Brand</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $brandText; ?></td>
        </tr>
        <tr>
            <?php
                if (empty($user_created) || in_array('all', $user_created)) {
                    $userText = 'All';
                } else {
                    $userText = implode(', ', array_map('strtoupper', $user_created));
                }
            ?>

            <td style="border: none; padding: 5px;"><strong>user_created</strong></td>
            <td style="border: none; padding: 5px;">: <?php echo $userText; ?></td>
        </tr>
    </table>

    <br>

    <table>
        <tr>
            <td valign="top">
                <table border="1">
                    <tr>
                        <th colspan="10" style="background-color:#d9ead3;font-size:16px;">GUDANG</th>
                    </tr>

                    <tr>
                        <th rowspan="2" style="background-color:#f3ee7c">Nama Cabang</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Target</th>
                        <th rowspan="2" style="background-color:#f3ee7c">PO</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Realisasi</th>
                        <th colspan="2" style="background-color:#f3ee7c">PO vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs PO</th>
                    </tr>

                    <tr>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                    </tr>

                    <?php
                        $sql_laporan = mysqli_query($con, "SELECT a.tujuan, c.kode_cabang, c.nama_cabang, IFNULL(a.total_real, 0) AS total_real, IFNULL(b.total_po, 0) AS total_po, IFNULL(t.total_qty_target, 0) AS total_qty_target 
                        FROM tbl_cabang c LEFT JOIN (
                            SELECT a.tujuan, a.daerah, $sql_satuan 
                            FROM tbl_po_detail a 
                            LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                            LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                            WHERE a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.tujuan = 'GUDANG'
                            $whereBrandC
                            $whereUserCreatedPO
                            GROUP BY a.daerah
                        ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                            SELECT a.daerah, $sql_satuan2  
                            FROM tbl_po_detail a 
                            LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                            LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                            WHERE a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.tujuan = 'GUDANG'
                            $whereBrandC
                            $whereUserCreatedPO
                            GROUP BY a.daerah
                        ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                            SELECT a.nm_cabang, SUM(a.qty) AS total_qty_target  
                            FROM tbl_target a
                            LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
                            LEFT JOIN tbl_cabang c ON a.nm_cabang = c.nama_cabang
                            WHERE a.bulan = '$bln_angka'  
                            AND a.tahun = '$thn'
                            AND a.tujuan = 'GUDANG'
                            $whereBrandB
                            $whereUserCreatedTarget
                            GROUP BY a.nm_cabang
                        ) AS t ON c.nama_cabang = t.nm_cabang
                        $whereRegionDaerah
                        ORDER BY c.nama_cabang ASC");

                        if(mysqli_num_rows($sql_laporan) > 0) {

                            while($list = mysqli_fetch_array($sql_laporan)) {

                                $po_vs_target_precent = ($list['total_qty_target'] != 0) ? round(($list['total_po'] / $list['total_qty_target']) * 100) : 0;
                                $realvstarget_precent = ($list['total_qty_target'] != 0) ? round(($list['total_real'] / $list['total_qty_target']) * 100) : 0;
                                $realvspo_precent = ($list['total_po'] != 0) ? round(($list['total_real'] / $list['total_po']) * 100) : 0;

                                echo "<tr>";
                                echo "<td>".strtoupper($list['nama_cabang'])."</td>";
                                echo "<td>".rupiah($list['total_qty_target'])."</td>";
                                echo "<td>".rupiah($list['total_po'])."</td>";
                                echo "<td>".rupiah($list['total_real'])."</td>";
                                echo "<td>".rupiah(round($list['total_po']-$list['total_qty_target']))."</td>";
                                echo "<td>".$po_vs_target_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_qty_target']))."</td>";
                                echo "<td>".$realvstarget_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_po']))."</td>";
                                echo "<td>".$realvspo_precent."%</td>";
                                echo "</tr>";

                            }

                        } else {

                            echo '<script>alert();window.location.href="report-rekap-target.php"</script>';                
                        }
                    ?>
                </table>

                <br> <br> <br>

                <table border="1">
                    <tr>
                        <th colspan="10" style="background-color:#d9ead3;font-size:16px;">BLK</th>
                    </tr>

                    <tr>
                        <th rowspan="2" style="background-color:#f3ee7c">Nama Cabang</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Target</th>
                        <th rowspan="2" style="background-color:#f3ee7c">PO</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Realisasi</th>
                        <th colspan="2" style="background-color:#f3ee7c">PO vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs PO</th>
                    </tr>

                    <tr>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                    </tr>

                    <?php
                        $sql_laporan_blk = mysqli_query($con, "SELECT a.tujuan, c.kode_cabang, c.nama_cabang, IFNULL(a.total_real, 0) AS total_real, IFNULL(b.total_po, 0) AS total_po, IFNULL(t.total_qty_target_blk, 0) AS total_qty_target_blk 
                        FROM tbl_cabang c LEFT JOIN (
                            SELECT a.tujuan, a.daerah, $sql_satuan
                            FROM tbl_po_detail a 
                            LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                            LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                            WHERE a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.tujuan = 'BLK'
                            $whereBrandC
                            $whereUserCreatedPO
                            GROUP BY a.daerah
                        ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                            SELECT a.daerah, $sql_satuan2
                            FROM tbl_po_detail a 
                            LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                            LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                            WHERE a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.tujuan = 'BLK'
                            $whereBrandC
                            $whereUserCreatedPO
                            GROUP BY a.daerah
                        ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                            SELECT a.tujuan, c.kode_region, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                            FROM tbl_target_blk a
                            LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                            LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                            LEFT JOIN tbl_ukuran d ON a.nama_ukuran = d.nama_ukuran
                            WHERE a.bulan = '$bln_angka'
                            AND a.tahun = '$thn'
                            AND a.tujuan = 'BLK'
                            $whereBrandD
                            $whereUserCreatedTarget
                            GROUP BY b.kode_cabang
                        ) AS t ON c.nama_cabang = t.nama_cabang
                        $whereRegionDaerah 
                        ORDER BY c.nama_cabang ASC");

                        if(mysqli_num_rows($sql_laporan_blk) > 0) {

                            while($list = mysqli_fetch_array($sql_laporan_blk)) {

                                $po_vs_target_precent = ($list['total_qty_target_blk'] != 0) ? round(($list['total_po'] / $list['total_qty_target_blk']) * 100) : 0;
                                $realvstarget_precent = ($list['total_qty_target_blk'] != 0) ? round(($list['total_real'] / $list['total_qty_target_blk']) * 100) : 0;
                                $realvspo_precent = ($list['total_po'] != 0) ? round(($list['total_real'] / $list['total_po']) * 100) : 0;

                                echo "<tr>";
                                echo "<td>".strtoupper($list['nama_cabang'])."</td>";
                                echo "<td>".rupiah($list['total_qty_target_blk'])."</td>";
                                echo "<td>".rupiah($list['total_po'])."</td>";
                                echo "<td>".rupiah($list['total_real'])."</td>";
                                echo "<td>".rupiah(round($list['total_po']-$list['total_qty_target_blk']))."</td>";
                                echo "<td>".$po_vs_target_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_qty_target_blk']))."</td>";
                                echo "<td>".$realvstarget_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_po']))."</td>";
                                echo "<td>".$realvspo_precent."%</td>";
                                echo "</tr>";

                            }

                        } else {

                            echo '<script>alert();window.location.href="report-rekap-target.php"</script>';                
                        }
                    ?>
                </table>

                <br> <br> <br>

                <table border="1">
                    <tr>
                        <th colspan="10" style="background-color:#d9ead3;font-size:16px;">ALL</th>
                    </tr>

                    <tr>
                        <th rowspan="2" style="background-color:#f3ee7c">Nama Cabang</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Target</th>
                        <th rowspan="2" style="background-color:#f3ee7c">PO</th>
                        <th rowspan="2" style="background-color:#f3ee7c">Realisasi</th>
                        <th colspan="2" style="background-color:#f3ee7c">PO vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs Target</th>
                        <th colspan="2" style="background-color:#f3ee7c">Real vs PO</th>
                    </tr>

                    <tr>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                        <th style="background-color:#f3ee7c">Qty</th>
                        <th style="background-color:#f3ee7c">Percent</th>
                    </tr>

                    <?php
                        $sql_laporan_all = mysqli_query($con, "SELECT nama_cabang, SUM(total_real) AS total_real, SUM(total_po) AS total_po, SUM(total_target) AS total_target FROM (
                            SELECT c.nama_cabang, IFNULL(a.total_real,0) AS total_real, IFNULL(b.total_po,0) AS total_po, IFNULL(t.total_qty_target,0) AS total_target  
                            FROM tbl_cabang c LEFT JOIN (
                                    SELECT a.tujuan, a.daerah, $sql_satuan
                                    FROM tbl_po_detail a 
                                    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                                    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                                    WHERE a.bln_po = '$bln' 
                                    AND a.thn_po = '$thn'
                                    AND a.tujuan = 'GUDANG'
                                    $whereBrandC
                                    $whereUserCreatedPO
                                    GROUP BY a.daerah
                            ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                                    SELECT a.daerah, $sql_satuan2
                                    FROM tbl_po_detail a 
                                    LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                                    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                                    WHERE a.bln_po = '$bln' 
                                    AND a.thn_po = '$thn'
                                    AND a.tujuan = 'GUDANG'
                                    $whereBrandC
                                    $whereUserCreatedPO
                                    GROUP BY a.daerah
                            ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                                    SELECT a.nm_cabang, SUM(a.qty) AS total_qty_target
                                    FROM tbl_target a
                                    LEFT JOIN tbl_ukuran b ON a.nama_ukuran = b.nama_ukuran
                                    LEFT JOIN tbl_cabang c ON a.nm_cabang = c.nama_cabang
                                    WHERE a.bulan = '$bln_angka'
                                    AND a.tahun = '$thn'
                                    AND a.tujuan = 'GUDANG'
                                    $whereBrandB
                                    $whereUserCreatedTarget
                                    GROUP BY a.nm_cabang
                            ) AS t ON c.nama_cabang = t.nm_cabang
                            $whereRegionDaerah

                            UNION ALL

                            SELECT c.nama_cabang, IFNULL(a.total_real,0) AS total_real, IFNULL(b.total_po,0) AS total_po, IFNULL(t.total_qty_target_blk,0) AS total_target  
                            FROM tbl_cabang c LEFT JOIN (
                                    SELECT a.tujuan, a.daerah, $sql_satuan
                                    FROM tbl_po_detail a 
                                    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                                    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                                    WHERE a.bln_po = '$bln' 
                                    AND a.thn_po = '$thn'
                                    AND a.tujuan = 'BLK'
                                    $whereBrandC
                                    $whereUserCreatedPO
                                    GROUP BY a.daerah
                            ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                                    SELECT a.daerah, $sql_satuan2
                                    FROM tbl_po_detail a 
                                    LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                                    LEFT JOIN tbl_ukuran c ON b.ukuran = c.nama_ukuran
                                    WHERE a.bln_po = '$bln' 
                                    AND a.thn_po = '$thn'
                                    AND a.tujuan = 'BLK'
                                    $whereBrandC
                                    $whereUserCreatedPO
                                    GROUP BY a.daerah
                            ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                                    SELECT a.tujuan, c.kode_region, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                                    FROM tbl_target_blk a
                                    LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                                    LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                                    LEFT JOIN tbl_ukuran d ON a.nama_ukuran = d.nama_ukuran
                                    WHERE a.bulan = '$bln_angka'
                                    AND a.tahun = '$thn'
                                    AND a.tujuan = 'BLK'
                                    $whereBrandD
                                    $whereUserCreatedTarget
                                    GROUP BY b.kode_cabang
                            ) AS t ON c.nama_cabang = t.nama_cabang
                            $whereRegionDaerah 
                        ) AS x
                        GROUP BY nama_cabang
                        ORDER BY nama_cabang");

                        if(mysqli_num_rows($sql_laporan_all) > 0) {

                            while($list = mysqli_fetch_array($sql_laporan_all)) {

                                $po_vs_target_precent = ($list['total_target'] != 0) ? round(($list['total_po'] / $list['total_target']) * 100) : 0;
                                $realvstarget_precent = ($list['total_target'] != 0) ? round(($list['total_real'] / $list['total_target']) * 100) : 0;
                                $realvspo_precent = ($list['total_po'] != 0) ? round(($list['total_real'] / $list['total_po']) * 100) : 0;

                                echo "<tr>";
                                echo "<td>".strtoupper($list['nama_cabang'])."</td>";
                                echo "<td>".rupiah($list['total_target'])."</td>";
                                echo "<td>".rupiah($list['total_po'])."</td>";
                                echo "<td>".rupiah($list['total_real'])."</td>";
                                echo "<td>".rupiah(round($list['total_po']-$list['total_target']))."</td>";
                                echo "<td>".$po_vs_target_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_target']))."</td>";
                                echo "<td>".$realvstarget_precent."%</td>";
                                echo "<td>".rupiah(round($list['total_real']-$list['total_po']))."</td>";
                                echo "<td>".$realvspo_precent."%</td>";
                                echo "</tr>";

                            }

                        } else {

                            echo '<script>alert();window.location.href="report-rekap-target.php"</script>';                
                        }
                    ?>
                </table>
            </td>
        </tr>
    </table>