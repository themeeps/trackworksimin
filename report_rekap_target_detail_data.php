<?php
require_once "config.php";
require_once "fungsi.php";

$kode = $_GET["edit"];
$query_forecast = mysqli_query($con,"SELECT * FROM tbl_forecast WHERE id_forecast = '$kode'");
$data_forecast  = mysqli_fetch_array($query_forecast);
$user           = $_GET['userapp'];
$satuan         = $_GET['satuan'];
$bln            = $data_forecast['bln_forecast'];
$thn            = $data_forecast['thn_forecast'];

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
    $sql_satuan = "SUM(b.total) AS total_real";
    $sql_satuan2 = "SUM(b.jml_po) AS total_po";

}else{
    $sql_satuan = "SUM(b.total_meter) AS total_real";
    $sql_satuan2 = "SUM(b.jml_po_meter) AS total_po";
}
$sql = "SELECT tujuan, total_qty_target, total_po, total_real
FROM (
    -- Query utama Anda
    SELECT 
        a.tujuan, 
        COALESCE(d.total_qty_target, 0) AS total_qty_target,
        COALESCE(c.total_po, 0) AS total_po,
        COALESCE(b.total_real, 0) AS total_real
    FROM (    
        SELECT tujuan 
        FROM tbl_po_detail 
        GROUP BY tujuan
    ) AS a 
    LEFT JOIN (
        SELECT 
            a.tujuan,
            $sql_satuan 
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b 
            ON a.id_po_detail = b.id_po_detail
        WHERE 
             a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
        GROUP BY a.tujuan
    ) AS b ON a.tujuan = b.tujuan 
    LEFT JOIN (
        SELECT 
            a.tujuan,
            $sql_satuan2
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_transaksi_detail b 
            ON a.id_po_detail = b.id_po_detail
        WHERE 
             a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
        GROUP BY a.tujuan
    ) AS c ON a.tujuan = c.tujuan 
    LEFT JOIN (
        SELECT 
            c.tujuan,
            COALESCE(SUM(a.qty), 0) AS total_qty_target
        FROM tbl_po_detail c
        LEFT JOIN tbl_cabang b 
            ON b.kode_cabang = c.daerah
        LEFT JOIN tbl_target a 
            ON a.nm_cabang = b.nama_cabang 
            AND a.tujuan = c.tujuan
            AND a.bulan = '$bln_angka'  
            AND a.tahun = '$thn'
        WHERE 
            c.user_created = '$user' 
            AND c.id_forecast = '$kode'
        GROUP BY c.tujuan
    ) AS d ON a.tujuan = d.tujuan
) AS main

UNION ALL

-- Tambahan baris ALL
SELECT 
    'ALL' AS tujuan,
    SUM(total_qty_target) AS total_qty_target,
    SUM(total_po) AS total_po,
    SUM(total_real) AS total_real
FROM (
    -- Query utama yang sama
    SELECT 
        a.tujuan, 
        COALESCE(d.total_qty_target, 0) AS total_qty_target,
        COALESCE(c.total_po, 0) AS total_po,
        COALESCE(b.total_real, 0) AS total_real
    FROM (    
        SELECT tujuan 
        FROM tbl_po_detail 
        GROUP BY tujuan
    ) AS a 
    LEFT JOIN (
        SELECT 
            a.tujuan,
            $sql_satuan  
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_realisasi b 
            ON a.id_po_detail = b.id_po_detail
        WHERE 
             a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
        GROUP BY a.tujuan
    ) AS b ON a.tujuan = b.tujuan 
    LEFT JOIN (
        SELECT 
            a.tujuan,
            $sql_satuan2
        FROM tbl_po_detail a 
        LEFT JOIN tbl_po_transaksi_detail b 
            ON a.id_po_detail = b.id_po_detail
        WHERE 
             a.id_forecast = '$kode' 
            AND a.bln_po = '$bln' 
            AND a.thn_po = '$thn'
            AND a.user_created = '$user'
        GROUP BY a.tujuan
    ) AS c ON a.tujuan = c.tujuan 
    LEFT JOIN (
        SELECT 
            c.tujuan,
            COALESCE(SUM(a.qty), 0) AS total_qty_target
        FROM tbl_po_detail c
        LEFT JOIN tbl_cabang b 
            ON b.kode_cabang = c.daerah
        LEFT JOIN tbl_target a 
            ON a.nm_cabang = b.nama_cabang 
            AND a.tujuan = c.tujuan
            AND a.bulan = '$bln_angka'  
            AND a.tahun = '$thn'
        WHERE 
            c.user_created = '$user' 
            AND c.id_forecast = '$kode'
        GROUP BY c.tujuan
    ) AS d ON a.tujuan = d.tujuan
) AS sub";
$result = $db->query($sql);

