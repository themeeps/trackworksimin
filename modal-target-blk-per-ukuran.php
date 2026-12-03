<?php

include "config.php";
include "fungsi.php";

if ($_POST['idx']) {
    $id = mysqli_real_escape_string($con, $_POST['idx']);
    $kode = mysqli_real_escape_string($con, $_GET['kode']);
    $thn = mysqli_real_escape_string($con, $_GET['thn']);
    $bln = mysqli_real_escape_string($con, $_GET['bln']);

    $nameCus = mysqli_query($con, "SELECT * FROM tbl_customer WHERE id_customer = '$id'");
    $dataCus = mysqli_fetch_array($nameCus);
    
    $brand = array('ARWANA_UNO' => 0, 'ARNA' => 0, 'GLORIA' => 0);
    
    $query_brand = mysqli_query($con, "SELECT
        SUM(CASE WHEN d.kategori IN ('Arwana','UNO') THEN a.qty ELSE 0 END) AS arwana_uno,
        SUM(CASE WHEN d.kategori = 'ARNA'   THEN a.qty ELSE 0 END) AS arna,
        SUM(CASE WHEN d.kategori = 'Gloria' THEN a.qty ELSE 0 END) AS gloria
        FROM tbl_target_blk a
        JOIN tbl_ukuran d ON a.nama_ukuran = d.nama_ukuran
        WHERE a.id_customer = '$id'
        AND a.bulan = '$bln'
        AND a.tahun = '$thn'
    ");

    if ($row_brand = mysqli_fetch_assoc($query_brand)) {
        $brand['ARWANA_UNO'] = (int) $row_brand['arwana_uno'];
        $brand['ARNA'] = (int) $row_brand['arna'];
        $brand['GLORIA'] = (int) $row_brand['gloria'];
    }

    ?>

    <div class="row">
        <div class="col-md-12">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th colspan="4" style="text-align: center;background-color: #995c10;color: white;"><?php echo strtoupper($dataCus['nama_customer'] . " - " . $dataCus['kode_cabang']); ?></th>
                    </tr>
                    <tr>
                        <th style="background:#fdf9d8;width:180px;">Total Arwana &amp; UNO</th>
                        <th colspan="3" style="background:#fdf9d8;">: <?php echo rupiah($brand['ARWANA_UNO']); ?></th>
                    </tr>
                    <tr>
                        <th style="background:#fdf9d8;">Total ARNA</th>
                        <th colspan="3" style="background:#fdf9d8;">: <?php echo rupiah($brand['ARNA']); ?></th>
                    </tr>
                    <tr>
                        <th style="background:#fdf9d8;">Total Gloria</th>
                        <th colspan="3" style="background:#fdf9d8;">: <?php echo rupiah($brand['GLORIA']); ?></th>
                    </tr>
                    <tr>
                        <th style="background: #f3ee7c;">Bulan</th>
                        <th style="background: #f3ee7c;">Tahun</th>
                        <th style="background: #f3ee7c;">Ukuran</th>
                        <th style="background: #f3ee7c;">Target</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query_data = mysqli_query($con, "SELECT a.`nama_ukuran`, a.`bulan`, a.`tahun`, a.qty FROM tbl_target_blk a, tbl_customer b WHERE a.`id_customer` = b.`id_customer` AND a.`id_customer` = '$id' AND a.`bulan` = '$bln' AND a.`tahun` = '$thn' ORDER BY a.`nama_ukuran` ASC");

                    if (mysqli_num_rows($query_data) > 0) {
                        $total = 0;
                        while ($data = mysqli_fetch_array($query_data)) {
                            ?>
                            <tr>
                                <td><?php echo namaBulan($data['bulan']); ?></td>
                                <td><?php echo $data['tahun']; ?></td>
                                <td><?php echo $data['nama_ukuran']; ?></td>
                                <td><?php echo rupiah($data['qty']); ?></td>
                            </tr>
                        <?php 
                            $total += $data['qty'];
                        }
                    } else {
                        echo "<tr><td colspan='5'>No data found</td></tr>";
                    }
                    ?>
                    <tr>
                        <td colspan="3" style="font-weight: bold;">Total</td>
                        <td><?php echo rupiah($total); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div> 
<?php 
}
?>
