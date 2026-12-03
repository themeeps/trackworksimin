<?php

include "config.php";
include "fungsi.php";

if ($_POST['idx']) {
    $id = mysqli_real_escape_string($con, $_POST['idx']);
    $satuan = mysqli_real_escape_string($con, $_POST['satuan']);
    $kode = mysqli_real_escape_string($con, $_GET['kode']);
    $thn = mysqli_real_escape_string($con, $_GET['thn']);
    $bln = mysqli_real_escape_string($con, $_GET['bln']);

    $query_cabang = mysqli_query($con, "SELECT * FROM tbl_cabang WHERE kode_cabang = '$id'");
    $data_cabang = mysqli_fetch_array($query_cabang);

?>

    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th colspan="5" style="text-align: center;background-color: #995c10;color: white;"><?php echo strtoupper($data_cabang['nama_cabang']); ?></th>
                    </tr>
                    <tr>
                        <th rowspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">Plant</th>
                        <th colspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">Gudang</th>
                        <th colspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">BLK</th>
                    </tr>
                    <tr>
                        <th style="background: #f3ee7c;">PO (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">Realisasi (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">PO (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">Realisasi (<?php echo $satuan; ?>)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if($satuan == 'Dus') {
                        $sql_satuan = "CASE WHEN a.tujuan = 'GUDANG' THEN b.`total` ELSE 0 END";
                        $sql_satuan2 = "CASE WHEN a.tujuan = 'BLK' THEN b.`total` ELSE 0 END";
                        $sql_satuan3 = "CASE WHEN a.tujuan = 'GUDANG' THEN c.jml_po ELSE 0 END";
                        $sql_satuan4 = "CASE WHEN a.tujuan = 'BLK' THEN c.`jml_po` ELSE 0 END";
                    } else {
                        $sql_satuan = "CASE WHEN a.tujuan = 'GUDANG' THEN b.`total_meter` ELSE 0 END";
                        $sql_satuan2 = "CASE WHEN a.tujuan = 'BLK' THEN b.`total_meter` ELSE 0 END";
                        $sql_satuan3 = "CASE WHEN a.tujuan = 'GUDANG' THEN c.jml_po_meter ELSE 0 END";
                        $sql_satuan4 = "CASE WHEN a.tujuan = 'BLK' THEN c.`jml_po_meter` ELSE 0 END";
                    }

                    $query_data = mysqli_query($con, "WITH plant_reference AS (
    SELECT 'Plant 1' AS plant
    UNION ALL SELECT 'Plant 2'
    UNION ALL SELECT 'Plant 3'
    UNION ALL SELECT 'Plant 4'
    UNION ALL SELECT 'Plant 4D'
    UNION ALL SELECT 'Plant 5'
)
SELECT 
    pr.plant,
    IFNULL(a.total_gudang_real, 0) AS total_gudang_real,
    IFNULL(a.total_blk_real, 0) AS total_blk_real,
    IFNULL(b.total_gudang_po, 0) AS total_gudang_po,
    IFNULL(b.total_blk_po, 0) AS total_blk_po
FROM 
    plant_reference pr
LEFT JOIN (
    SELECT 
        CASE 
            WHEN b.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
            ELSE b.plant 
        END AS plant,
        SUM(".$sql_satuan.") AS total_gudang_real,
        SUM(".$sql_satuan2.") AS total_blk_real 
    FROM 
        tbl_po_detail a 
    LEFT JOIN 
        tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
    WHERE 
        a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.daerah = '$id' 
    GROUP BY 
        CASE 
            WHEN b.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
            ELSE b.plant 
        END
) AS a ON pr.plant = a.plant
LEFT JOIN (
    SELECT 
        CASE 
            WHEN c.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
            ELSE c.plant 
        END AS plant,
        SUM(".$sql_satuan3.") AS total_gudang_po,
        SUM(".$sql_satuan4.") AS total_blk_po 
    FROM 
        tbl_po_detail a 
    LEFT JOIN 
        tbl_po_transaksi b ON a.id_po_detail = b.id_po_detail
    LEFT JOIN
        tbl_po_transaksi_detail c ON b.id_po_transaksi = c.id_po_transaksi
    WHERE 
        a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.daerah = '$id' 
    GROUP BY 
        CASE 
            WHEN c.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
            ELSE c.plant 
        END
) AS b ON pr.plant = b.plant
WHERE 
    IFNULL(a.total_gudang_real, 0) > 0 OR
    IFNULL(a.total_blk_real, 0) > 0 OR
    IFNULL(b.total_gudang_po, 0) > 0 OR
    IFNULL(b.total_blk_po, 0) > 0
ORDER BY 
    pr.plant ASC");

                    if (mysqli_num_rows($query_data) > 0) {
                        while ($data = mysqli_fetch_array($query_data)) {
                            ?>
                            <tr>
                                <td><?php echo $data['plant']; ?></td>
                                <td><?php echo rupiah($data['total_gudang_po']); ?></td>
                                <td><?php echo rupiah($data['total_gudang_real']); ?></td>
                                <td><?php echo rupiah($data['total_blk_po']); ?></td>
                                <td><?php echo rupiah($data['total_blk_real']); ?></td>
                            </tr>
                        <?php 
                        }
                    } else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <br>
            <table class="table table-condensed table-striped table-responsive table-bordered wrap">
                    <tr>
                        <th rowspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">Plant 5</th>
                        <th colspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">Gudang</th>
                        <th colspan="2" style="vertical-align: middle;text-align: center;background-color: #f3ee7c">BLK</th>
                    </tr>
                    <tr>
                        <th style="background: #f3ee7c;">PO (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">Realisasi (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">PO (<?php echo $satuan; ?>)</th>
                        <th style="background: #f3ee7c;">Realisasi (<?php echo $satuan; ?>)</th>
                    </tr>
                <?php
                    $query_p5 = mysqli_query($con, "SELECT 
                        b.plant,
                        IFNULL(a.total_gudang_real, 0) AS total_gudang_real,
                        IFNULL(a.total_blk_real, 0) AS total_blk_real,
                        IFNULL(b.total_gudang_po, 0) AS total_gudang_po,
                        IFNULL(b.total_blk_po, 0) AS total_blk_po
                    FROM (
                        SELECT 
                            b.plant,
                            SUM($sql_satuan) AS total_gudang_real,
                            SUM($sql_satuan2) AS total_blk_real 
                        FROM 
                            tbl_po_detail a 
                        LEFT JOIN 
                            tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                        WHERE 
                            a.id_forecast = '$kode' 
                            AND a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.daerah = '$id' 
                        GROUP BY 
                            b.plant
                    ) AS a
                    RIGHT JOIN (
                        SELECT 
                            c.plant,
                            SUM($sql_satuan3) AS total_gudang_po,
                            SUM($sql_satuan4) AS total_blk_po 
                        FROM 
                            tbl_po_detail a 
                            LEFT JOIN 
                            tbl_po_transaksi b ON a.id_po_detail = b.id_po_detail
                            LEFT JOIN
                            tbl_po_transaksi_detail c ON b.id_po_transaksi = c.id_po_transaksi
                            WHERE 
                            a.id_forecast = '$kode' 
                            AND a.bln_po = '$bln' 
                            AND a.thn_po = '$thn'
                            AND a.daerah = '$id' 
                            AND c.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C')  -- Filter for specific plants
                        GROUP BY 
                            b.plant
                    ) AS b ON a.plant = b.plant
                    WHERE 
                        b.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C')  -- Ensure only specified plants are included
                    ORDER BY 
                        b.plant ASC");

                    if (mysqli_num_rows($query_p5) > 0) {
                        while ($data = mysqli_fetch_array($query_p5)) {
                            ?>
                            <tr>
                                <td><?php echo $data['plant']; ?></td>
                                <td><?php echo number_format($data['total_gudang_po']); ?></td>
                                <td><?php echo number_format($data['total_gudang_real']); ?></td>
                                <td><?php echo number_format($data['total_blk_po']); ?></td>
                                <td><?php echo number_format($data['total_blk_real']); ?></td>
                            </tr>
                        <?php 
                        }
                    }
                ?>
            </table>
        </div>
    </div> 
<?php 
}
?>