$data = [];

if($satuan == 'Dus') {

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $nested = [];
            $tujuan = mysqli_real_escape_string($db, $row['tujuan']);
            $nestedSql = "SELECT 
                c.kode_region,
                r.nama_region,
                IFNULL(SUM(a.total_real), 0) AS total_real,
                IFNULL(SUM(b.total_po), 0) AS total_po,
                IFNULL(SUM(t.total_qty_target), 0) AS total_qty_target
            FROM tbl_cabang c
            JOIN tbl_region r 
                ON c.kode_region = r.kode_region

            -- REALISASI
            LEFT JOIN (
                SELECT 
                    d.daerah,
                    IFNULL(SUM(pr.total),0) AS total_real
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_realisasi pr
                    ON d.id_po_detail = pr.id_po_detail
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                GROUP BY d.daerah
            ) AS a ON c.kode_cabang = a.daerah

            -- PO
            LEFT JOIN (
                SELECT 
                    d.daerah,
                    IFNULL(SUM(pt.jml_po),0) AS total_po
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_transaksi_detail pt
                    ON d.id_po_detail = pt.id_po_detail
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                GROUP BY d.daerah
            ) AS b ON c.kode_cabang = b.daerah

            -- TARGET
            LEFT JOIN (
                SELECT 
                    b.kode_region,
                    b.kode_cabang,
                    SUM(t.qty) AS total_qty_target
                FROM tbl_target t
                JOIN tbl_cabang b 
                    ON t.nm_cabang = b.nama_cabang
                WHERE t.bulan = '{$bln_angka}'
                AND t.tahun = '{$thn}'
                AND ('{$tujuan}' = 'ALL' OR t.tujuan = '{$tujuan}')
                AND EXISTS (
                    SELECT 1
                    FROM tbl_po_detail f
                    WHERE f.daerah = b.kode_cabang
                        AND f.user_created = '{$user}'
                )
                GROUP BY b.kode_region, b.kode_cabang
            ) AS t ON c.kode_cabang = t.kode_cabang

            -- FILTER CABANG YANG ADA DATA
            WHERE EXISTS (
                SELECT 1 
                FROM tbl_po_detail d
                WHERE d.daerah = c.kode_cabang
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
            )
            GROUP BY c.kode_region, r.nama_region
            ORDER BY r.nama_region ASC
            ";

            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];
                    $detailsSql = "SELECT 
                        CASE 
                            WHEN '$row[tujuan]' = 'ALL' THEN 'ALL' 
                            ELSE a.tujuan 
                        END AS tujuan,
                        c.kode_cabang,
                        c.nama_cabang,
                        IFNULL(a.total_real, 0) AS total_real,
                        IFNULL(b.total_po, 0) AS total_po,
                        IFNULL(t.total_qty_target, 0) AS total_qty_target
                    FROM tbl_cabang c
                    LEFT JOIN (
                        SELECT 
                            a.tujuan,
                            a.daerah,
                            SUM(b.total) AS total_real
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_realisasi b 
                            ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u 
                            ON b.ukuran = u.nama_ukuran
                        WHERE 
                            a.id_forecast = '$kode'
                            AND a.bln_po = '$bln'
                            AND a.thn_po = '$thn'
                            AND a.user_created = '$user'
                            AND (
                                '$row[tujuan]' = 'ALL'
                                OR a.tujuan = '$row[tujuan]'
                            )
                        GROUP BY a.daerah
                    ) AS a ON c.kode_cabang = a.daerah
                    LEFT JOIN (
                        SELECT 
                            a.daerah,
                            SUM(b.jml_po) AS total_po
                        FROM tbl_po_detail a
                        LEFT JOIN tbl_po_transaksi_detail b 
                            ON a.id_po_detail = b.id_po_detail
                        LEFT JOIN tbl_ukuran u 
                            ON b.ukuran = u.nama_ukuran
                        WHERE 
                            a.id_forecast = '$kode'
                            AND a.bln_po = '$bln'
                            AND a.thn_po = '$thn'
                            AND a.user_created = '$user'
                            AND (
                                '$row[tujuan]' = 'ALL'
                                OR a.tujuan = '$row[tujuan]'
                            )
                        GROUP BY a.daerah
                    ) AS b ON c.kode_cabang = b.daerah
                    LEFT JOIN (
                        SELECT 
                            nm_cabang,
                            SUM(qty) AS total_qty_target
                        FROM tbl_target
                        WHERE 
                            bulan = '$bln_angka'
                            AND tahun = '$thn'
                            AND (
                                '$row[tujuan]' = 'ALL'
                                OR tujuan = '$row[tujuan]'
                            )
                        GROUP BY nm_cabang
                    ) AS t ON c.nama_cabang = t.nm_cabang
                    WHERE c.kode_region = '$nestedRow[kode_region]'
                    ORDER BY c.nama_cabang ASC;";
                    $detailsResult = $db->query($detailsSql);

                    while ($detailRow = $detailsResult->fetch_assoc()) {
                        $details[] = [
                                "tujuan"=>$detailRow['tujuan'],
                                "kode_cabang"=>$detailRow['kode_cabang'],
                                "nama_cabang"=>ucwords($detailRow['nama_cabang']),
                                "tot_target"=>$detailRow['total_qty_target'],
                                "tot_po"=>$detailRow['total_po'],
                                "tot_real"=>$detailRow['total_real'],
                                "povstarget"=>$detailRow['total_po']-$detailRow['total_qty_target'],
                                "po_percent"=>($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target']) * 100) : 0,
                                "realvstarget"=>$detailRow['total_real']-$detailRow['total_qty_target'],
                                "real_percent"=>($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target']) * 100) : 0,
                                "realvspo"=>$detailRow['total_real']-$detailRow['total_po'],
                                "realvspo_percent"=>($detailRow['total_po'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_po']) * 100) : 0

                            ];
                    }

                    $po_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $real_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $realvspo_percent = ($nestedRow['total_po'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_po']) * 100) : 0;


                    $nested[] = [
                        "nama_customer" => strtoupper($nestedRow['nama_region']),
                        "total_po" => $nestedRow['total_po'],
                        "total_real" => $nestedRow['total_real'],
                        "total_target" => $nestedRow['total_qty_target'],
                        "povstarget" => $nestedRow['total_po'] - $nestedRow['total_qty_target'],
                        "po_percent" => $po_percent,
                        "realvstarget" => $nestedRow['total_real'] - $nestedRow['total_qty_target'],
                        "real_percent" => $real_percent,
                        "realvspo" => $nestedRow['total_real'] - $nestedRow['total_po'],
                        "realvspo_percent" => $realvspo_percent,
                        "role" => $_SESSION['role'],
                        'details' => $details
                    ];
                }
            }

            $po_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            $real_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            $realvspo_percent_tujuan = ($row['total_po'] != 0) ? round(($row['total_real'] / $row['total_po']) * 100) : 0;

            $data[] = [
                'tujuan' => $row['tujuan'],
                'total_po' => $row['total_po'],
                'total_real' => $row['total_real'],
                'total_target' => $row['total_qty_target'],
                'povstarget' => $row['total_po'] - $row['total_qty_target'],
                'po_percent' => $po_percent_tujuan,
                'realvstarget' => $row['total_real'] - $row['total_qty_target'],
                'real_percent' => $real_percent_tujuan,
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
            $nestedSql = "SELECT 
                c.kode_region,
                r.nama_region,
                IFNULL(SUM(a.total_real), 0) AS total_real,
                IFNULL(SUM(b.total_po), 0) AS total_po,
                IFNULL(SUM(t.total_qty_target), 0) AS total_qty_target
            FROM tbl_cabang c
            JOIN tbl_region r 
                ON c.kode_region = r.kode_region

            -- REALISASI
            LEFT JOIN (
                SELECT 
                    d.daerah,
                    IFNULL(SUM(pr.total_meter),0) AS total_real
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_realisasi pr
                    ON d.id_po_detail = pr.id_po_detail
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                GROUP BY d.daerah
            ) AS a ON c.kode_cabang = a.daerah

            -- PO
            LEFT JOIN (
                SELECT 
                    d.daerah,
                    IFNULL(SUM(pt.jml_po_meter),0) AS total_po
                FROM tbl_po_detail d
                LEFT JOIN tbl_po_transaksi_detail pt
                    ON d.id_po_detail = pt.id_po_detail
                WHERE d.id_forecast = '{$kode}'
                AND d.bln_po = '{$bln}'
                AND d.thn_po = '{$thn}'
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
                GROUP BY d.daerah
            ) AS b ON c.kode_cabang = b.daerah

            -- TARGET
            LEFT JOIN (
                SELECT 
                    b.kode_region,
                    b.kode_cabang,
                    SUM(t.qty) AS total_qty_target
                FROM tbl_target t
                JOIN tbl_cabang b 
                    ON t.nm_cabang = b.nama_cabang
                WHERE t.bulan = '{$bln_angka}'
                AND t.tahun = '{$thn}'
                AND ('{$tujuan}' = 'ALL' OR t.tujuan = '{$tujuan}')
                AND EXISTS (
                    SELECT 1
                    FROM tbl_po_detail f
                    WHERE f.daerah = b.kode_cabang
                        AND f.user_created = '{$user}'
                )
                GROUP BY b.kode_region, b.kode_cabang
            ) AS t ON c.kode_cabang = t.kode_cabang

            -- FILTER CABANG YANG ADA DATA
            WHERE EXISTS (
                SELECT 1 
                FROM tbl_po_detail d
                WHERE d.daerah = c.kode_cabang
                AND d.user_created = '{$user}'
                AND ('{$tujuan}' = 'ALL' OR d.tujuan = '{$tujuan}')
            )
            GROUP BY c.kode_region, r.nama_region
            ORDER BY r.nama_region ASC
            ";
            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];
                    $detailsSql = "SELECT 
                    CASE 
                        WHEN '$row[tujuan]' = 'ALL' THEN 'ALL' 
                        ELSE a.tujuan 
                    END AS tujuan,
                    c.kode_cabang,
                    c.nama_cabang,
                    IFNULL(a.total_real, 0) AS total_real,
                    IFNULL(b.total_po, 0) AS total_po,
                    IFNULL(t.total_qty_target, 0) AS total_qty_target
                FROM tbl_cabang c
                LEFT JOIN (
                    SELECT 
                        a.tujuan,
                        a.daerah,
                        SUM(b.total_meter) AS total_real  -- Combined total for both GUDANG and BLK
                    FROM tbl_po_detail a
                    LEFT JOIN tbl_po_realisasi b 
                        ON a.id_po_detail = b.id_po_detail
                    LEFT JOIN tbl_ukuran u 
                        ON b.ukuran = u.nama_ukuran
                    WHERE 
                        a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user'
                        AND (
                            '$row[tujuan]' = 'ALL'
                            OR a.tujuan = '$row[tujuan]'
                        )
                    GROUP BY a.daerah
                ) AS a ON c.kode_cabang = a.daerah
                LEFT JOIN (
                    SELECT 
                        a.daerah,
                        SUM(b.jml_po_meter) AS total_po  -- Combined total for both GUDANG and BLK
                    FROM tbl_po_detail a
                    LEFT JOIN tbl_po_transaksi_detail b 
                        ON a.id_po_detail = b.id_po_detail
                    LEFT JOIN tbl_ukuran u 
                        ON b.ukuran = u.nama_ukuran
                    WHERE 
                        a.id_forecast = '$kode'
                        AND a.bln_po = '$bln'
                        AND a.thn_po = '$thn'
                        AND a.user_created = '$user'
                        AND (
                            '$row[tujuan]' = 'ALL'
                            OR a.tujuan = '$row[tujuan]'
                        )
                    GROUP BY a.daerah
                ) AS b ON c.kode_cabang = b.daerah
                LEFT JOIN (
                    SELECT 
                        nm_cabang,
                        SUM(qty) AS total_qty_target
                    FROM tbl_target
                    WHERE 
                        bulan = '$bln_angka'
                        AND tahun = '$thn'
                        AND (
                            '$row[tujuan]' = 'ALL'
                            OR tujuan = '$row[tujuan]'
                        )
                    GROUP BY nm_cabang
                ) AS t ON c.nama_cabang = t.nm_cabang
                WHERE c.kode_region = '$nestedRow[kode_region]'
                ORDER BY c.nama_cabang ASC";
                    $detailsResult = $db->query($detailsSql);

                    while ($detailRow = $detailsResult->fetch_assoc()) {
                        $details[] = [
                                "tujuan"=>$detailRow['tujuan'],
                                "kode_cabang"=>$detailRow['kode_cabang'],
                                "nama_cabang"=>ucwords($detailRow['nama_cabang']),
                                "tot_target"=>$detailRow['total_qty_target'],
                                "tot_po"=>$detailRow['total_po'],
                                "tot_real"=>$detailRow['total_real'],
                                "povstarget"=>$detailRow['total_po']-$detailRow['total_qty_target'],
                                "po_percent"=>($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_po'] / $detailRow['total_qty_target']) * 100) : 0,
                                "realvstarget"=>$detailRow['total_real']-$detailRow['total_qty_target'],
                                "real_percent"=>($detailRow['total_qty_target'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_qty_target']) * 100) : 0,
                                "realvspo"=>$detailRow['total_real']-$detailRow['total_po'],
                                "realvspo_percent"=>($detailRow['total_po'] != 0) ? round(($detailRow['total_real'] / $detailRow['total_po']) * 100) : 0

                            ];
                    }

                    $po_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_po'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $real_percent = ($nestedRow['total_qty_target'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_qty_target']) * 100) : 0;
                    $realvspo_percent = ($nestedRow['total_po'] != 0) ? round(($nestedRow['total_real'] / $nestedRow['total_po']) * 100) : 0;


                    $nested[] = [
                        "nama_customer" => strtoupper($nestedRow['nama_region']),
                        "total_po" => $nestedRow['total_po'],
                        "total_real" => $nestedRow['total_real'],
                        "total_target" => $nestedRow['total_qty_target'],
                        "povstarget" => $nestedRow['total_po'] - $nestedRow['total_qty_target'],
                        "po_percent" => $po_percent,
                        "realvstarget" => $nestedRow['total_real'] - $nestedRow['total_qty_target'],
                        "real_percent" => $real_percent,
                        "realvspo" => $nestedRow['total_real'] - $nestedRow['total_po'],
                        "realvspo_percent" => $realvspo_percent,
                        "role" => $_SESSION['role'],
                        'details' => $details
                    ];
                }
            }

            $po_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_po'] / $row['total_qty_target']) * 100) : 0;
            $real_percent_tujuan = ($row['total_qty_target'] != 0) ? round(($row['total_real'] / $row['total_qty_target']) * 100) : 0;
            $realvspo_percent_tujuan = ($row['total_po'] != 0) ? round(($row['total_real'] / $row['total_po']) * 100) : 0;

            $data[] = [
                'tujuan' => $row['tujuan'],
                'total_po' => $row['total_po'],
                'total_real' => $row['total_real'],
                'total_target' => $row['total_qty_target'],
                'povstarget' => $row['total_po'] - $row['total_qty_target'],
                'po_percent' => $po_percent_tujuan,
                'realvstarget' => $row['total_real'] - $row['total_qty_target'],
                'real_percent' => $real_percent_tujuan,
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