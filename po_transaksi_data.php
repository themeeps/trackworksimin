<?php
require_once "config.php";
session_start();

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length'];
$columnIndex        = $_POST['order'][0]['column'];
$columnName         = $_POST['columns'][$columnIndex]['data'];
$columnSortOrder    = $_POST['order'][0]['dir'];
$searchValue        = $_POST['search']['value'];

$id_po_detail = mysqli_real_escape_string($con, $_GET['id']);
$user_created = mysqli_real_escape_string($con, $_GET['usr']);

## Search query
$searchQuery = "";
if($searchValue != ''){
    $searchValue = mysqli_real_escape_string($con, $searchValue);
    $searchQuery = " AND (v.motif LIKE '%$searchValue%' OR v.nopo LIKE '%$searchValue%')";
}

// Ambil periode dari request atau dari data PO
$periode = isset($_GET['periode']) ? $_GET['periode'] : date('Y-m');

$stok_subquery = "
    SELECT 
        motif, 
        warna, 
        ukuran,
        target_kwalitas,
        GROUP_CONCAT(
            CONCAT(REPLACE(plant, 'Plant ', 'P'), ' ', components)
            ORDER BY plant
            SEPARATOR ', '
        ) AS available,
        GROUP_CONCAT(
            tgl_component
            ORDER BY plant
            SEPARATOR ', '
        ) AS tgl_info
    FROM (
        SELECT 
            motif, warna, ukuran, plant, target_kwalitas,
            CONCAT_WS(' & ',
                IF(SUM(prod_qty) > 0, CONCAT('PROD ', SUM(prod_qty)), NULL),
                IF(SUM(stok_qty) > 0, CONCAT('STOK ', SUM(stok_qty)), NULL)
            ) AS components,
            IF(SUM(prod_qty) > 0, 
               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' TGL ',
                      DATE_FORMAT(MIN(tgl_awal), '%d-%m-%Y')
               ), NULL) AS tgl_component
        FROM (
            -- PROD untuk target Exp
            SELECT motif, warna, ukuran, plant, 'Exp' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   tgl_awal,
                   tgl_akhir
            FROM tbl_stok_produksi 
            WHERE ket = 'PROD' 
              AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
            UNION ALL
            -- PROD untuk target Eco
            SELECT motif, warna, ukuran, plant, 'Eco' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   tgl_awal,
                   tgl_akhir
            FROM tbl_stok_produksi 
            WHERE ket = 'PROD'
              AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
            UNION ALL
            -- STOK sesuai kualitas asli
            SELECT motif, warna, ukuran, plant, kwalitas AS target_kwalitas,
                   0 AS prod_qty, qty AS stok_qty,
                   tgl_awal,
                   NULL AS tgl_akhir
            FROM tbl_stok_produksi 
            WHERE ket = 'STOK'
              AND DATE_FORMAT(tgl_awal, '%Y-%m') = '$periode'
        ) AS base
        GROUP BY motif, warna, ukuran, plant, target_kwalitas
        HAVING SUM(prod_qty) + SUM(stok_qty) > 0
    ) AS per_plant
    GROUP BY motif, warna, ukuran, target_kwalitas
";

## Subquery utama PO dengan no_po gabungan
$main_subquery = "
    SELECT a.*, 
           GROUP_CONCAT(DISTINCT b.no_po ORDER BY b.no_po SEPARATOR ' | ') AS nopo
    FROM tbl_po_transaksi a 
    LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
    WHERE a.id_po_detail = '$id_po_detail'
      AND a.user_created = '$user_created'
    GROUP BY a.id_po_transaksi
";

## Total records tanpa filter
$sel = mysqli_query($con, "SELECT COUNT(*) AS jmlData FROM ($main_subquery) AS v");
$records = mysqli_fetch_array($sel);
$totalRecords = $records['jmlData'];

## Total records dengan filter
$sel = mysqli_query($con, "SELECT COUNT(*) AS jmlData FROM ($main_subquery) AS v WHERE 1=1 $searchQuery");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = $records['jmlData'];

## Query utama dengan join ke stok (berdasarkan motif, warna, ukuran, dan kualitas)
$empQuery = "
    SELECT v.*, 
           COALESCE(s.available, '-') AS available,
           s.tgl_info
    FROM ($main_subquery) AS v
    LEFT JOIN ($stok_subquery) AS s 
        ON v.motif = s.motif 
        AND v.warna = s.warna 
        AND v.ukuran = s.ukuran
        AND v.kwalitas = s.target_kwalitas
    WHERE 1=1 $searchQuery
    ORDER BY v.plant, v.ukuran, v.motif ASC
    LIMIT $rowperpage OFFSET $row
