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
$sql = "SELECT a.tujuan, d.total_qty_target, c.total_po, b.total_real FROM(    
    
SELECT tujuan FROM tbl_po_detail GROUP BY tujuan 
) AS a LEFT JOIN (
SELECT 
        a.tujuan,
        $sql_satuan  
    FROM 
        tbl_po_detail a 
    LEFT JOIN 
        tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail
    WHERE 
         a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn'
        AND a.user_created = '$user'
    GROUP BY 
        a.tujuan
) AS b ON a.tujuan = b.tujuan LEFT JOIN(
SELECT 
        a.tujuan,
        $sql_satuan2 
    FROM 
        tbl_po_detail a 
    LEFT JOIN 
        tbl_po_transaksi_detail b ON a.id_po_detail = b.id_po_detail
    WHERE 
         a.id_forecast = '$kode' 
        AND a.bln_po = '$bln' 
        AND a.thn_po = '$thn'
        AND a.user_created = '$user'
    GROUP BY 
        a.tujuan
) AS c ON a.tujuan = c.tujuan LEFT JOIN (
SELECT 
    c.tujuan,
    COALESCE(SUM(a.qty), 0) AS total_qty_target
FROM 
    tbl_po_detail c
LEFT JOIN tbl_cabang b ON b.kode_cabang = c.daerah
LEFT JOIN tbl_target a ON a.nm_cabang = b.nama_cabang 
    AND a.tujuan = c.tujuan
    AND a.bulan = '$bln_angka'  
    AND a.tahun = '$thn'
WHERE 
    c.user_created = '$user' AND c.id_forecast = '$kode'
GROUP BY 
    c.tujuan) AS d ON a.tujuan = d.tujuan";
$result = $db->query($sql);

$data = [];

if($satuan == 'Dus') {

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $nested = [];
            $nestedSql = "SELECT 
        c.kode_region,
        r.nama_region,  -- Selecting the nama_region from tbl_region
        IFNULL(SUM(a.total_real), 0) AS total_real,
        IFNULL(SUM(b.total_po), 0) AS total_po,
        IFNULL(t.total_qty_target, 0) AS total_qty_target  -- Total quantity from tbl_target
    FROM 
        tbl_cabang c
    LEFT JOIN tbl_region r ON c.kode_region = r.kode_region  -- Joining tbl_region based on kode_region
    LEFT JOIN (
        SELECT 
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
            AND a.tujuan = '$row[tujuan]'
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
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            a.daerah
    ) AS b ON c.kode_cabang = b.daerah
    LEFT JOIN (
        SELECT 
            c.kode_region,  -- Grouping by kode_region to relate it back to tbl_cabang
            SUM(a.qty) AS total_qty_target  -- Total quantity from tbl_target
        FROM 
            tbl_target a, tbl_cabang b, tbl_region c
        WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND
            a.bulan = '$bln_angka'
            AND a.tahun = '$thn'
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            c.kode_region 
    ) AS t ON r.kode_region = t.kode_region 
    WHERE 
        a.daerah IS NOT NULL OR b.daerah IS NOT NULL  -- Ensure only branches related to the specified user_created appear
    GROUP BY 
        r.nama_region  -- Grouping only by nama_region
    ORDER BY 
        r.nama_region ASC";
            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];
                    $detailsSql = "SELECT 
        a.tujuan,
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
            AND a.tujuan = '$row[tujuan]'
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
            AND a.tujuan = '$row[tujuan]'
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
            AND tujuan = '$row[tujuan]'
        GROUP BY 
            nm_cabang
    ) AS t ON c.nama_cabang = t.nm_cabang  -- Adjust if the column name differs
    WHERE 
        c.kode_region = '$nestedRow[kode_region]'
    ORDER BY 
        c.nama_cabang ASC";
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
            $nestedSql = "SELECT 
        c.kode_region,
        r.nama_region,  -- Selecting the nama_region from tbl_region
        IFNULL(SUM(a.total_real), 0) AS total_real,
        IFNULL(SUM(b.total_po), 0) AS total_po,
        IFNULL(t.total_qty_target, 0) AS total_qty_target  -- Total quantity from tbl_target
    FROM 
        tbl_cabang c
    LEFT JOIN tbl_region r ON c.kode_region = r.kode_region  -- Joining tbl_region based on kode_region
    LEFT JOIN (
        SELECT 
            a.daerah,
            SUM(b.total_meter) AS total_real  -- Combined total for both GUDANG and BLK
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
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            a.daerah
    ) AS a ON c.kode_cabang = a.daerah
    LEFT JOIN (
        SELECT 
            a.daerah,
            SUM(b.jml_po_meter) AS total_po  -- Combined total for both GUDANG and BLK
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
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            a.daerah
    ) AS b ON c.kode_cabang = b.daerah
    LEFT JOIN (
        SELECT 
            c.kode_region,  -- Grouping by kode_region to relate it back to tbl_cabang
            SUM(a.qty) AS total_qty_target  -- Total quantity from tbl_target
        FROM 
            tbl_target a, tbl_cabang b, tbl_region c
        WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND
            a.bulan = '$bln_angka'
            AND a.tahun = '$thn'
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            c.kode_region 
    ) AS t ON r.kode_region = t.kode_region 
    WHERE 
        a.daerah IS NOT NULL OR b.daerah IS NOT NULL  -- Ensure only branches related to the specified user_created appear
    GROUP BY 
        r.nama_region  -- Grouping only by nama_region
    ORDER BY 
        r.nama_region ASC";
            $nestedResult = $db->query($nestedSql);

            if ($nestedResult->num_rows > 0) {
                while ($nestedRow = $nestedResult->fetch_assoc()) {
                    $details = [];
                    $detailsSql = "SELECT 
        a.tujuan,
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
            SUM(b.total_meter) AS total_real  -- Combined total for both GUDANG and BLK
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
            AND a.tujuan = '$row[tujuan]'
        GROUP BY 
            a.daerah
    ) AS a ON c.kode_cabang = a.daerah
    LEFT JOIN (
        SELECT 
            a.daerah,
            SUM(b.jml_po_meter) AS total_po  -- Combined total for both GUDANG and BLK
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
            AND a.tujuan = '$row[tujuan]'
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
            AND tujuan = '$row[tujuan]'
        GROUP BY 
            nm_cabang
    ) AS t ON c.nama_cabang = t.nm_cabang  -- Adjust if the column name differs
    WHERE 
        c.kode_region = '$nestedRow[kode_region]'
    ORDER BY 
        c.nama_cabang ASC";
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