<?php
include "config.php";
include "fungsi.php";

$id_realisasi = isset($_POST['id_realisasi']) ? intval($_POST['id_realisasi']) : 0;

if ($id_realisasi > 0) {
    // Ambil data realisasi dengan JOIN ke tabel customer
    $query_realisasi = mysqli_query($con, "SELECT a.*, b.nama_customer 
                                          FROM tb_realisasi a 
                                          LEFT JOIN tbl_customer b ON a.kd_customer = b.id_customer 
                                          WHERE a.id_realisasi = '$id_realisasi'");
    $realisasi = mysqli_fetch_array($query_realisasi);
    
    if ($realisasi) {
        // Tentukan customer name
        // Jika kd_customer = 0 atau nmr_customer = '999999' maka dianggap GUDANG
        if ($realisasi['kd_customer'] == 0 || $realisasi['kd_customer'] == '0' || $realisasi['nmr_customer'] == '999999') {
            $customer_name = 'GUDANG';
        } else {
            $customer_name = !empty($realisasi['nama_customer']) ? htmlspecialchars($realisasi['nama_customer']) : '-';
        }
        
        ?>
        <div class="row">
            <div class="col-md-12">
                <table class="table table-striped table-bordered">
                    <thead>
                        <tr>
                            <th colspan="7" style="text-align: center;background-color: #995c10;color: white;font-size: 16px;">
                                <i class="fa fa-truck"></i> <?php echo strtoupper($realisasi['nmr_sj']); ?>
                            </th>
                        </tr>
                        <tr>
                            <th style="background: #f3ee7c;width:12%;">Tanggal SJ</th>
                            <th style="background: #f3ee7c;width:12%;">Tanggal Real</th>
                            <th style="background: #f3ee7c;width:17%;">Daerah</th>
                            <th style="background: #f3ee7c;width:17%;">Customer</th>
                            <th style="background: #f3ee7c;width:10%;">Ekspedisi</th>
                            <th style="background: #f3ee7c;width:10%;">Plant</th>
                            <th style="background: #f3ee7c;width:10%;">Tipe</th>
                            <th style="background: #f3ee7c;width:14%;">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($realisasi['tanggal'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($realisasi['tanggal_real'])); ?></td>
                            <td><?php echo htmlspecialchars($realisasi['tujuan']); ?></td>
                            <td><strong><?php echo $customer_name; ?></strong></td>
                            <td><?php echo htmlspecialchars($realisasi['ekspedisi']); ?></td>
                            <td style="text-align:center;"><?php echo $realisasi['plant']; ?></td>
                            <td style="text-align:center;">
                                <?php 
                                if ($realisasi['tipe_kendaraan'] == 'Loco') {
                                    echo '<span class="label label-primary">Loco</span>';
                                } else {
                                    echo '<span class="label label-warning">Franco</span>';
                                }
                                ?>
                            </td>
                            <td><?php echo htmlspecialchars($realisasi['username']); ?></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Tabel Sub Realisasi -->
                <table class="table table-striped table-bordered" style="margin-top:20px;">
                    <thead>
                        <tr>
                            <th colspan="15" style="text-align: center;background-color: #3c8dbc;color: white;">
                                <i class="fa fa-list-alt"></i> DETAIL BARANG
                            </th>
                        </tr>
                        <tr>
                            <th style="background: #f3ee7c;text-align:center;width:5%;">No</th>
                            <th style="background: #f3ee7c;text-align:center;width:10%;">Nmr Seri</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Warna</th>
                            <th style="background: #f3ee7c;text-align:center;width:5%;">UP</th>
                            <th style="background: #f3ee7c;text-align:center;width:5%;">EXP</th>
                            <th style="background: #f3ee7c;text-align:center;width:5%;">ECO</th>
                            <th style="background: #f3ee7c;text-align:center;width:7%;">Jumlah</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">No DO</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">No PO</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">No Cont</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Shading</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Ket 1</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Ket 2</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Sub Plant</th>
                            <th style="background: #f3ee7c;text-align:center;width:8%;">Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_sub = mysqli_query($con, "SELECT * FROM tb_subrealisasi WHERE id_realisasi = '$id_realisasi' ORDER BY id_subrealisasi ASC");
                        
                        if (mysqli_num_rows($query_sub) > 0) {
                            $no = 1;
                            while ($sub = mysqli_fetch_array($query_sub)) {
                                ?>
                                <tr>
                                    <td style="text-align:center;"><?php echo $no++; ?></td>
                                    <td><?php echo htmlspecialchars($sub['nmr_seri']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['warna']); ?></td>
                                    <td style="text-align:center;"><?php echo htmlspecialchars($sub['up']); ?></td>
                                    <td style="text-align:right;"><?php echo number_format($sub['exp'], 2); ?></td>
                                    <td style="text-align:right;"><?php echo number_format($sub['eco'], 2); ?></td>
                                    <td style="text-align:right;"><?php echo number_format($sub['jumlah'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($sub['no_do']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['no_po']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['no_cont']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['shading']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['ket_1']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['ket_2']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['subplant']); ?></td>
                                    <td><?php echo htmlspecialchars($sub['kondisi']); ?></td>
                                </tr>
                                <?php
                            }
                        } else {
                            echo "<tr><td colspan='13' style='text-align:center;'>Tidak ada sub realisasi</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
                
                <!-- Total Baris -->
                <table class="table table-striped table-bordered" style="margin-top:10px;">
                    <thead>
                        <tr>
                            <th colspan="4" style="text-align: center;background-color: #28a745;color: white;"></th>
                            <th style="text-align: center;background-color: #28a745;color: white;">
                                <i class="fa fa-calculator"></i> EXP
                            </th>
                            <th style="text-align: center;background-color: #28a745;color: white;">
                                <i class="fa fa-calculator"></i> ECO
                            </th>
                            <th style="text-align: center;background-color: #28a745;color: white;">
                                <i class="fa fa-calculator"></i> TOTAL
                            </th>
                            <th colspan="6" style="text-align: center;background-color: #28a745;color: white;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_total = mysqli_query($con, "SELECT 
                            SUM(exp) as total_exp, 
                            SUM(eco) as total_eco, 
                            SUM(jumlah) as total_jumlah 
                            FROM tb_subrealisasi 
                            WHERE id_realisasi = '$id_realisasi'");
                        $total = mysqli_fetch_array($query_total);
                        ?>
                        <tr>
                            <td colspan="4"></td>
                            <td style="text-align:right;font-weight:bold;color:#28a745;"><?php echo number_format($total['total_exp'], 2); ?></td>
                            <td style="text-align:right;font-weight:bold;color:#28a745;"><?php echo number_format($total['total_eco'], 2); ?></td>
                            <td style="text-align:right;font-weight:bold;color:#28a745;"><?php echo number_format($total['total_jumlah'], 2); ?></td>
                            <td colspan="6"></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <style>
            .label-primary {
                background: #007bff;
                padding: 3px 10px;
                border-radius: 4px;
                color: white;
                font-size: 11px;
                font-weight: normal;
                display: inline-block;
            }
            .label-warning {
                background: #ffc107;
                padding: 3px 10px;
                border-radius: 4px;
                color: #856404;
                font-size: 11px;
                font-weight: normal;
                display: inline-block;
            }
            .table-bordered > thead > tr > th,
            .table-bordered > tbody > tr > td {
                border: 1px solid #ddd;
            }
            .table-striped > tbody > tr:nth-child(odd) {
                background-color: #f9f9f9;
            }
            .table > tbody > tr > td {
                vertical-align: middle;
            }
        </style>
        <?php
    } else {
        echo '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> Data realisasi tidak ditemukan</div>';
    }
} else {
    echo '<div class="alert alert-danger"><i class="fa fa-exclamation-triangle"></i> ID tidak valid</div>';
}
?>