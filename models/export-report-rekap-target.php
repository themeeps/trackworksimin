<?php

	include "../config.php";
    include "../fungsi.php";

    $kode   = $_GET["kode"];
    $bln    = $_GET["bln"];
    $thn    = $_GET["thn"];

    $query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
    $data_forecast  = mysqli_fetch_array($query_forecast);

    $user = $data_forecast['user_created'];

    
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


    ?>

    <table border="1">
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
            $sql_laporan = mysqli_query($con, "SELECT a.tujuan,
        c.kode_cabang,
        c.nama_cabang,  -- Assuming you have a `nama_cabang` in the cabang table
        IFNULL(a.total_real, 0) AS total_real,
        IFNULL(b.total_po, 0) AS total_po,
        IFNULL(t.total_qty_target, 0) AS total_qty_target  -- Total from tbl_target
    FROM 
        tbl_cabang c
    LEFT JOIN (
        SELECT 
            a.tujuan,
            a.daerah,
            SUM(b.total) AS total_real  -- Combined total for both GUDANG and BLK
        FROM 
            tbl_po_detail a 
        LEFT JOIN 
            tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN
            tbl_ukuran c ON b.ukuran = c.nama_ukuran
        WHERE 
            a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
            AND a.tujuan = 'GUDANG'
        GROUP BY 
            a.daerah
    ) AS a ON c.kode_cabang = a.daerah
    LEFT JOIN (
        SELECT 
            a.daerah,
            SUM(b.jml_po) AS total_po  -- Combined total for both GUDANG and BLK
        FROM 
            tbl_po_detail a 
        LEFT JOIN 
            tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN
            tbl_ukuran c ON b.ukuran = c.nama_ukuran
        WHERE 
            a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
            AND a.tujuan = 'GUDANG'
        GROUP BY 
            a.daerah
    ) AS b ON c.kode_cabang = b.daerah
    LEFT JOIN (
        SELECT 
            nm_cabang,
            SUM(qty) AS total_qty_target  -- Total quantity from tbl_target
        FROM 
            tbl_target
        WHERE 
            bulan = '$bln_angka'  -- Assuming October corresponds to the number 10
            AND tahun = '$thn'
            AND tujuan = 'GUDANG'
        GROUP BY 
            nm_cabang
    ) AS t ON c.nama_cabang = t.nm_cabang WHERE a.tujuan = 'GUDANG'
    ORDER BY 
        c.nama_cabang ASC");

            if(mysqli_num_rows($sql_laporan) > 0) {

                while($list = mysqli_fetch_array($sql_laporan)) {

                    $po_vs_target_precent = ($list['total_qty_target'] != 0) ? round(($list['total_po'] / $list['total_qty_target']) * 100) : 0;
                    $realvstarget_precent = ($list['total_qty_target'] != 0) ? round(($list['total_real'] / $list['total_qty_target']) * 100) : 0;
                    $realvspo_precent = ($list['total_po'] != 0) ? round(($list['total_real'] / $list['total_po']) * 100) : 0;

                    echo "<tr>";
                    echo "<td>".$list['nama_cabang']."</td>";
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