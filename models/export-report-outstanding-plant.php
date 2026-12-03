<?php

	include "../config.php";
    include "../fungsi.php";

    $kode   = $_GET["kode"];
    $usr    = $_GET["usr"];
    $filter = $_GET["filter"];

    // No filter selected (show all data)
    $fltr ="";
    if ($filter == "all") {
        $fltr .= "";
    }

    // Filter less than 0
    if ($filter === "less0") {
        $fltr .= "< 0";
    }

    // Filter more than 0
    if ($filter === "more0") {
        $fltr .= "> 0";
    }

    // Filter less than or equal to 100
    if ($filter === "less100") {
        $fltr .= "<= 100";
    }
    
    if ($filter === "more40") {
        $fltr .= ">= 40";
    }
    
    // Filter more than 100
    if ($filter === "more95") {
        $fltr .= "> 95";
    }

    // Filter more than 100
    if ($filter === "more100") {
        $fltr .= "> 100";
    }

    // Filter equal to 0
    if ($filter === "equal0") {
        $fltr .= "= 0";
    }

    header("Content-type: application/vnd-ms-excel");
    header("Content-Disposition: attachment; filename=Report Outstanding Plant.xls");
    
        $cabang = mysqli_query($con, "SELECT a.nama_customer, b.nama_cabang FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_po_detail = '".$kode."'");
        $data_cabang = mysqli_fetch_array($cabang);

        $sql_laporan = mysqli_query($con, "WITH plant_reference AS (
                SELECT 'Plant 1' AS plant
                UNION ALL SELECT 'Plant 2'
                UNION ALL SELECT 'Plant 3'
                UNION ALL SELECT 'Plant 4'
                UNION ALL SELECT 'Plant 5'
            )
            SELECT 
                pr.plant AS plant_reference,
                COALESCE(CASE 
                    WHEN tp.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5'
                    ELSE tp.plant 
                END, pr.plant) AS plant,
                COUNT(tp.id_po_transaksi_detail) AS total_transaksi -- atau kolom lain yang diinginkan
            FROM 
                plant_reference pr
            LEFT JOIN 
                tbl_po_transaksi_detail tp
            ON 
                pr.plant = CASE 
                    WHEN tp.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5'
                    ELSE tp.plant 
                END
            AND 
                tp.id_po_detail = '".$kode."'
            AND 
                tp.user_created = '".$usr."'
            GROUP BY 
                pr.plant
            ORDER BY 
                pr.plant ASC");

        if(mysqli_num_rows($sql_laporan) > 0) {

            while($list = mysqli_fetch_array($sql_laporan)) {

                echo '
                <table>
                    <tr>
                        <td colspan="8" align="left">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="8" style="width:150px;font-weight:bold;text-align:center">OUTSTANDING '.$data_cabang['nama_customer'].' - '.strtoupper($data_cabang["nama_cabang"]).'</td>
                    </tr>
                    <tr>
                        <td colspan="8" align="left">&nbsp;</td>
                    </tr>
                    <tr>
                        <td colspan="8" align="left"><b>'.strtoupper($list["plant"]).'</b></td>
                    </tr>
                </table>';

        ?>

                <table border="1">
                    <tr>
                        <th style="background-color:#f3ee7c">UKURAN</th>
                        <th style="background-color:#f3ee7c">TYPE</th>
                        <th style="background-color:#f3ee7c">WARNA</th>
                        <th style="background-color:#f3ee7c">KUALITAS</th>
                        <th style="background-color:#f3ee7c">ALOKASI</th>
                        <th style="background-color:#f3ee7c">REALISASI</th> 
                        <th style="background-color:#f3ee7c">OUTSTANDING</th>
                        <th style="background-color:#f3ee7c">NO PO</th>
                    </tr>
                    <?php

                    // $empQuery2 = mysqli_query($con,"SELECT 
                    //     plant, 
                    //     ukuran, 
                    //     motif, 
                    //     warna, 
                    //     kwalitas,
                    //     IFNULL(GROUP_CONCAT(no_po SEPARATOR ' | '),'-') AS no_po_list, -- Menggabungkan semua nilai no_po
                    //     SUM(jml_po) AS jml_po, 
                    //     total, 
                    //     SUM(jml_po)-total AS outstanding
                    // FROM (
                    //     SELECT  
                    //         a.plant_group AS plant, 
                    //         a.ukuran, 
                    //         a.motif, 
                    //         a.warna, 
                    //         a.kwalitas,
                    //         a.no_po,
                    //         IFNULL(a.jml_po, 0) AS jml_po, 
                    //         IFNULL(SUM(b.total), 0) AS total
                    //     FROM (
                    //         SELECT 
                    //             CASE 
                    //                 WHEN a.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                    //                 ELSE a.plant 
                    //             END AS plant_group, 
                    //             a.plant, 
                    //             a.id_barang, 
                    //             b.id_po_transaksi_detail,
                    //             a.ukuran, 
                    //             a.motif, 
                    //             a.warna, 
                    //             a.kwalitas,
                    //             b.jml_po, 
                    //             b.jml_po_meter, 
                    //             b.no_po  
                    //         FROM tbl_po_transaksi a 
                    //         LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
                    //         WHERE a.id_po_detail = '$kode' 
                    //             AND a.user_created = '$usr'
                    //     ) AS a 
                    //     LEFT JOIN (
                    //         SELECT 
                    //             CASE 
                    //                 WHEN plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                    //                 ELSE plant 
                    //             END AS plant_group, 
                    //             plant, 
                    //             id_barang, 
                    //             ukuran, 
                    //             motif,
                    //             CASE
                    //                 WHEN exp != 0 THEN 'Exp'
                    //                 ELSE 'Eco'
                    //             END AS kwalitas,
                    //             warna, 
                    //             total, 
                    //             total_meter 
                    //         FROM tbl_po_realisasi 
                    //         WHERE id_po_detail = '$kode' 
                    //             AND user_created = '$usr'
                    //     ) AS b 
                    //     ON a.id_barang = b.id_barang AND a.kwalitas = b.kwalitas AND a.plant_group = b.plant_group 
                    //     WHERE a.plant_group = '$list[plant]'
                    //     GROUP BY a.plant_group, a.ukuran, a.motif, a.warna, a.kwalitas
                    // ) AS v 
                    // GROUP BY plant, ukuran, motif, warna, kwalitas
                    // HAVING SUM(jml_po) - total > 0");
                    
                    $empQuery2 = mysqli_query($con,"SELECT 
                        plant, 
                        ukuran, 
                        motif, 
                        warna, 
                        kwalitas,
                        no_po_list, -- Menggabungkan semua nilai no_po
                        jml_po, total, jml_po-total AS outstanding
                    FROM (
                        SELECT  
                            a.plant_group AS plant, 
                            a.ukuran, 
                            a.motif, 
                            a.warna, 
                            a.kwalitas,
                            a.no_po_list,
                            IFNULL(a.jml_po, 0) AS jml_po, IFNULL(b.total, 0) AS total
                        FROM (
                            SELECT 
                                CASE 
                                    WHEN a.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                                    ELSE a.plant 
                                END AS plant_group, 
                                a.plant, 
                                a.id_barang, 
                                b.id_po_transaksi_detail,
                                a.ukuran, 
                                a.motif, 
                                a.warna, 
                                a.kwalitas,
                                SUM(b.jml_po) AS jml_po, 
                                SUM(b.jml_po_meter) AS jml_po_meter, 
                                IFNULL(GROUP_CONCAT(b.no_po SEPARATOR ' | '),'-') AS no_po_list   
                            FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
                            WHERE a.id_po_detail = '$kode' 
                            AND a.user_created = '$usr'
                            GROUP BY a.plant, a.motif, a.warna, a.kwalitas
                        ) AS a 
                        LEFT JOIN (
                            SELECT 
                                CASE 
                                    WHEN plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                                    ELSE plant 
                                END AS plant_group, 
                                plant, 
                                id_barang, 
                                ukuran, 
                                motif, 
                                CASE
                                    WHEN exp != 0 THEN 'Exp'
                                    ELSE 'Eco'
                                END AS kwalitas,
                    
                                warna, 
                                SUM(total) AS total, 
                                SUM(total_meter) AS total_meter 
                            FROM tbl_po_realisasi 
                            WHERE id_po_detail = '$kode' 
                            AND user_created = '$usr'
                            GROUP BY plant, motif, kwalitas, warna
                        ) AS b 
                        ON a.id_barang = b.id_barang AND a.kwalitas = b.kwalitas AND a.plant_group = b.plant_group WHERE a.plant_group = '$list[plant]'
                        GROUP BY a.plant_group, a.ukuran, a.motif, a.warna, a.kwalitas
                    ) AS v 
                    GROUP BY plant, ukuran, motif, warna, kwalitas
                    HAVING SUM(jml_po) - total $fltr");
                
                    if(mysqli_num_rows($empQuery2) > 0){
                        $total_outstanding = 0;
                        while($row2 = mysqli_fetch_array($empQuery2)){

                            echo '
                                <tr>
                                    <td style="text-align:center;width:200px">'.$row2['ukuran'].'</td>
                                    <td style="text-align:center;width:200px">'.$row2['motif'].'</td>
                                    <td style="text-align:center;width:200px">'.$row2['warna'].'</td>
                                    <td style="text-align:center;width:200px">'.$row2['kwalitas'].'</td>
                                    <td style="text-align:center;width:200px">'.rupiah($row2['jml_po']).'</td>
                                    <td style="text-align:center;width:200px">'.rupiah($row2['total']).'</td>
                                    <td style="text-align:center;width:200px">'.rupiah($row2['outstanding']).'</td>
                                    <td style="text-align:center;width:200px">'.$row2['no_po_list'].'</td>
                                </tr>';

                            $total_outstanding += $row2['outstanding'];
                        }

                        echo '
                            <tr>
                                <td colspan="6" style="text-align:center"><b>Total</b></td>
                                <td><b>'.rupiah($total_outstanding).'</b></td>
                                <td></td>
                            </tr>';
                    }
            }

        } else {

            echo '<script>alert();window.location.href="report-rekap-area.php"</script>';                
        }
        ?>
    </table>