";

$empRecords = mysqli_query($con, $empQuery);
if (!$empRecords) {
    echo json_encode(["error" => mysqli_error($con)]);
    exit;
}

$data = array();
$no = $row + 1;
while ($rowData = mysqli_fetch_assoc($empRecords)) {
    // Ambil detail child dari tbl_po_transaksi_detail
    $empQuery2 = mysqli_query($con, "SELECT * FROM tbl_po_transaksi_detail 
        WHERE id_po_detail = '$id_po_detail' 
          AND user_created = '$user_created' 
          AND id_po_transaksi = '".$rowData['id_po_transaksi']."' 
          AND plant = '".$rowData['plant']."' 
        ORDER BY plant, motif ASC");
    
    $datach = array();
    if(mysqli_num_rows($empQuery2) > 0){
        while($row2 = mysqli_fetch_assoc($empQuery2)){
            $data_child = array(
                "motif_child" => $row2['motif'],
                "warna_child" => $row2['warna'],
                "ukuran_child" => $row2['ukuran'],
                "tipe_child" => $row2['tipe'],
                "kwalitas_child" => $rowData['kwalitas'],
                "tgl_po" => $row2['tgl_po'],
                "no_po" => $row2['no_po'],
                "jml_po_child" => $row2['jml_po'],
                "jml_po_meter_child" => $row2['jml_po_meter'],
                "harga_child" => $row2['harga'],
                "ket_child" => $row2['keterangan'],
                "periode_child" => $row2['periode_po'],
                "created_at" => $row2['created_at'],
                "user_created" => $row2['user_created'],
                "userId" => $row2['userId'],
                "id_po" => $row2['id_po'],
                "id_po_detail" => $row2['id_po_detail'],
                "id_po_transaksi" => $row2['id_po_transaksi'],
                "id_po_transaksi_detail" => $row2['id_po_transaksi_detail'],
                "role" => $_SESSION['role']
            );
            $datach[] = $data_child;
        }
    } else {
        $data_child = array(
            "motif_child" => '',
            "warna_child" => '',
            "ukuran_child" => '',
            "tipe_child" => '',
            "jml_po_child" => '',
            "jml_po_meter_child" => '',
            "periode_child" => '',
            "ket_child" => '',
            "created_at" => '',
            "user_created" => '',
            "userId" => '',
            "id_po" => '',
            "id_po_detail" => '',
            "id_po_transaksi" => $rowData['id_po_transaksi'],
            "id_po_transaksi_detail" => '',
            "role" => $_SESSION['role']
        );
        $datach[] = $data_child;
    }

    // Query switching dan total (berdasarkan kualitas PO)
    if($rowData['kwalitas'] == 'Exp') {
        $query_switch = mysqli_query($con, "SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch 
            FROM tbl_po_realisasi a, tbl_po_transaksi b 
            WHERE a.motif='".$rowData['motif']."' 
              AND a.warna='".$rowData['warna']."' 
              AND a.plant='".$rowData['plant']."' 
              AND a.id_po = '".$rowData['id_po']."' 
              AND a.id_po_detail = '".$rowData['id_po_detail']."' 
              AND a.switching = 'Ya' 
              AND b.id_barang='".$rowData['id_barang']."' 
              AND b.kwalitas = 'Exp' 
              AND a.exp != '0' 
              AND a.id_po_detail = b.id_po_detail 
              AND a.motif = b.motif 
              AND a.plant = b.plant 
              AND a.warna = b.warna 
            GROUP BY b.id_barang");
        $data_switch = mysqli_fetch_assoc($query_switch);

        $query_total = mysqli_query($con, "SELECT a.jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(c.tot,'0') AS tot, IFNULL(c.jmlRealMeter,'0') AS jmlRealMeter, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter 
            FROM (
                SELECT jml_forecast AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail 
                FROM tbl_po_transaksi 
                WHERE id_po_transaksi = '".$rowData['id_po_transaksi']."' AND kwalitas = 'Exp' 
                GROUP BY id_po_transaksi
            ) AS a 
            LEFT JOIN (
                SELECT jmlPo, jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail 
                FROM (
                    SELECT SUM(b.jml_po) AS jmlPo, SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi, a.id_po_detail, a.plant, a.motif, a.warna 
                    FROM tbl_po_transaksi a 
                    LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi 
                    WHERE a.id_po_transaksi = '".$rowData['id_po_transaksi']."' AND a.kwalitas = 'Exp' 
                    GROUP BY a.id_po_transaksi
                ) AS v 
                GROUP BY id_po_transaksi
            ) AS b ON a.id_po_transaksi = b.id_po_transaksi 
            LEFT JOIN (
                SELECT SUM(exp) AS tot, SUM(total_meter) AS jmlRealMeter, plant, motif, warna, id_po_detail 
                FROM tbl_po_realisasi 
                WHERE motif='".$rowData['motif']."' 
                  AND warna='".$rowData['warna']."' 
                  AND plant='".$rowData['plant']."' 
                  AND id_po_detail = '$id_po_detail' 
                  AND exp != '0'
            ) AS c ON b.id_po_detail = c.id_po_detail");
    } else {
        $query_switch = mysqli_query($con, "SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch 
            FROM tbl_po_realisasi a, tbl_po_transaksi b 
            WHERE a.motif='".$rowData['motif']."' 
              AND a.warna='".$rowData['warna']."' 
              AND a.plant='".$rowData['plant']."' 
              AND a.id_po = '".$rowData['id_po']."' 
              AND a.id_po_detail = '".$rowData['id_po_detail']."' 
              AND a.switching = 'Ya' 
              AND b.id_barang='".$rowData['id_barang']."' 
              AND b.kwalitas = 'Eco' 
              AND a.eco != '0' 
              AND a.id_po_detail = b.id_po_detail 
              AND a.motif = b.motif 
              AND a.plant = b.plant 
              AND a.warna = b.warna 
            GROUP BY b.id_barang");
        $data_switch = mysqli_fetch_assoc($query_switch);

        $query_total = mysqli_query($con, "SELECT a.jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(c.tot,'0') AS tot, IFNULL(c.jmlRealMeter,'0') AS jmlRealMeter, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter 
            FROM (
                SELECT jml_forecast AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail 
                FROM tbl_po_transaksi 
                WHERE id_po_transaksi = '".$rowData['id_po_transaksi']."' AND kwalitas = 'Eco' 
                GROUP BY id_po_transaksi
            ) AS a 
            LEFT JOIN (
                SELECT jmlPo, jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail 
                FROM (
                    SELECT SUM(b.jml_po) AS jmlPo, SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi, a.id_po_detail, a.plant, a.motif, a.warna 
                    FROM tbl_po_transaksi a 
                    LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi 
                    WHERE a.id_po_transaksi = '".$rowData['id_po_transaksi']."' AND a.kwalitas = 'Eco' 
                    GROUP BY a.id_po_transaksi
                ) AS v 
                GROUP BY id_po_transaksi
            ) AS b ON a.id_po_transaksi = b.id_po_transaksi 
            LEFT JOIN (
                SELECT SUM(eco) AS tot, SUM(total_meter) AS jmlRealMeter, plant, motif, warna, id_po_detail 
                FROM tbl_po_realisasi 
                WHERE motif='".$rowData['motif']."' 
                  AND warna='".$rowData['warna']."' 
                  AND plant='".$rowData['plant']."' 
                  AND id_po_detail = '$id_po_detail' 
                  AND eco != '0'
            ) AS c ON b.id_po_detail = c.id_po_detail");
    }
    $data_total = mysqli_fetch_assoc($query_total);

    // PASTIKAN DATA DIAMBIL DENGAN BENAR
    $status_barang = isset($rowData['status_barang']) ? (string)$rowData['status_barang'] : 'Ready';
    $keterangan_status = isset($rowData['keterangan_status']) ? (string)$rowData['keterangan_status'] : '';

    $data[] = array(
        "no" => $no++,
        "plant" => $rowData['plant'],
        "motif" => $rowData['motif'],
        "kwalitas" => $rowData['kwalitas'],
        "warna" => $rowData['warna'],
        "ukuran" => $rowData['ukuran'],
        "tipe" => $rowData['tipe'],
        "status_barang" => $status_barang,
        "keterangan_status" => $keterangan_status,
        "po" => $data_total['jmlPo'],
        "po_meter" => $data_total['jmlPoMeter'],
        "realisasi" => $data_total['tot'],
        "realisasi_meter" => $data_total['jmlRealMeter'],
        "outstanding" => $data_total['jmlPo'] - $data_total['tot'],
        "switching" => isset($data_switch['switch']) ? str_replace(',', '<br/>', $data_switch['switch']) : '',
        "id_po" => $rowData['id_po'],
        "id_po_detail" => $rowData['id_po_detail'],
        "id_po_transaksi" => $rowData['id_po_transaksi'],
        "nopo" => $rowData['nopo'],
        "available" => $rowData['available'],
        "tgl_info" => $rowData['tgl_info'],
        "childed" => $datach,
        "role" => $_SESSION['role']
    );
}

$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);
?>