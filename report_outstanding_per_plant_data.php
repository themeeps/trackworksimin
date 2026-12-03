<?php
require_once "config.php";

## Read value
$draw               = $_POST['draw'];
$row                = $_POST['start'];
$rowperpage         = $_POST['length']; // Rows display per page
$columnIndex        = $_POST['order'][0]['column']; // Column index
$columnName         = $_POST['columns'][$columnIndex]['data']; // Column name
$columnSortOrder    = $_POST['order'][0]['dir']; // asc or desc
$searchValue        = $_POST['search']['value']; // Search value

$satuan         = $_POST['satuan'];

if($satuan == 'Dus') {
    // $sql_satuan = 'SUM(jml_po) AS jml_po, total, SUM(jml_po)-total AS outstanding';
    // $sql_satuan2 = 'IFNULL(a.jml_po, 0) AS jml_po, IFNULL(SUM(b.total), 0) AS total';
    $sql_satuan = 'jml_po, total, jml_po-total AS outstanding';
    $sql_satuan2 = 'IFNULL(a.jml_po, 0) AS jml_po, IFNULL(b.total, 0) AS total';
} else {
    // $sql_satuan = 'SUM(jml_po) AS jml_po, total, SUM(jml_po)-total AS outstanding';
    // $sql_satuan2 = 'IFNULL(a.jml_po_meter, 0) AS jml_po, IFNULL(SUM(b.total_meter), 0) AS total';
    $sql_satuan = 'jml_po, total, jml_po-total AS outstanding';
    $sql_satuan2 = 'IFNULL(a.jml_po_meter, 0) AS jml_po, IFNULL(b.total_meter, 0) AS total';
}

## Search 
$searchQuery = " ";
if($searchValue != ''){
    $searchQuery = " and motif like '%".$searchValue."%'";
}

## Total number of records without filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_detail) AS jmlData FROM tbl_po_transaksi WHERE id_po_detail = '".$_GET['id']."' AND user_created = '".$_GET['usr']."' ORDER BY plant, motif ASC");
$records = mysqli_fetch_array($sel);
$totalRecords = 1;

## Total number of records with filtering
$sel = mysqli_query($con,"SELECT COUNT(id_po_detail) AS jmlData FROM tbl_po_transaksi WHERE id_po_detail = '".$_GET['id']."' AND user_created = '".$_GET['usr']."' ".$searchQuery." ORDER BY plant, motif ASC");
$records = mysqli_fetch_array($sel);
$totalRecordwithFilter = 1;

## Fetch records
$empQuery = "WITH plant_reference AS (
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
    tp.id_po_detail = '".$_GET['id']."'
AND 
    tp.user_created = '".$_GET['usr']."'
GROUP BY 
    pr.plant
ORDER BY 
    pr.plant LIMIT ".$rowperpage." OFFSET ".$row."";
$empRecords = mysqli_query($con, $empQuery);

##Hitung Total

