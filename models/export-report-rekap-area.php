<?php

	include "../config.php";
    include "../fungsi.php";

    $kode   = $_GET["kode"];
    $bln    = $_GET["bln"];
    $thn    = $_GET["thn"];
    
    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Report Rekap Area.xls");

    ?>

    <table border="1">
        <tr>
            <th rowspan="2" style="background-color:#f3ee7c">Nama Cabang</th>
            <th colspan="3" style="background-color:#f3ee7c">Realisasi</th>
        </tr>

        <tr>
            <th style="background-color:#f3ee7c">GUDANG</th>
            <th style="background-color:#f3ee7c">BLK</th>
            <th style="background-color:#f3ee7c">TOTAL</th>
        </tr>

        <?php
            $sql_laporan = mysqli_query($con, "SELECT d.`nama_region`, d.`kode_region`,
                IFNULL(SUM(CASE WHEN a.tujuan = 'GUDANG' THEN b.`total` ELSE 0 END),0) AS total_gudang,
                IFNULL(SUM(CASE WHEN a.tujuan = 'BLK' THEN b.`total` ELSE 0 END),0) AS total_blk, a.id_po, a.id_po_detail FROM tbl_po_detail a 
                LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
                LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' GROUP BY d.`nama_region` ASC");

            if(mysqli_num_rows($sql_laporan) > 0) {

                while($list = mysqli_fetch_array($sql_laporan)) {

                    $empQuery2 = mysqli_query($con,"SELECT c.`nama_cabang`, 
                    IFNULL(SUM(CASE WHEN a.tujuan = 'GUDANG' THEN b.`total` ELSE 0 END),0) AS total_gudang,
                    IFNULL(SUM(CASE WHEN a.tujuan = 'BLK' THEN b.`total` ELSE 0 END),0) AS total_blk FROM tbl_po_detail a 
                    LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                    LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' AND c.`kode_region` = '".$list['kode_region']."' GROUP BY c.`nama_cabang` ASC");
                
                    if(mysqli_num_rows($empQuery2) > 0){
                        while($row2 = mysqli_fetch_array($empQuery2)){

                            echo '
                                <tr>
                                    <td style="text-align:left;width:200px">'.ucwords($row2['nama_cabang']).'</td>
                                    <td style="text-align:left;width:200px">'.rupiah($row2['total_gudang']).'</td>
                                    <td style="text-align:left;width:200px">'.rupiah($row2['total_blk']).'</td>
                                    <td style="text-align:left;width:200px">'.rupiah($row2['total_gudang']+$row2['total_blk']).'</td>
                                </tr>';
                        }
                    }

                    echo '
                    <tr>  
                        <td style="background-color:#f3ee7c"><b>'.ucwords($list['nama_region']).'</b></td>
                        <td style="background-color:#f3ee7c"><b>'.rupiah($list['total_gudang']).'</b></td>
                        <td style="background-color:#f3ee7c"><b>'.rupiah($list['total_blk']).'</b></td>
                        <td style="background-color:#f3ee7c"><b>'.rupiah($list['total_gudang']+$list['total_blk']).'</b></td>
                    </tr>';

                }

            } else {

                echo '<script>alert();window.location.href="report-rekap-area.php"</script>';                
            }
        ?>
    </table>