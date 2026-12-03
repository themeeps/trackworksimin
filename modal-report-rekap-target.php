<?php

include "config.php";
include "fungsi.php";

if ($_POST['idx']) {
    $id = mysqli_real_escape_string($con, $_POST['idx']);
    $tujuan = mysqli_real_escape_string($con, $_POST['tujuan']);
    $kode = mysqli_real_escape_string($con, $_GET['kode']);
    $thn = mysqli_real_escape_string($con, $_GET['thn']);
    $bln = mysqli_real_escape_string($con, $_GET['bln']);
    $satuan = mysqli_real_escape_string($con, $_GET['satuan']);

    $query_cabang = mysqli_query($con, "SELECT * FROM tbl_cabang WHERE kode_cabang = '$id'");
    $data_cabang = mysqli_fetch_array($query_cabang);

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

    if($satuan == 'Dus'){
        $sql_satuan = "SUM(b.total) AS total_real";
        $sql_satuan_po = "SUM(b.jml_po) AS total_po";
    }

    if($satuan == 'Meter'){
        $sql_satuan = "SUM(b.total_meter) AS total_real";
        $sql_satuan_po = "SUM(b.jml_po_meter) AS total_po";
    }

    ?>

    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th colspan="11" style="text-align: center;background-color: #995c10;color: white;"><?php echo strtoupper($data_cabang['nama_cabang']); ?></th>
                    </tr>
                    <tr>
                        <th rowspan="2" style="background: #f3ee7c;">Ukuran</th>
                        <th rowspan="2" style="background: #f3ee7c;">Target</th>
                        <th rowspan="2" style="background: #f3ee7c;">PO (<?php echo $satuan; ?>)</th>
                        <th rowspan="2" style="background: #f3ee7c;">Realisasi (<?php echo $satuan; ?>)</th>
                        <th colspan="2" style="background: #f3ee7c;">PO vs Target</th>
                        <th colspan="2" style="background: #f3ee7c;">Real vs Target</th>
                        <th colspan="2" style="background: #f3ee7c;">Real vs PO</th>
                    </tr>
                    <tr>
                        <th style="background: #f3ee7c;">Qty</th>
                        <th style="background: #b6f37c;">Percent</th>
                        <th style="background: #f3ee7c;">Qty</th>
                        <th style="background: #b6f37c;">Percent</th>
                        <th style="background: #f3ee7c;">Qty</th>
                        <th style="background: #b6f37c;">Percent</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_data = mysqli_query($con, "WITH ukuran_reference AS (
                        SELECT nama_ukuran
                        FROM tbl_ukuran
                    )
                    SELECT 
                        IFNULL(a.total_real, 0) AS total_real,
                        IFNULL(b.total_po, 0) AS total_po,
                        IFNULL(t.total_qty_target, 0) AS total_qty_target,
                        c.nama_ukuran  
                    FROM 
                        ukuran_reference c

                    -- REALISASI
                    LEFT JOIN (
                        SELECT 
                            b.ukuran,
                            $sql_satuan  
                        FROM 
                            tbl_po_detail a 
                        LEFT JOIN 
                            tbl_po_realisasi b 
                            ON a.id_po_detail = b.id_po_detail
                        WHERE 
                            a.id_forecast = '$kode' 
                            AND a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.daerah = '$id'
                            AND ('$tujuan' = 'ALL' OR a.tujuan = '$tujuan')
                        GROUP BY 
                            b.ukuran
                    ) AS a ON c.nama_ukuran = a.ukuran 

                    -- PO
                    LEFT JOIN (
                        SELECT 
                            b.ukuran,
                            $sql_satuan_po 
                        FROM 
                            tbl_po_detail a 
                        LEFT JOIN 
                            tbl_po_transaksi_detail b 
                            ON a.id_po_detail = b.id_po_detail
                        WHERE 
                            a.id_forecast = '$kode' 
                            AND a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.daerah = '$id'
                            AND ('$tujuan' = 'ALL' OR a.tujuan = '$tujuan')
                        GROUP BY 
                            b.ukuran
                    ) AS b ON c.nama_ukuran = b.ukuran 

                    -- TARGET
                    LEFT JOIN (
                        SELECT 
                            nama_ukuran,
                            SUM(qty) AS total_qty_target  
                        FROM 
                            tbl_target
                        WHERE 
                            bulan = '$bln_angka'  
                            AND tahun = '$thn'
                            AND nm_cabang = '$data_cabang[nama_cabang]'
                            AND ('$tujuan' = 'ALL' OR tujuan = '$tujuan')
                        GROUP BY 
                            nama_ukuran
                    ) AS t ON c.nama_ukuran = t.nama_ukuran  

                    WHERE
                        (IFNULL(a.total_real, 0) > 0 
                        OR IFNULL(b.total_po, 0) > 0 
                        OR IFNULL(t.total_qty_target, 0) > 0) 
                    ORDER BY 
                        c.nama_ukuran ASC");

                    if (mysqli_num_rows($query_data) > 0) {
                        
                        $tot_target = 0;
                        $tot_po = 0;
                        $tot_real = 0;
                        $tot_povstarget = 0;
                        $tot_realvstarget = 0;
                        $tot_realvspo = 0;
                        while ($data = mysqli_fetch_array($query_data)) {

                            $potarget = $data['total_po'] - $data['total_qty_target'];
                            $realvstarget = $data['total_real'] - $data['total_qty_target'];
                            $realvspo = $data['total_real'] - $data['total_po'];

                            $po_percent = ($data['total_qty_target'] != 0) ? round(($data['total_po'] / $data['total_qty_target']) * 100) : 0;
                            $real_percent = ($data['total_qty_target'] != 0) ? round(($data['total_real'] / $data['total_qty_target']) * 100) : 0;
                            $realvspo_percent = ($data['total_po'] != 0) ? round(($data['total_real'] / $data['total_po']) * 100) : 0;

                            ?>
                            <tr>
                            <td><?php echo $data['nama_ukuran']; ?></td>
                            <td><?php echo $data['total_qty_target'] < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($data['total_qty_target']) . '</span>' : rupiah($data['total_qty_target']); ?></td>
                            <td><?php echo $data['total_po'] < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($data['total_po']) . '</span>' : rupiah($data['total_po']); ?></td>
                            <td><?php echo $data['total_real'] < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($data['total_real']) . '</span>' : rupiah($data['total_real']); ?></td>
                            <td><?php echo $potarget < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($potarget) . '</span>' : rupiah($potarget); ?></td>
                            <td><?php echo $po_percent < 0 ? '<span class="btn btn-danger btn-xs">' . $po_percent . '%' . '</span>' : $po_percent . '%'; ?></td>
                            <td><?php echo $realvstarget < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($realvstarget) . '</span>' : rupiah($realvstarget); ?></td>
                            <td><?php echo $real_percent < 0 ? '<span class="btn btn-danger btn-xs">' . $real_percent . '%' . '</span>' : $real_percent . '%'; ?></td>
                            <td><?php echo $realvspo < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($realvspo) . '</span>' : rupiah($realvspo); ?></td>
                            <td><?php echo $realvspo_percent < 0 ? '<span class="btn btn-danger btn-xs">' . $realvspo_percent . '%' . '</span>' : $realvspo_percent . '%'; ?></td>

                            </tr>
                        <?php 
                            $tot_target += $data['total_qty_target'];
                            $tot_po += $data['total_po'];
                            $tot_real += $data['total_real'];

                            $tot_povstarget += $potarget;
                            $tot_realvstarget += $realvstarget;
                            $tot_realvspo += $realvspo;

                        }
                    } else {
                        echo "<tr><td colspan='7'>No data found</td></tr>";
                    }
                    ?>
                    <tr>
                    <td style="font-weight: bold;">Total</td>
                    <td style="font-weight: bold;"><?php echo $tot_target < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_target) . '</span>' : rupiah($tot_target); ?></td>
                    <td style="font-weight: bold;"><?php echo $tot_po < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_po) . '</span>' : rupiah($tot_po); ?></td>
                    <td style="font-weight: bold;"><?php echo $tot_real < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_real) . '</span>' : rupiah($tot_real); ?></td>
                    <td style="font-weight: bold;"><?php echo $tot_povstarget < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_povstarget) . '</span>' : rupiah($tot_povstarget); ?></td>
                    <td style="font-weight: bold;"></td>
                    <td style="font-weight: bold;"><?php echo $tot_realvstarget < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_realvstarget) . '</span>' : rupiah($tot_realvstarget); ?></td>
                    <td style="font-weight: bold;"></td>
                    <td style="font-weight: bold;"><?php echo $tot_realvspo < 0 ? '<span class="btn btn-danger btn-xs">' . rupiah($tot_realvspo) . '</span>' : rupiah($tot_realvspo); ?></td>
                    <td style="font-weight: bold;"></td>

                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
<?php 
}
?>