$data = array();
$data_child = array();
$no = $row+1;
while ($row = mysqli_fetch_array($empRecords)) {

//     $empQuery2 = mysqli_query($con, "SELECT 
//     plant, 
//     ukuran, 
//     motif, 
//     warna, 
//     kwalitas,
//     IFNULL(GROUP_CONCAT(no_po SEPARATOR ' | '),'-') AS no_po_list, -- Menggabungkan semua nilai no_po
//     $sql_satuan
// FROM (
//     SELECT  
//         a.plant_group AS plant, 
//         a.ukuran, 
//         a.motif, 
//         a.warna, 
//         a.kwalitas,
//         a.no_po,
//         $sql_satuan2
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
//         FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b ON a.id_po_transaksi = b.id_po_transaksi
//         WHERE a.id_po_detail = '$_GET[id]' 
//             AND a.user_created = '$_GET[usr]'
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
//         WHERE id_po_detail = '$_GET[id]' 
//             AND user_created = '$_GET[usr]'
//     ) AS b 
//     ON a.id_barang = b.id_barang AND a.kwalitas = b.kwalitas AND a.plant_group = b.plant_group WHERE a.plant_group = '$row[plant]'
//     GROUP BY a.plant_group, a.ukuran, a.motif, a.warna, a.kwalitas
// ) AS v 
// GROUP BY plant, ukuran, motif, warna, kwalitas");

$empQuery2 = mysqli_query($con, "SELECT 
    plant, 
    ukuran, 
    motif, 
    warna, 
    kwalitas,
    no_po_list, -- Menggabungkan semua nilai no_po
    $sql_satuan
FROM (
    SELECT  
        a.plant_group AS plant, 
        a.ukuran, 
        a.motif, 
        a.warna, 
        a.kwalitas,
        a.no_po_list,
        $sql_satuan2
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
        WHERE a.id_po_detail = '$_GET[id]' 
        AND a.user_created = '$_GET[usr]'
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
        WHERE id_po_detail = '$_GET[id]' 
        AND user_created = '$_GET[usr]'
        GROUP BY plant, motif, kwalitas, warna
    ) AS b 
    ON a.id_barang = b.id_barang AND a.kwalitas = b.kwalitas AND a.plant_group = b.plant_group WHERE a.plant_group = '$row[plant]'
    GROUP BY a.plant_group, a.ukuran, a.motif, a.warna, a.kwalitas
) AS v 
GROUP BY plant, ukuran, motif, warna, kwalitas");
    
    if(mysqli_num_rows($empQuery2) > 0){
        while($row2 = mysqli_fetch_array($empQuery2)){

            $data_child = array(
                "motif_child"=>$row2['motif'],
                "warna_child"=>$row2['warna'],
                "ukuran_child"=>$row2['ukuran'],
                "tipe_child"=>$row2['tipe'],
                "kwalitas_child"=>$row2['kwalitas'],
                "no_po"=>$row2['no_po'],
                "jml_po_child"=>$row2['jml_po'],
                "total_child"=>$row2['total'],
                "outstanding_child"=>$row2['outstanding'],
                "no_po_child"=>$row2['no_po_list'],
                "created_at"=>$row2['created_at'],
                "user_created"=>$row2['user_created'],
                "userId"=>$row2['userId'],
                "id_po"=>$row2['id_po'],
                "id_po_detail"=>$row2['id_po_detail'],
                "id_po_transaksi"=>$row2['id_po_transaksi'],
                "id_po_transaksi_detail"=>$row2['id_po_transaksi_detail'],
                "role"=>$_SESSION['role']
            );

            $datach[] = $data_child;
        }
    }

    if($row['kwalitas'] == 'Exp') {

        $query_switch = mysqli_query($con,"SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
        WHERE a.motif='".$row['motif']."' AND a.warna='".$row['warna']."' AND a.plant='".$row['plant']."' AND a.id_po = '".$row['id_po']."' AND a.id_po_detail = '".$row['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$row['id_barang']."' AND b.kwalitas = 'Exp' AND a.exp != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang");
        $data_switch = mysqli_fetch_array($query_switch);

        $query_total = mysqli_query($con,"SELECT a.jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(c.tot,'0') AS tot, IFNULL(c.jmlRealMeter,'0') AS jmlRealMeter, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter FROM (
        SELECT jml_forecast AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
        WHERE id_po_transaksi = '".$row['id_po_transaksi']."' AND kwalitas = 'Exp' GROUP BY id_po_transaksi
        ) AS a LEFT JOIN (SELECT jmlPo, jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT SUM(b.jml_po) AS jmlPo, SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
        AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
        ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_transaksi = '".$row['id_po_transaksi']."' AND a.kwalitas = 'Exp'
        GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_transaksi
        ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
        SELECT SUM(exp) AS tot,SUM(total_meter) AS jmlRealMeter,plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
        WHERE motif='".$row['motif']."' AND warna='".$row['warna']."' AND plant='".$row['plant']."' AND id_po_detail = '".$_GET['id']."'
        ) AS c ON b.id_po_detail = c.id_po_detail");
    } else {

        $query_switch = mysqli_query($con,"SELECT DISTINCT b.motif, a.switching, GROUP_CONCAT(DISTINCT a.ket_switching) AS switch FROM tbl_po_realisasi a, tbl_po_transaksi b 
        WHERE a.motif='".$row['motif']."' AND a.warna='".$row['warna']."' AND a.plant='".$row['plant']."' AND a.id_po = '".$row['id_po']."' AND a.id_po_detail = '".$row['id_po_detail']."' AND a.switching = 'Ya' AND b.id_barang='".$row['id_barang']."' AND b.kwalitas = 'Eco' AND a.eco != '0' AND a.id_po_detail = b.id_po_detail AND a.motif = b.motif AND a.plant = b.plant AND a.warna = b.warna GROUP BY b.id_barang");
        $data_switch = mysqli_fetch_array($query_switch);

        $query_total = mysqli_query($con,"SELECT a.jmlForecast, IFNULL(b.jmlPo,'0') AS jmlPo, IFNULL(c.tot,'0') AS tot, IFNULL(c.jmlRealMeter,'0') AS jmlRealMeter, IFNULL(b.jmlPoMeter,'0') AS jmlPoMeter FROM (
        SELECT jml_forecast AS jmlForecast, id_po_transaksi,plant,motif,warna,id_po_detail FROM tbl_po_transaksi 
        WHERE id_po_transaksi = '".$row['id_po_transaksi']."' AND kwalitas = 'Eco' GROUP BY id_po_transaksi
        ) AS a LEFT JOIN (SELECT jmlPo, jmlPoMeter, id_po_transaksi,plant,motif,warna,id_po_detail FROM(SELECT SUM(b.jml_po) AS jmlPo, SUM(b.jml_po_meter) AS jmlPoMeter, a.id_po_transaksi,a.id_po_detail,IFNULL(b.id_po_transaksi_detail,'0') 
        AS transdet,a.plant,a.motif,a.warna FROM tbl_po_transaksi a LEFT JOIN tbl_po_transaksi_detail b 
        ON a.id_po_transaksi = b.id_po_transaksi WHERE a.id_po_transaksi = '".$row['id_po_transaksi']."' AND a.kwalitas = 'Eco'
        GROUP BY a.id_po_transaksi) AS v WHERE 1=1 GROUP BY id_po_transaksi
        ) AS b ON a.id_po_transaksi = b.id_po_transaksi LEFT JOIN (
        SELECT SUM(eco) AS tot, SUM(total_meter) AS jmlRealMeter,plant,motif,warna,id_po_detail FROM tbl_po_realisasi 
        WHERE motif='".$row['motif']."' AND warna='".$row['warna']."' AND plant='".$row['plant']."' AND id_po_detail = '".$_GET['id']."'
        ) AS c ON b.id_po_detail = c.id_po_detail");
    }
    $data_total = mysqli_fetch_array($query_total);

    $data[] = array(
        "no"=>$no++,
        "plant"=>$row['plant'],
        "total"=>$row['total_transaksi'],
        "id_po"=>$row['id_po'],
        "id_po_detail"=>$row['id_po_detail'],
        "id_po_transaksi"=>$row['id_po_transaksi'],
        "childed" => $datach,
        "role" => $_SESSION['role']
    );

    unset($datach);
}

## Response
$response = array(
    "draw" => intval($draw),
    "iTotalRecords" => $totalRecords,
    "iTotalDisplayRecords" => $totalRecordwithFilter,
    "aaData" => $data
);

echo json_encode($response);

?>