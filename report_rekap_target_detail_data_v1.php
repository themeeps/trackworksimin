<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "config.php";
require_once "fungsi.php";

$kode = $_GET["edit"];
$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
$data_forecast  = mysqli_fetch_array($query_forecast);
$user           = $_GET['userapp'];
$satuan         = $_GET['satuan'];
$bln            = $data_forecast['bln_forecast'];
$thn            = $data_forecast['thn_forecast'];
$brand = isset($_GET['brand']) ? $_GET['brand'] : [];

if (in_array('all', $brand) || empty($brand)) {
    $whereBrand = "";
} else {
    $brand = array_map(function($v) use ($con){
        return "'" . mysqli_real_escape_string($con, $v) . "'";
    }, $brand);

    $whereBrand = " AND u.kategori IN (" . implode(",", $brand) . ") ";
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

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length']; // Rows display per page
$columnIndex        = $_POST['order'][0]['column']; // Column index
$columnName         = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder    = $_POST['order'][0]['dir']; // asc or desc
$searchValue        = $_POST['search']['value']; // Search value

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " and a.nama_customer like '%".$searchValue."%' or 
        a.user_created like '%".$searchValue."%' ";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(DISTINCT d.`nama_region`) AS full_count FROM tbl_po_detail a 
LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
AND a.`user_created` = '$user'");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['full_count'];

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(DISTINCT d.`nama_region`) AS full_count FROM tbl_po_detail a 
LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
LEFT JOIN tbl_cabang c ON a.daerah = c.`kode_cabang`
LEFT JOIN tbl_region d ON c.`kode_region` = d.`kode_region` WHERE a.`id_forecast` = '$kode' AND a.`bln_po` = '$bln' AND a.`thn_po` = '$thn' 
AND a.`user_created` = '$user'  ".$searchQuery."");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['full_count'];

if($satuan == 'Dus'){
    $sql_satuan = "ROUND(SUM(b.total)) AS total_real";
    $sql_satuan2 = "ROUND(SUM(b.jml_po)) AS total_po";

}else{
    $sql_satuan = "ROUND(SUM(b.total_meter)) AS total_real";
    $sql_satuan2 = "ROUND(SUM(b.jml_po_meter)) AS total_po";
}

// Ambil region
// $q_region = mysqli_query($con, "SELECT c.`kode_region` FROM tbl_po_detail a LEFT JOIN tbl_customer b ON a.`id_customer` = b.`id_customer` LEFT JOIN tbl_cabang c ON b.`kode_cabang` = c.`kode_cabang` WHERE a.id_forecast = '$kode' AND a.user_created = '$user' AND a.tujuan = 'BLK' AND a.bln_po = '$bln' AND a.thn_po = '$thn' GROUP BY c.`kode_region`");

$q_region = mysqli_query($con, "SELECT kode_region FROM (
SELECT c.`kode_region` 
FROM tbl_po_detail a 
LEFT JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang` 
WHERE a.id_forecast = '$kode' 
AND a.user_created = '$user' 
AND a.tujuan = 'GUDANG' 
AND a.bln_po = '$bln' 
AND a.thn_po = '$thn' 
GROUP BY c.`kode_region`

UNION ALL

SELECT c.`kode_region` 
FROM tbl_po_detail a 
LEFT JOIN tbl_customer b ON a.`id_customer` = b.`id_customer` 
LEFT JOIN tbl_cabang c ON b.`kode_cabang` = c.`kode_cabang` 
WHERE a.id_forecast = '$kode' 
AND a.user_created = '$user' 
AND a.tujuan = 'BLK' 
AND a.bln_po = '$bln' 
AND a.thn_po = '$thn' 
GROUP BY c.`kode_region`
) AS z
GROUP BY kode_region");

$regions = [];
while ($qr = mysqli_fetch_assoc($q_region)) {
    if ($qr['kode_region'] !== null && $qr['kode_region'] !== '') {
        $regions[] = "'" . mysqli_real_escape_string($con, $qr['kode_region']) . "'";
    }
}
$region_in = $regions ? implode(',', $regions) : "''";

$sql = "SELECT tujuan, total_qty_target, total_qty_target_blk, 0 AS total_qty_target_all, total_po, total_real FROM (
    -- Query utama Anda
    SELECT a.tujuan, COALESCE(d.total_qty_target, 0) AS total_qty_target, COALESCE(e.total_qty_target_blk, 0) AS total_qty_target_blk, COALESCE(c.total_po, 0) AS total_po, COALESCE(b.total_real, 0) AS total_real FROM (    
        SELECT tujuan 
        FROM tbl_po_detail 
        GROUP BY tujuan
    ) AS a LEFT JOIN (
        SELECT a.tujuan, $sql_satuan 
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
        WHERE a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.user_created = '$user'
        $whereBrand
        GROUP BY a.tujuan
    ) AS b ON a.tujuan = b.tujuan LEFT JOIN (
        SELECT a.tujuan, $sql_satuan2
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
        WHERE a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.user_created = '$user'
        $whereBrand
        GROUP BY a.tujuan
    ) AS c ON a.tujuan = c.tujuan LEFT JOIN (
        SELECT a.tujuan, COALESCE(SUM(a.qty), 0) AS total_qty_target
        FROM tbl_cabang b
        LEFT JOIN tbl_target a ON a.nm_cabang = b.nama_cabang AND a.bulan = '$bln_angka' AND a.tahun = '$thn'
        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
        WHERE b.`kode_region` IN ($region_in)
        $whereBrand
        GROUP BY a.tujuan
    ) AS d ON a.tujuan = d.tujuan LEFT JOIN (
        SELECT a.tujuan, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
        FROM tbl_target_blk a
        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
        WHERE a.bulan = '$bln_angka' AND a.tahun = '$thn'
        AND c.`kode_region` IN ($region_in)
        $whereBrand
        ORDER BY b.kode_cabang ASC
    ) AS e ON a.tujuan = e.tujuan
) AS main

UNION ALL

-- Tambahan baris ALL
SELECT 'ALL' AS tujuan, 0 AS total_qty_target, 0 AS total_qty_target_blk, SUM(total_qty_target + total_qty_target_blk) AS total_qty_target_all, SUM(total_po) AS total_po, SUM(total_real) AS total_real FROM (
    -- Query utama yang sama
    SELECT a.tujuan, COALESCE(d.total_qty_target, 0) AS total_qty_target, COALESCE(total_qty_target_blk, 0) AS total_qty_target_blk, COALESCE(c.total_po, 0) AS total_po, COALESCE(b.total_real, 0) AS total_real FROM (    
        SELECT tujuan 
        FROM tbl_po_detail 
        GROUP BY tujuan
    ) AS a LEFT JOIN (
        SELECT a.tujuan, $sql_satuan  
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
        WHERE a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.user_created = '$user'
        $whereBrand
        GROUP BY a.tujuan
    ) AS b ON a.tujuan = b.tujuan LEFT JOIN (
        SELECT a.tujuan, $sql_satuan2
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
        WHERE a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn' 
        AND a.user_created = '$user'
        $whereBrand
        GROUP BY a.tujuan
    ) AS c ON a.tujuan = c.tujuan LEFT JOIN (
        SELECT a.tujuan, COALESCE(SUM(a.qty), 0) AS total_qty_target
        FROM tbl_cabang b
        LEFT JOIN tbl_target a ON a.nm_cabang = b.nama_cabang AND a.bulan = '$bln_angka' AND a.tahun = '$thn'
        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
        WHERE b.`kode_region` IN ($region_in) 
        $whereBrand
        GROUP BY a.tujuan
    ) AS d ON a.tujuan = d.tujuan LEFT JOIN (
        SELECT a.tujuan, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
        FROM tbl_target_blk a
        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
        WHERE a.bulan = '$bln_angka' AND a.tahun = '$thn'
        AND c.`kode_region` IN ($region_in)
        $whereBrand
        ORDER BY b.kode_cabang ASC
    ) AS e ON a.tujuan = e.tujuan
) AS sub";
$result = $db->query($sql);

$data = [];

if($satuan == 'Dus') {

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $nested = [];
            $tujuan = mysqli_real_escape_string($db, $row['tujuan']);

            $nestedSql = "SELECT c.kode_region, r.nama_region, IFNULL(SUM(a.total_real), 0) AS total_real, IFNULL(SUM(b.total_po), 0) AS total_po, IFNULL(SUM(t.total_qty_target), 0) AS total_qty_target, IFNULL(SUM(u.total_qty_target_blk), 0) AS total_qty_target_blk,
            CASE
                WHEN '{$tujuan}' = 'ALL'
                THEN IFNULL(SUM(t.total_qty_target), 0) + IFNULL(SUM(u.total_qty_target_blk), 0)
                ELSE 0
            END AS total_qty_target_all
            FROM tbl_cabang c
            JOIN tbl_region r ON c.kode_region = r.kode_region LEFT JOIN (
                -- REALISASI
                SELECT d.daerah, ROUND(IFNULL(SUM(pr.total),0)) AS total_real
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_realisasi pr ON d.id_po_detail = pr.id_po_detail
                LEFT JOIN tbl_ukuran u ON pr.ukuran = u.nama_ukuran
                WHERE d.id_forecast = '{$kode}' 
                AND d.bln_po = '{$bln}' 
                AND d.thn_po = '{$thn}' 
                AND d.user_created = '{$user}' 
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                $whereBrand
                GROUP BY d.daerah
            ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                -- PO
                SELECT d.daerah, ROUND(IFNULL(SUM(pt.jml_po),0)) AS total_po
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_transaksi_detail pt ON d.id_po_detail = pt.id_po_detail
                LEFT JOIN tbl_ukuran u ON pt.ukuran = u.nama_ukuran
                WHERE d.id_forecast = '{$kode}' 
                AND d.bln_po = '{$bln}' 
                AND d.thn_po = '{$thn}' 
                AND d.user_created = '{$user}' 
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                $whereBrand
                GROUP BY d.daerah
            ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                -- TARGET
                SELECT b.kode_region, b.kode_cabang, SUM(t.qty) AS total_qty_target
                FROM tbl_target t
                JOIN tbl_cabang b ON t.nm_cabang = b.nama_cabang
                LEFT JOIN tbl_ukuran u ON t.nama_ukuran = u.nama_ukuran
                WHERE t.bulan = '{$bln_angka}' 
                AND t.tahun = '{$thn}' 
                AND ('{$tujuan}' = 'ALL' OR t.tujuan = '{$tujuan}')
                AND b.`kode_region` IN ($region_in)
                $whereBrand
                GROUP BY b.kode_region, b.kode_cabang
            ) AS t ON c.kode_cabang = t.kode_cabang LEFT JOIN (
                SELECT a.tujuan, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                FROM tbl_target_blk a
                LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                WHERE a.bulan = '{$bln_angka}' 
                AND a.tahun = '{$thn}' 
                AND ('{$tujuan}' = 'ALL' OR a.tujuan = '{$tujuan}') 
                AND c.`kode_region` IN ($region_in)
                $whereBrand
                GROUP BY b.kode_cabang
                ORDER BY b.kode_cabang ASC
            ) AS u ON c.kode_cabang = u.kode_cabang WHERE c.`kode_region` IN ($region_in)
            GROUP BY c.kode_region, r.nama_region
            ORDER BY r.nama_region ASC";

            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];

                    $detailsSql = "SELECT CASE WHEN '$row[tujuan]' = 'ALL' THEN 'ALL' ELSE '$row[tujuan]' END AS tujuan, c.kode_cabang, c.nama_cabang, IFNULL(a.total_real, 0) AS total_real, IFNULL(b.total_po, 0) AS total_po, IFNULL(t.total_qty_target, 0) AS total_qty_target, IFNULL(u.total_qty_target_blk, 0) AS total_qty_target_blk,
                    CASE 
                        WHEN '$row[tujuan]' = 'ALL' THEN IFNULL(t.total_qty_target, 0) + IFNULL(u.total_qty_target_blk, 0)
                        ELSE 0
                    END AS total_qty_target_all
                    FROM tbl_cabang c LEFT JOIN (
                        SELECT a.tujuan, a.daerah, ROUND(SUM(b.total)) AS total_real
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
                        WHERE a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user'
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY a.daerah
                    ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                        SELECT a.daerah, ROUND(SUM(b.jml_po)) AS total_po
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
                        WHERE a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user'
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY a.daerah
                    ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                        SELECT a.nm_cabang, SUM(a.qty) AS total_qty_target
                        FROM tbl_target a
                        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                        WHERE a.bulan = '$bln_angka'
                        AND a.tahun = '$thn' 
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY a.nm_cabang
                    ) AS t ON c.nama_cabang = t.nm_cabang LEFT JOIN (
                        SELECT a.tujuan, c.kode_region, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                        FROM tbl_target_blk a
                        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                        WHERE ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        AND a.bulan = '$bln_angka'
                        AND a.tahun = '$thn'
                        $whereBrand
                        GROUP BY b.kode_cabang
                        ORDER BY b.kode_cabang ASC
                    ) AS u ON c.kode_cabang = u.kode_cabang
                    WHERE c.kode_region = '$nestedRow[kode_region]'
                    ORDER BY c.nama_cabang ASC";
                    $detailsResult = $db->query($detailsSql);

                    while ($detailRow = $detailsResult->fetch_assoc()) {

                        if ($row['tujuan'] == 'GUDANG') {
                            $total_target_tujuan = $detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $total_target_tujuan = $detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $total_target_tujuan = $detailRow['total_qty_target_all'];
                        }

                        // PO vs Target
                        if ($row['tujuan'] == 'GUDANG') {
                            $povstarget_tujuan = $detailRow['total_po'] - $detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $povstarget_tujuan = $detailRow['total_po'] - $detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $povstarget_tujuan = $detailRow['total_po'] - $detailRow['total_qty_target_all'];
                        }

                        // Real vs Target
                        if ($row['tujuan'] == 'GUDANG') {
                            $realvstarget_tujuan = $detailRow['total_real']-$detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $realvstarget_tujuan = $detailRow['total_real']-$detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $realvstarget_tujuan = $detailRow['total_real']-$detailRow['total_qty_target_all'];
                        }

                        // PO Percent Tujuan
                        if ($row['tujuan'] == 'GUDANG') {
                            $po_percent_tujuan = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target']) * 100) : 0;
                        } else if ($row['tujuan'] == 'BLK') {
                            $po_percent_tujuan = ($detailRow['total_qty_target_blk'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target_blk']) * 100) : 0;
                        } else if ($row['tujuan'] == 'ALL') {
                            $po_percent_tujuan = ($detailRow['total_qty_target_all'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target_all']) * 100) : 0;
                        }

                        // Real Percent Tujuan
                        if ($row['tujuan'] == 'GUDANG') {
                            $real_percent_tujuan = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target']) * 100) : 0;
                        } else if ($row['tujuan'] == 'BLK') {
                            $real_percent_tujuan = ($detailRow['total_qty_target_blk'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target_blk']) * 100) : 0;
                        } else if ($row['tujuan'] == 'ALL') {
                            $real_percent_tujuan = ($detailRow['total_qty_target_all'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target_all']) * 100) : 0;
                        }

                        $details[] = [
                                "tujuan"=>$detailRow['tujuan'],
                                "kode_cabang"=>$detailRow['kode_cabang'],
                                "nama_cabang"=>ucwords($detailRow['nama_cabang']),
                                "tot_target"=>$total_target_tujuan,
                                "tot_po"=>$detailRow['total_po'],
                                "tot_real"=>$detailRow['total_real'],
                                "povstarget"=>$povstarget_tujuan,
                                "po_percent"=>$po_percent_tujuan,
                                "realvstarget"=>$realvstarget_tujuan,
                                "real_percent"=>$real_percent_tujuan,
                                "realvspo"=>$detailRow['total_real']-$detailRow['total_po'],
                                "realvspo_percent"=>($detailRow['total_po'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_po']) * 100) : 0

                            ];
                    }

                    if ($row['tujuan'] == 'GUDANG') {
                        $total_target_region = $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $total_target_region = $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $total_target_region = $nestedRow['total_qty_target_all'];
                    }

                    // PO vs Target
                    if ($row['tujuan'] == 'GUDANG') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target_all'];
                    }

                    // Real vs Target
                    if ($row['tujuan'] == 'GUDANG') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target_all'];
                    }

                    // PO Percent Region
                    if ($row['tujuan'] == 'GUDANG') {
                        $po_percent_region = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    } else if ($row['tujuan'] == 'BLK') {
                        $po_percent_region = ($nestedRow['total_qty_target_blk'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target_blk']) * 100) : 0;
                    } else if ($row['tujuan'] == 'ALL') {
                        $po_percent_region = ($nestedRow['total_qty_target_all'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target_all']) * 100) : 0;
                    }

                    // Real Percent Region
                    if ($row['tujuan'] == 'GUDANG') {
                        $real_percent_region = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    } else if ($row['tujuan'] == 'BLK') {
                        $real_percent_region = ($nestedRow['total_qty_target_blk'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target_blk']) * 100) : 0;
                    } else if ($row['tujuan'] == 'ALL') {
                        $real_percent_region = ($nestedRow['total_qty_target_all'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target_all']) * 100) : 0;
                    }

                    // $po_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    // $real_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $realvspo_percent = ($nestedRow['total_po'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_po']) * 100) : 0;


                    $nested[] = [
                        "nama_customer" => strtoupper($nestedRow['nama_region']),
                        "total_po" => $nestedRow['total_po'],
                        "total_real" => $nestedRow['total_real'],
                        "total_target" => $total_target_region,
                        "povstarget" => $povstarget_region,
                        "po_percent" => $po_percent_region,
                        "realvstarget" => $nestedRow['total_real'] - $nestedRow['total_qty_target'],
                        "real_percent" => $real_percent_region,
                        "realvspo" => $nestedRow['total_real'] - $nestedRow['total_po'],
                        "realvspo_percent" => $realvspo_percent,
                        "role" => $_SESSION['role'],
                        'details' => $details
                    ];
                }
            }

            if ($row['tujuan'] == 'GUDANG') {
                $total_target = $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $total_target = $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $total_target = $row['total_qty_target_all'];
            }

            // PO vs Target
            if ($row['tujuan'] == 'GUDANG') {
                $povstarget = $row['total_po'] - $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $povstarget = $row['total_po'] - $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $povstarget = $row['total_po'] - $row['total_qty_target_all'];
            }

            // Real vs Target
            if ($row['tujuan'] == 'GUDANG') {
                $realvstarget = $row['total_real'] - $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $realvstarget = $row['total_real'] - $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $realvstarget = $row['total_real'] - $row['total_qty_target_all'];
            }

            // PO Percent Detail
            if ($row['tujuan'] == 'GUDANG') {
                $po_percent_detail = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            } else if ($row['tujuan'] == 'BLK') {
                $po_percent_detail = ($row['total_qty_target_blk'] != 0) ? round(($row['total_po'] / $row['total_qty_target_blk']) * 100) : 0;
            } else if ($row['tujuan'] == 'ALL') {
                $po_percent_detail = ($row['total_qty_target_all'] != 0) ? round(($row['total_po'] / $row['total_qty_target_all']) * 100) : 0;
            }

            // Real Percent Detail
            if ($row['tujuan'] == 'GUDANG') {
                $real_percent_detail = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            } else if ($row['tujuan'] == 'BLK') {
                $real_percent_detail = ($row['total_qty_target_blk'] != 0) ? round(($row['total_real'] / $row['total_qty_target_blk']) * 100) : 0;
            } else if ($row['tujuan'] == 'ALL') {
                $real_percent_detail = ($row['total_qty_target_all'] != 0) ? round(($row['total_real'] / $row['total_qty_target_all']) * 100) : 0;
            }

            // $po_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            // $real_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            $realvspo_percent_tujuan = ($row['total_po'] != 0) ? round(($row['total_real'] / $row['total_po']) * 100) : 0;

            $data[] = [
                'tujuan' => $row['tujuan'],
                'total_po' => $row['total_po'],
                'total_real' => $row['total_real'],
                'total_target' => $total_target,
                'povstarget' => $povstarget,
                'po_percent' => $po_percent_detail,
                'realvstarget' => $realvstarget,
                'real_percent' => $real_percent_detail,
                'realvspo' => $row['total_real'] - $row['total_po'],
                'realvspo_percent' => $realvspo_percent_tujuan,
                'nested' => $nested
            ];
        }
    }

} else {

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $nested = [];
            $tujuan = mysqli_real_escape_string($db, $row['tujuan']);

            $nestedSql = "SELECT c.kode_region, r.nama_region, IFNULL(SUM(a.total_real), 0) AS total_real, IFNULL(SUM(b.total_po), 0) AS total_po, IFNULL(SUM(t.total_qty_target), 0) AS total_qty_target, IFNULL(SUM(u.total_qty_target_blk), 0) AS total_qty_target_blk,
            CASE
                WHEN '{$tujuan}' = 'ALL'
                THEN IFNULL(SUM(t.total_qty_target), 0) + IFNULL(SUM(u.total_qty_target_blk), 0)
                ELSE 0
            END AS total_qty_target_all
            FROM tbl_cabang c 
            JOIN tbl_region r ON c.kode_region = r.kode_region LEFT JOIN (
                -- REALISASI
                SELECT d.daerah, ROUND(IFNULL(SUM(pr.total_meter),0)) AS total_real
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_realisasi pr ON d.id_po_detail = pr.id_po_detail
                LEFT JOIN tbl_ukuran u ON pr.ukuran = u.nama_ukuran
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                $whereBrand
                GROUP BY d.daerah
            ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                -- PO
                SELECT d.daerah, ROUND(IFNULL(SUM(pt.jml_po_meter),0)) AS total_po
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_transaksi_detail pt ON d.id_po_detail = pt.id_po_detail
                LEFT JOIN tbl_ukuran u ON pt.ukuran = u.nama_ukuran
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                $whereBrand
                GROUP BY d.daerah
            ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                -- TARGET
                SELECT b.kode_region, b.kode_cabang, SUM(t.qty) AS total_qty_target
                FROM tbl_target t
                JOIN tbl_cabang b ON t.nm_cabang = b.nama_cabang
                JOIN tbl_ukuran u ON t.nama_ukuran = u.nama_ukuran
                WHERE t.bulan = '{$bln_angka}'
                AND t.tahun = '{$thn}'
                AND ('{$tujuan}' = 'ALL' OR t.tujuan = '{$tujuan}')
                AND b.`kode_region` IN ($region_in)
                $whereBrand
                GROUP BY b.kode_region, b.kode_cabang
            ) AS t ON c.kode_cabang = t.kode_cabang LEFT JOIN (
                SELECT a.tujuan, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                FROM tbl_target_blk a
                LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                WHERE a.bulan = '{$bln_angka}' 
                AND a.tahun = '{$thn}' 
                AND ('{$tujuan}' = 'ALL' OR a.tujuan = '{$tujuan}') 
                AND c.`kode_region` IN ($region_in)
                $whereBrand
                GROUP BY b.kode_cabang
                ORDER BY b.kode_cabang ASC
            ) AS u ON c.kode_cabang = u.kode_cabang WHERE c.`kode_region` IN ($region_in) -- FILTER CABANG YANG ADA DATA
            GROUP BY c.kode_region, r.nama_region
            ORDER BY r.nama_region ASC";
            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];

                    $detailsSql = "SELECT CASE WHEN '$row[tujuan]' = 'ALL' THEN 'ALL' ELSE '$row[tujuan]' END AS tujuan, c.kode_cabang, c.nama_cabang, IFNULL(a.total_real, 0) AS total_real, IFNULL(b.total_po, 0) AS total_po, IFNULL(t.total_qty_target, 0) AS total_qty_target, IFNULL(u.total_qty_target_blk, 0) AS total_qty_target_blk,
                    CASE 
                        WHEN '$row[tujuan]' = 'ALL' THEN IFNULL(t.total_qty_target, 0) + IFNULL(u.total_qty_target_blk, 0)
                        ELSE 0
                    END AS total_qty_target_all
                    FROM tbl_cabang c LEFT JOIN (
                        SELECT a.tujuan, a.daerah, ROUND(SUM(b.total_meter)) AS total_real 
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
                        WHERE a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user'
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY a.daerah
                    ) AS a ON c.kode_cabang = a.daerah LEFT JOIN (
                        SELECT a.daerah, ROUND(SUM(b.jml_po_meter)) AS total_po 
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u ON b.ukuran = u.nama_ukuran
                        WHERE a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user' 
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY a.daerah
                    ) AS b ON c.kode_cabang = b.daerah LEFT JOIN (
                        SELECT a.nm_cabang, SUM(a.qty) AS total_qty_target
                        FROM tbl_target a
                        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                        WHERE a.bulan = '$bln_angka'
                        AND a.tahun = '$thn'
                        AND ('$row[tujuan]' = 'ALL' OR a.tujuan = '$row[tujuan]')
                        $whereBrand
                        GROUP BY nm_cabang
                    ) AS t ON c.nama_cabang = t.nm_cabang LEFT JOIN (
                        SELECT a.tujuan, c.kode_region, c.kode_cabang, c.nama_cabang, SUM(ROUND(CAST(a.qty AS DECIMAL(20,2)), 0)) AS total_qty_target_blk
                        FROM tbl_target_blk a
                        LEFT JOIN tbl_customer b ON a.id_customer = b.id_customer
                        LEFT JOIN tbl_cabang c ON b.kode_cabang = c.kode_cabang
                        LEFT JOIN tbl_ukuran u ON a.nama_ukuran = u.nama_ukuran
                        WHERE ('{$tujuan}' = 'ALL' OR a.tujuan = '{$tujuan}')
                        AND a.bulan = '$bln_angka'
	                    AND a.tahun = '$thn'
                        $whereBrand
                        GROUP BY b.kode_cabang
                        ORDER BY b.kode_cabang ASC
                    ) AS u ON c.kode_cabang = u.kode_cabang
                    WHERE c.kode_region = '$nestedRow[kode_region]'
                    ORDER BY c.nama_cabang ASC";
                    $detailsResult = $db->query($detailsSql);

                    while ($detailRow = $detailsResult->fetch_assoc()) {

                        if ($row['tujuan'] == 'GUDANG') {
                            $total_target = $detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $total_target = $detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $total_target = $detailRow['total_qty_target_all'];
                        }

                        // PO vs Target
                        if ($row['tujuan'] == 'GUDANG') {
                            $povstarget_detail = $detailRow['total_po'] - $detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $povstarget_detail = $detailRow['total_po'] - $detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $povstarget_detail = $detailRow['total_po'] - $detailRow['total_qty_target_all'];
                        }

                        // Real vs Target
                        if ($row['tujuan'] == 'GUDANG') {
                            $realvstarget_detail = $detailRow['total_real'] - $detailRow['total_qty_target'];
                        } else if ($row['tujuan'] == 'BLK') {
                            $realvstarget_detail = $detailRow['total_real'] - $detailRow['total_qty_target_blk'];
                        } else if ($row['tujuan'] == 'ALL') {
                            $realvstarget_detail = $detailRow['total_real'] - $detailRow['total_qty_target_all'];
                        }

                        // PO Percent Detail
                        if ($row['tujuan'] == 'GUDANG') {
                            $po_percent_detail = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target']) * 100) : 0;
                        } else if ($row['tujuan'] == 'BLK') {
                            $po_percent_detail = ($detailRow['total_qty_target_blk'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target_blk']) * 100) : 0;
                        } else if ($row['tujuan'] == 'ALL') {
                            $po_percent_detail = ($detailRow['total_qty_target_all'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target_all']) * 100) : 0;
                        }

                        // Real Percent Detail
                        if ($row['tujuan'] == 'GUDANG') {
                            $real_percent_detail = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target']) * 100) : 0;
                        } else if ($row['tujuan'] == 'BLK') {
                            $real_percent_detail = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target_blk']) * 100) : 0;
                        } else if ($row['tujuan'] == 'ALL') {
                            $real_percent_detail = ($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target_all']) * 100) : 0;
                        }

                        $details[] = [
                                "tujuan"=>$detailRow['tujuan'],
                                "kode_cabang"=>$detailRow['kode_cabang'],
                                "nama_cabang"=>ucwords($detailRow['nama_cabang']),
                                "tot_target"=>$total_target,
                                "tot_po"=>$detailRow['total_po'],
                                "tot_real"=>$detailRow['total_real'],
                                "povstarget"=>$povstarget_detail,
                                "po_percent"=>$po_percent_detail,
                                "realvstarget"=>$realvstarget_detail,
                                "real_percent"=>$real_percent_detail,
                                "realvspo"=>$detailRow['total_real']-$detailRow['total_po'],
                                "realvspo_percent"=>($detailRow['total_po'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_po']) * 100) : 0

                            ];
                    }

                    if ($row['tujuan'] == 'GUDANG') {
                        $total_target = $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $total_target = $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $total_target = $nestedRow['total_qty_target_all'];
                    }

                    // PO vs Target
                    if ($row['tujuan'] == 'GUDANG') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $povstarget_region = $nestedRow['total_po'] - $nestedRow['total_qty_target_all'];
                    }

                    // Real vs Target
                    if ($row['tujuan'] == 'GUDANG') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target'];
                    } else if ($row['tujuan'] == 'BLK') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target_blk'];
                    } else if ($row['tujuan'] == 'ALL') {
                        $realvstarget_region = $nestedRow['total_real'] - $nestedRow['total_qty_target_all'];
                    }

                    // PO Percent Region
                    if ($row['tujuan'] == 'GUDANG') {
                        $po_percent_region = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    } else if ($row['tujuan'] == 'BLK') {
                        $po_percent_region = ($nestedRow['total_qty_target_blk'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target_blk']) * 100) : 0;
                    } else if ($row['tujuan'] == 'ALL') {
                        $po_percent_region = ($nestedRow['total_qty_target_all'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target_all']) * 100) : 0;
                    }

                    // Real Percent Region
                    if ($row['tujuan'] == 'GUDANG') {
                        $real_percent_region = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    } else if ($row['tujuan'] == 'BLK') {
                        $real_percent_region = ($nestedRow['total_qty_target_blk'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target_blk']) * 100) : 0;
                    } else if ($row['tujuan'] == 'ALL') {
                        $real_percent_region = ($nestedRow['total_qty_target_all'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target_all']) * 100) : 0;
                    }

                    // $po_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    // $real_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $realvspo_percent = ($nestedRow['total_po'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_po']) * 100) : 0;


                    $nested[] = [
                        "nama_customer" => strtoupper($nestedRow['nama_region']),
                        "total_po" => $nestedRow['total_po'],
                        "total_real" => $nestedRow['total_real'],
                        "total_target" => $total_target,
                        "povstarget" => $povstarget_region,
                        "po_percent" => $po_percent_region,
                        "realvstarget" => $realvstarget_region,
                        "real_percent" => $real_percent_region,
                        "realvspo" => $nestedRow['total_real'] - $nestedRow['total_po'],
                        "realvspo_percent" => $realvspo_percent,
                        "role" => $_SESSION['role'],
                        'details' => $details
                    ];
                }
            }

            if ($row['tujuan'] == 'GUDANG') {
                $total_target = $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $total_target = $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $total_target = $row['total_qty_target_all'];
            }

            // PO vs Target
            if ($row['tujuan'] == 'GUDANG') {
                $povstarget = $row['total_po'] - $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $povstarget = $row['total_po'] - $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $povstarget = $row['total_po'] - $row['total_qty_target_all'];
            }

            // Real vs Target
            if ($row['tujuan'] == 'GUDANG') {
                $realvstarget = $row['total_real'] - $row['total_qty_target'];
            } else if ($row['tujuan'] == 'BLK') {
                $realvstarget = $row['total_real'] - $row['total_qty_target_blk'];
            } else if ($row['tujuan'] == 'ALL') {
                $realvstarget = $row['total_real'] - $row['total_qty_target_all'];
            }

            // PO Percent Detail
            if ($row['tujuan'] == 'GUDANG') {
                $po_percent_detail = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            } else if ($row['tujuan'] == 'BLK') {
                $po_percent_detail = ($row['total_qty_target_blk'] != 0) ? round(($row['total_po'] / $row['total_qty_target_blk']) * 100) : 0;
            } else if ($row['tujuan'] == 'ALL') {
                $po_percent_detail = ($row['total_qty_target_all'] != 0) ? round(($row['total_po'] / $row['total_qty_target_all']) * 100) : 0;
            }

            // Real Percent Detail
            if ($row['tujuan'] == 'GUDANG') {
                $real_percent_detail = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            } else if ($row['tujuan'] == 'BLK') {
                $real_percent_detail = ($row['total_qty_target_blk'] != 0) ? round(($row['total_real'] / $row['total_qty_target_blk']) * 100) : 0;
            } else if ($row['tujuan'] == 'ALL') {
                $real_percent_detail = ($row['total_qty_target_all'] != 0) ? round(($row['total_real'] / $row['total_qty_target_all']) * 100) : 0;
            }

            // $po_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            // $real_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            $realvspo_percent_tujuan = ($row['total_po'] != 0) ? round(($row['total_real'] / $row['total_po']) * 100) : 0;

            $data[] = [
                'tujuan' => $row['tujuan'],
                'total_po' => $row['total_po'],
                'total_real' => $row['total_real'],
                'total_target' => $total_target,
                'povstarget' => $povstarget,
                'po_percent' => $po_percent_detail,
                'realvstarget' => $realvstarget,
                'real_percent' => $real_percent_detail,
                'realvspo' => $row['total_real'] - $row['total_po'],
                'realvspo_percent' => $realvspo_percent_tujuan,
                'nested' => $nested
            ];
        }
    }
}
$db->close();

header('Content-Type: application/json');
echo json_encode($data);
?>