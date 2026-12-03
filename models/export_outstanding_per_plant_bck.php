<?php
require_once "../config.php";
require_once "../fungsi.php";
require_once "../Classes/PHPExcel.php";

error_reporting(0);
ini_set('display_errors', 0);
set_time_limit(0);
ini_set('memory_limit', '512M');

// Bersihkan buffer
while (ob_get_level()) ob_end_clean();
ob_start();

// Fungsi sanitasi judul sheet (max 31 karakter, hapus karakter ilegal)
function sanitizeSheetTitle($title) {
    $title = str_replace(['\\', '/', '?', '*', '[', ']'], '', $title);
    return substr(trim($title), 0, 31);
}

function buildPlantFilter($plant_array, $con) {
    if (empty($plant_array) || in_array('all', $plant_array)) return '';
    $conditions = [];
    foreach ($plant_array as $p) {
        $p = mysqli_real_escape_string($con, $p);
        $conditions[] = "plant = '$p'";
    }
    return "AND (" . implode(" OR ", $conditions) . ")";
}

// Function untuk mendapatkan plant filter untuk subquery (tanpa AND)
function getPlantFilterCondition($plant_array, $con) {
    if (empty($plant_array) || in_array('all', $plant_array)) return '';
    $conditions = [];
    foreach ($plant_array as $p) {
        $p = mysqli_real_escape_string($con, $p);
        $conditions[] = "plant = '$p'";
    }
    return "(" . implode(" OR ", $conditions) . ")";
}

// Ambil semua filter dari POST
$plant_json = isset($_POST['plant']) ? $_POST['plant'] : '';
$region_json = isset($_POST['region']) ? $_POST['region'] : '';
$daerah_json = isset($_POST['daerah']) ? $_POST['daerah'] : '';
$user_json = isset($_POST['user_created']) ? $_POST['user_created'] : '';
$tujuan  = isset($_POST['tujuan'])  ? mysqli_real_escape_string($con, $_POST['tujuan'])  : 'all';
$filter  = isset($_POST['filter'])  ? mysqli_real_escape_string($con, $_POST['filter'])  : 'more0';
$bulan   = isset($_POST['bulan'])   ? mysqli_real_escape_string($con, $_POST['bulan'])   : '';
$tahun   = isset($_POST['tahun'])   ? mysqli_real_escape_string($con, $_POST['tahun'])   : '';
// $user_created = isset($_POST['user_created']) ? mysqli_real_escape_string($con, $_POST['user_created']) : '';

$bln_angka = bulanKeAngka($bulan);
if (empty($bln_angka)) {
    ob_clean();
    die("Bulan tidak valid");
}

$plant_array = json_decode($plant_json, true);
$region_array = json_decode($region_json, true);
$daerah_array = json_decode($daerah_json, true);
// if (empty($daerah_array) || !is_array($daerah_array)) {
//     ob_clean();
//     die("Daerah wajib dipilih");
// }
$user_array = json_decode($user_json, true);

$is_all_plant = (is_array($plant_array) && in_array('all', $plant_array)) || empty($plant_array) || $plant_array === 'all';
$is_all_user = (is_array($user_array) && in_array('all', $user_array)) || empty($user_array) || $user_array === 'all';
$is_all_daerah = (is_array($daerah_array) && in_array('all', $daerah_array)) || empty($daerah_array) || $daerah_array === 'all';
$is_all_region = (is_array($region_array) && in_array('all', $region_array)) || empty($region_array) || $region_array === 'all';
// $is_all_daerah = in_array('all', $daerah_array);

$fltr_tujuan = ($tujuan != "all") ? "AND a.tujuan = '".$tujuan."'" : "";

// Build plant filter untuk main query
$fltr_plant = "";
if (!$is_all_plant && is_array($plant_array) && count($plant_array) > 0) {
    $fltr_plant = buildPlantFilter($plant_array, $con);
}

// Build plant filter untuk subqueries
$subquery_plant_filter = "";
if (!$is_all_plant && is_array($plant_array) && count($plant_array) > 0) {
    $subquery_plant_filter = "AND " . getPlantFilterCondition($plant_array, $con);
}

$fltr = "";
if ($filter == "all") {
    $fltr .= "";
} elseif ($filter === "less0") {
    $fltr .= "WHERE outstanding < 0";
} elseif ($filter === "more0") {
    $fltr .= "WHERE outstanding > 0";
} elseif ($filter === "more00") {
    $fltr .= "WHERE outstanding >= 0";
} elseif ($filter === "less100") {
    $fltr .= "WHERE outstanding <= 100";
} elseif ($filter === "more95") {
    $fltr .= "WHERE outstanding > 95";
} elseif ($filter === "more40") {
    $fltr .= "WHERE outstanding >= 40";
} elseif ($filter === "more100") {
    $fltr .= "WHERE outstanding > 100";
} elseif ($filter === "equal0") {
    $fltr .= "WHERE outstanding = 0";
} else {
    $fltr = "";
}


// Filter untuk All Customer
$fltr_tujuan_all = ($tujuan != "all") ? "AND a.tujuan = '".$tujuan."'" : "";

$fltr_plant_all = "";
if (!$is_all_plant && is_array($plant_array) && count($plant_array) > 0) {
    $fltr_plant_all = "AND b.plant IN ('" . implode("','", $plant_array) . "')";
}

$fltr_region_all = "";
if (!$is_all_region && is_array($region_array) && count($region_array) > 0) {
    $fltr_region_all = "AND d.kode_region IN ('" . implode("','", $region_array) . "')";
}

$fltr_daerah_all = "";
if (!$is_all_daerah && is_array($daerah_array) && count($daerah_array) > 0) {
    $fltr_daerah_all = "AND a.daerah IN ('" . implode("','", $daerah_array) . "')";
}

$fltr_user_all = "";
$fltr_user_all_2 = "";
if (!$is_all_user && is_array($user_array) && count($user_array) > 0) {
    $fltr_user_all = "AND a.user_created IN ('" . implode("','", $user_array) . "')";
    $fltr_user_all_2 = "AND user_created IN ('" . implode("','", $user_array) . "')";
}

$fltr_os_all = "";
if ($filter == "all") {
    $fltr_os_all .= "";
} elseif ($filter === "less0") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) < 0";
} elseif ($filter === "more0") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) > 0";
} elseif ($filter === "more00") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) >= 0";
} elseif ($filter === "less100") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) <= 100";
} elseif ($filter === "more95") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) > 95";
} elseif ($filter === "more40") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) >= 40";
} elseif ($filter === "more100") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) > 100";
} elseif ($filter === "equal0") {
    $fltr_os_all .= "WHERE (po.po - IFNULL(realisasi.realisasi,0)) = 0";
} else {
    $fltr_os_all = "";
}

$stok_subquery = "SELECT 
        motif, 
        warna, 
        ukuran,
        target_kwalitas,
        GROUP_CONCAT(stok_component ORDER BY plant SEPARATOR ' | ') AS available,
        GROUP_CONCAT(prod_component ORDER BY plant SEPARATOR ' | ') AS tgl_info
    FROM (
        SELECT 
            motif, warna, ukuran, plant, target_kwalitas,
            IF(SUM(stok_qty) > 0, 
               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' STOK ', CAST(SUM(stok_qty) AS CHAR)),
               NULL) AS stok_component,
            IF(SUM(prod_qty) > 0,
               CONCAT(REPLACE(plant, 'Plant ', 'P'), ' PROD ', CAST(SUM(prod_qty) AS CHAR), ' TGL ',
                      CASE 
                          WHEN MIN(prod_tgl_awal_day) = MAX(prod_tgl_akhir_day) 
                          THEN CAST(MIN(prod_tgl_awal_day) AS CHAR)
                          ELSE CONCAT(CAST(MIN(prod_tgl_awal_day) AS CHAR), '-', CAST(MAX(prod_tgl_akhir_day) AS CHAR))
                      END),
               NULL) AS prod_component
        FROM (
            SELECT motif, warna, ukuran, plant, 'Exp' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   DAY(tgl_awal) AS prod_tgl_awal_day, DAY(tgl_akhir) AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'PROD' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
            UNION ALL
            SELECT motif, warna, ukuran, plant, 'Eco' AS target_kwalitas,
                   qty AS prod_qty, 0 AS stok_qty,
                   DAY(tgl_awal) AS prod_tgl_awal_day, DAY(tgl_akhir) AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'PROD' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
            UNION ALL
            SELECT motif, warna, ukuran, plant, kwalitas AS target_kwalitas,
                   0 AS prod_qty, qty AS stok_qty,
                   NULL AS prod_tgl_awal_day, NULL AS prod_tgl_akhir_day
            FROM tbl_stok_produksi WHERE ket = 'STOK' AND MONTH(tgl_awal) = '$bln_angka' AND YEAR(tgl_awal) = '$tahun'
        ) base
        WHERE 1=1 $subquery_plant_filter
        GROUP BY motif, warna, ukuran, plant, target_kwalitas
        HAVING SUM(prod_qty) + SUM(stok_qty) > 0
    ) per_plant
    GROUP BY motif, warna, ukuran, target_kwalitas";

$objPHPExcel = new PHPExcel();
$objPHPExcel->removeSheetByIndex(0);
// $sheetIndex = 0;

$styleHeaderAll = array(
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER
    ),
    'fill' => array(
        'type'  => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb' => 'f7d21c')
    ),
    'font' => array(
        'bold' => true,
        'size' => 10,
        'name' => 'Arial'
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN
        )
    )
);

$styleBodyAll = array(
    'alignment' => array(
        'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER
    ),
    'font' => array(
        'size' => 10,
        'name' => 'Arial'
    ),
    'borders' => array(
        'allborders' => array(
            'style' => PHPExcel_Style_Border::BORDER_THIN
        )
    )
);

$styleTitleAll = array(
    'font' => array(
        'bold' => true,
        'size' => 14,
        'name' => 'Arial'
    )
);

$styleCustomer = array(
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb'=>'D9EAF7')
    ),
    'font' => array(
        'bold'=>true,
        'size'=>11
    ),
    'borders'=>array(
        'allborders'=>array(
            'style'=>PHPExcel_Style_Border::BORDER_THIN
        )
    )
);

$styleTotal = array(
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb'=>'0C7C49')
    ),
    'font' => array(
        'bold'=>true,
        'color'=>array('rgb'=>'FFFFFF')
    ),
    'alignment'=>array(
        'horizontal'=>PHPExcel_Style_Alignment::HORIZONTAL_CENTER
    ),
    'borders'=>array(
        'allborders'=>array(
            'style'=>PHPExcel_Style_Border::BORDER_THIN
        )
    )
);

$styleTotalAllPlant = array(
    'alignment' => array(
        'horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER,
        'vertical'   => PHPExcel_Style_Alignment::VERTICAL_CENTER
    ),
    'fill' => array(
        'type' => PHPExcel_Style_Fill::FILL_SOLID,
        'color' => array('rgb'=>'FF9900')
    ),
    'font' => array(
        'bold'=>true,
        'size'  => 14,
        'color' => array('rgb'=>'000000')
    ),
    'borders'=>array(
        'allborders'=>array(
            'style'=>PHPExcel_Style_Border::BORDER_THIN
        )
    )
);

// $sheet = $objPHPExcel->setActiveSheetIndex(0);
// $sheet->setTitle('ALL CUSTOMER');

$objWorkSheet = new PHPExcel_Worksheet($objPHPExcel, 'ALL CUSTOMER');
$objPHPExcel->addSheet($objWorkSheet,0);
$objPHPExcel->setActiveSheetIndex(0);
$sheet = $objPHPExcel->getActiveSheet();

$sheet->setCellValue('A1', 'OUTSTANDING ALL CUSTOMER');
$sheet->setCellValue('A3', 'Periode : '.$bulan.' '.$tahun);
$sheet->setCellValue('A4', 'User : '.ucwords(strtolower(implode(", ", $user_array))));

$sheet->mergeCells('A1:J1');
$sheet->mergeCells('A3:J3');
$sheet->mergeCells('A4:J4');

$sheet->getStyle('A1')->applyFromArray($styleTitleAll);
$sheet->getStyle('A3:A4')->getFont()->setBold(true);

// $sqAll = mysqli_query($con, "SELECT po.id_po_detail, po.plant, po.daerah, po.nama_cabang, po.nama_customer, po.ukuran, po.motif, po.warna, po.kwalitas, po.po, IFNULL(realisasi.realisasi,0) AS realisasi, po.po - IFNULL(realisasi.realisasi,0) AS outstanding, po.no_po_list FROM (
//     SELECT a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, CASE WHEN a.nama_customer = 'GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END AS nama_customer, a.`daerah`, b.`ukuran`, b.`motif`, b.`warna`, e.kwalitas, IFNULL(GROUP_CONCAT(DISTINCT b.no_po SEPARATOR ' | '),'-') AS no_po_list, SUM(b.`jml_po`) AS po
//     FROM `tbl_po_detail` a
//     JOIN tbl_po_transaksi_detail b ON a.`id_po_detail` = b.`id_po_detail`
//     JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang`
//     JOIN tbl_region d ON c.`kode_region` = d.`kode_region`
//     JOIN tbl_po_transaksi e ON b.id_po_transaksi = e.id_po_transaksi
//     WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr_user_all $fltr_tujuan_all $fltr_daerah_all $fltr_plant_all
//     GROUP BY a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, a.`daerah`, c.`nama_cabang`, CASE WHEN a.nama_customer='GUDANG' THEN CONCAT(a.nama_customer,' - ',c.nama_cabang) ELSE a.nama_customer END, b.`ukuran`, b.`motif`, b.`warna`
//     ORDER BY a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, a.`nama_customer`, b.`motif` ASC
// ) po LEFT JOIN (
//     SELECT a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, CASE WHEN a.nama_customer = 'GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END AS nama_customer, a.`daerah`, b.`ukuran`, b.`motif`, b.`warna`, SUM(b.`total`) AS realisasi
//     FROM `tbl_po_detail` a
//     JOIN tbl_po_realisasi b ON a.`id_po_detail` = b.`id_po_detail`
//     JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang`
//     JOIN tbl_region d ON c.`kode_region` = d.`kode_region`
//     WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun' $fltr_user_all $fltr_tujuan_all $fltr_daerah_all $fltr_plant_all
//     GROUP BY a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, a.`daerah`, c.`nama_cabang`, CASE WHEN a.nama_customer='GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END, b.`ukuran`, b.`motif`, b.`warna`
//     ORDER BY a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, a.`nama_customer`, b.`motif` ASC
// ) realisasi ON  po.id_po_detail = realisasi.id_po_detail
// AND po.tujuan = realisasi.tujuan
// AND po.plant = realisasi.plant
// AND po.nama_region = realisasi.nama_region
// AND po.daerah = realisasi.daerah
// AND po.nama_cabang = realisasi.nama_cabang
// AND po.nama_customer = realisasi.nama_customer
// AND po.ukuran = realisasi.ukuran
// AND po.motif = realisasi.motif
// AND po.warna = realisasi.warna
// $fltr_os_all
// ORDER BY po.plant, po.daerah, po.nama_customer, po.ukuran, po.motif, po.warna ASC");

$sqAll = mysqli_query($con, "SELECT po.id_po_detail, po.plant, po.daerah, po.nama_cabang, po.nama_customer, po.ukuran, po.motif, po.warna, po.kwalitas, po.po, IFNULL(realisasi.realisasi,0) AS realisasi, po.po - IFNULL(realisasi.realisasi,0) AS outstanding, po.no_po_list, po.tgl_po, stok.available, stok.tgl_info, realisasi.tgl_realisasi_list FROM (
	SELECT a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, CASE WHEN a.nama_customer = 'GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END AS nama_customer, a.`daerah`, b.`ukuran`, b.`motif`, b.`warna`, e.kwalitas, IFNULL(GROUP_CONCAT(DISTINCT b.no_po SEPARATOR ' | '),'-') AS no_po_list, SUM(b.`jml_po`) AS po, b.tgl_po
	FROM `tbl_po_detail` a
	JOIN tbl_po_transaksi_detail b ON a.`id_po_detail` = b.`id_po_detail`
	JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang`
	JOIN tbl_region d ON c.`kode_region` = d.`kode_region`
	JOIN tbl_po_transaksi e ON b.id_po_transaksi = e.id_po_transaksi
	WHERE a.bln_po = '$bulan' 
	AND a.thn_po = '$tahun' 
	$fltr_user_all 
	$fltr_tujuan_all 
	$fltr_daerah_all 
	$fltr_plant_all
	$fltr_region_all
	GROUP BY a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, a.`daerah`, c.`nama_cabang`, CASE WHEN a.nama_customer='GUDANG' THEN CONCAT(a.nama_customer,' - ',c.nama_cabang) ELSE a.nama_customer END, b.`ukuran`, b.`motif`, b.`warna`
	ORDER BY a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, a.`nama_customer`, b.`motif` ASC
) po LEFT JOIN (
	SELECT a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, CASE WHEN a.nama_customer = 'GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END AS nama_customer, a.`daerah`, b.`ukuran`, b.`motif`, b.`warna`, SUM(b.`total`) AS realisasi, GROUP_CONCAT(DISTINCT CONCAT('TGL ', DAY(tgl_realisasi)) ORDER BY tgl_realisasi SEPARATOR ' | ') AS tgl_realisasi_list
	FROM `tbl_po_detail` a
	JOIN tbl_po_realisasi b ON a.`id_po_detail` = b.`id_po_detail`
	JOIN tbl_cabang c ON a.`daerah` = c.`kode_cabang`
	JOIN tbl_region d ON c.`kode_region` = d.`kode_region`
	WHERE a.bln_po = '$bulan' 
	AND a.thn_po = '$tahun' 
	$fltr_user_all 
	$fltr_tujuan_all 
	$fltr_daerah_all 
	$fltr_plant_all
	$fltr_region_all
	GROUP BY a.`id_po_detail`, a.`tujuan`, b.`plant`, d.`nama_region`, a.`daerah`, c.`nama_cabang`, CASE WHEN a.nama_customer='GUDANG' THEN CONCAT(a.nama_customer,' - ',UPPER(c.nama_cabang)) ELSE a.nama_customer END, b.`ukuran`, b.`motif`, b.`warna`
	ORDER BY a.`tujuan`, b.`plant`, d.`nama_region`, c.`nama_cabang`, a.`nama_customer`, b.`motif` ASC
) realisasi ON  po.id_po_detail = realisasi.id_po_detail
AND po.tujuan = realisasi.tujuan
AND po.plant = realisasi.plant
AND po.nama_region = realisasi.nama_region
AND po.daerah = realisasi.daerah
AND po.nama_cabang = realisasi.nama_cabang
AND po.nama_customer = realisasi.nama_customer
AND po.ukuran = realisasi.ukuran
AND po.motif = realisasi.motif
AND po.warna = realisasi.warna LEFT JOIN (
	$stok_subquery
) stok ON po.motif = stok.motif
AND po.warna = stok.warna
AND po.ukuran = stok.ukuran
AND po.kwalitas = stok.target_kwalitas
$fltr_os_all
ORDER BY po.plant, po.daerah, po.nama_customer, po.ukuran, po.motif, po.warna ASC");

$row = 6;

// Atur lebar kolom - TAMBAH KOLOM O dan P untuk STATUS dan KET STATUS
$sheet->getColumnDimension('A')->setWidth(9); // Daerah
$sheet->getColumnDimension('B')->setWidth(14); // Customer
$sheet->getColumnDimension('C')->setWidth(13); // Ukuran
$sheet->getColumnDimension('D')->setWidth(10); // Motif
$sheet->getColumnDimension('E')->setWidth(9); // Warna
$sheet->getColumnDimension('F')->setWidth(6); // Kwalitas
$sheet->getColumnDimension('G')->setWidth(7); // PO
$sheet->getColumnDimension('H')->setWidth(7); // Real
$sheet->getColumnDimension('I')->setWidth(7); // OS
$sheet->getColumnDimension('J')->setWidth(17); // TANGGAL PO
$sheet->getColumnDimension('K')->setWidth(17); // No PO
$sheet->getColumnDimension('L')->setWidth(17); // Available
$sheet->getColumnDimension('M')->setWidth(17); // Produksi
$sheet->getColumnDimension('N')->setWidth(17); // Tanggal Kirim
$sheet->getColumnDimension('O')->setWidth(15); // STATUS BARANG
$sheet->getColumnDimension('P')->setWidth(25); // KETERANGAN STATUS

$currentPlant = '';

$totalPO = 0;
$totalReal = 0;
$totalOS = 0;

$grandTotalPO = 0;
$grandTotalReal = 0;
$grandTotalOS = 0;

$currentCustomer = '';

$totalCustomerPO   = 0;
$totalCustomerReal = 0;
$totalCustomerOS   = 0;

while($d = mysqli_fetch_assoc($sqAll))
{
    if($currentPlant != $d['plant'])
    {
        // kalau bukan plant pertama, tampilkan total plant sebelumnya
        if($currentPlant != '')
        {
            if($currentCustomer != ''){
                $sheet->getStyle("A{$row}:P{$row}")
                    ->applyFromArray($styleCustomer);

                $sheet->mergeCells("A{$row}:F{$row}");
                $sheet->setCellValue("A{$row}", $currentCustomer);

                $sheet->getStyle("A{$row}")
                ->getAlignment()
                ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

                $sheet->setCellValue("G{$row}", $totalCustomerPO);
                $sheet->setCellValue("H{$row}", $totalCustomerReal);
                $sheet->setCellValue("I{$row}", $totalCustomerOS);

                $sheet->getStyle("G{$row}:I{$row}")
                ->getNumberFormat()
                ->setFormatCode('#,##0');

                $row++;
            }

           $sheet->getStyle("A{$row}:P{$row}")
                ->applyFromArray($styleTotal);

            $sheet->mergeCells("A{$row}:F{$row}");
            $sheet->setCellValue("A{$row}", "TOTAL ".$currentPlant);

            $sheet->setCellValue("G{$row}", $totalPO);
            $sheet->setCellValue("H{$row}", $totalReal);
            $sheet->setCellValue("I{$row}", $totalOS);

            $sheet->getStyle("G{$row}:I{$row}")
            ->getNumberFormat()
            ->setFormatCode('#,##0');

            $row += 3;
        }

        // reset total
        $totalPO = 0;
        $totalReal = 0;
        $totalOS = 0;

        // reset customer saat ganti plant
        $currentCustomer = '';
        $totalCustomerPO = 0;
        $totalCustomerReal = 0;
        $totalCustomerOS = 0;

        $currentPlant = $d['plant'];

        // tampilkan judul plant
        $sheet->mergeCells("A{$row}:J{$row}");
        $sheet->setCellValue("A{$row}", $currentPlant);

        $sheet->getStyle("A{$row}:J{$row}")
        ->getFont()
        ->setBold(true);

        $row++;

        // HEADER - TAMBAH STATUS dan KET STATUS
        $sheet->setCellValue("A{$row}","DAERAH");
        $sheet->setCellValue("B{$row}","CUSTOMER");
        $sheet->setCellValue("C{$row}","UKURAN");
        $sheet->setCellValue("D{$row}","MOTIF");
        $sheet->setCellValue("E{$row}","WARNA");
        $sheet->setCellValue("F{$row}","QLTY");
        $sheet->setCellValue("G{$row}","PO");
        $sheet->setCellValue("H{$row}","REAL");
        $sheet->setCellValue("I{$row}","OS");
        $sheet->setCellValue("J{$row}","TGL PO");
        $sheet->setCellValue("K{$row}","NO PO");
        $sheet->setCellValue("L{$row}","AVAILABLE");
        $sheet->setCellValue("M{$row}","PRODUKSI");
        $sheet->setCellValue("N{$row}","TGL KIRIM");
        $sheet->setCellValue("O{$row}","STATUS");
        $sheet->setCellValue("P{$row}","KET STATUS");

        $sheet->getStyle("A{$row}:P{$row}")
            ->applyFromArray($styleHeaderAll);

        $row++;
    }

    if ($currentCustomer != '' && $currentCustomer != $d['nama_customer']) {

        $sheet->getStyle("A{$row}:P{$row}")
            ->applyFromArray($styleCustomer);

        $sheet->mergeCells("A{$row}:F{$row}");
        $sheet->setCellValue("A{$row}", $currentCustomer);

        $sheet->getStyle("A{$row}")
        ->getAlignment()
        ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

        $sheet->setCellValue("G{$row}", $totalCustomerPO);
        $sheet->setCellValue("H{$row}", $totalCustomerReal);
        $sheet->setCellValue("I{$row}", $totalCustomerOS);

        $sheet->getStyle("G{$row}:I{$row}")
        ->getNumberFormat()
        ->setFormatCode('#,##0');

        $row++;

        // reset total customer
        $totalCustomerPO = 0;
        $totalCustomerReal = 0;
        $totalCustomerOS = 0;
    }

    $currentCustomer = $d['nama_customer'];

    $sheet->setCellValue('A'.$row, $d['daerah']);
    $sheet->setCellValue('B'.$row, $d['nama_customer']);
    $sheet->setCellValue('C'.$row, $d['ukuran']);
    $sheet->setCellValue('D'.$row, $d['motif']);
    $sheet->setCellValue('E'.$row, $d['warna']);
    $sheet->setCellValue('F'.$row, $d['kwalitas']);
    $sheet->setCellValue('G'.$row, $d['po']);
    $sheet->setCellValue('H'.$row, $d['realisasi']);
    $sheet->setCellValue('I'.$row, $d['outstanding']); 
    $sheet->setCellValue('J'.$row, $d['tgl_po']);
    $sheet->setCellValue('K'.$row, $d['no_po_list']);
    $sheet->setCellValue('L'.$row, $d['available']);
    $sheet->setCellValue('M'.$row, $d['tgl_info']);
    $sheet->setCellValue('N'.$row, $d['tgl_realisasi_list']);
    // TAMBAH STATUS dan KET STATUS - ambil dari database tbl_po_transaksi
    // Kita perlu query tambahan untuk ambil status_barang dan keterangan_status
    $statusQuery = mysqli_query($con, "SELECT status_barang, keterangan_status FROM tbl_po_transaksi WHERE id_po_detail = '".$d['id_po_detail']."' AND motif = '".$d['motif']."' AND warna = '".$d['warna']."' AND plant = '".$d['plant']."' AND kwalitas = '".$d['kwalitas']."' LIMIT 1");
    $statusData = mysqli_fetch_assoc($statusQuery);
    $status_barang = isset($statusData['status_barang']) ? $statusData['status_barang'] : 'Ready';
    $keterangan_status = isset($statusData['keterangan_status']) ? $statusData['keterangan_status'] : '';
    
    $sheet->setCellValue('O'.$row, $status_barang);
    $sheet->setCellValue('P'.$row, $keterangan_status);

    $sheet->getStyle("A{$row}:P{$row}")
      ->applyFromArray($styleBodyAll);

    $sheet->getStyle("G{$row}:I{$row}")
      ->getAlignment()
      ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

    $sheet->getStyle("G{$row}:I{$row}")
      ->getNumberFormat()
      ->setFormatCode('#,##0');

    $totalPO += $d['po'];
    $totalReal += $d['realisasi'];
    $totalOS += $d['outstanding'];

    $grandTotalPO += $d['po'];
    $grandTotalReal += $d['realisasi'];
    $grandTotalOS += $d['outstanding'];

    $totalCustomerPO += $d['po'];
    $totalCustomerReal += $d['realisasi'];
    $totalCustomerOS += $d['outstanding'];

    $row++;
}

if($currentCustomer != ''){

    $sheet->getStyle("A{$row}:P{$row}")
        ->applyFromArray($styleCustomer);

    $sheet->mergeCells("A{$row}:F{$row}");
    $sheet->setCellValue("A{$row}", $currentCustomer);

    $sheet->getStyle("A{$row}")
    ->getAlignment()
    ->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_LEFT);

    $sheet->setCellValue("G{$row}", $totalCustomerPO);
    $sheet->setCellValue("H{$row}", $totalCustomerReal);
    $sheet->setCellValue("I{$row}", $totalCustomerOS);

    $sheet->getStyle("G{$row}:I{$row}")
      ->getNumberFormat()
      ->setFormatCode('#,##0');

    $row++;
}

$sheet->getStyle("A{$row}:P{$row}")
      ->applyFromArray($styleTotal);

$sheet->mergeCells("A{$row}:F{$row}");

$sheet->setCellValue("A{$row}", "TOTAL ".$currentPlant);

$sheet->setCellValue("G{$row}",$totalPO);
$sheet->setCellValue("H{$row}",$totalReal);
$sheet->setCellValue("I{$row}",$totalOS);

$sheet->getStyle("G{$row}:I{$row}")
->getNumberFormat()
->setFormatCode('#,##0');

$row += 3;

$sheet->mergeCells("A{$row}:F".($row+1));
$sheet->mergeCells("G{$row}:G".($row+1));
$sheet->mergeCells("H{$row}:H".($row+1));
$sheet->mergeCells("I{$row}:I".($row+1));

$sheet->getStyle("A{$row}:I".($row+1))
      ->applyFromArray($styleTotalAllPlant);

$sheet->setCellValue("A{$row}", "TOTAL ALL PLANT");

$sheet->setCellValue("G{$row}", $grandTotalPO);
$sheet->setCellValue("H{$row}", $grandTotalReal);
$sheet->setCellValue("I{$row}", $grandTotalOS);

$sheet->getStyle("G{$row}:I{$row}")
      ->getNumberFormat()
      ->setFormatCode('#,##0');

$sheetIndex = 1;

$region_condition = $is_all_region ? "" : "AND  b.kode_region IN ('" . implode("','", array_map(function($r) use ($con){return mysqli_real_escape_string($con,$r);}, $region_array)) . "')";
$daerah_condition = $is_all_daerah ? "" : "AND a.daerah IN ('" . implode("','", array_map(function($d) use ($con){return mysqli_real_escape_string($con,$d);}, $daerah_array)) . "')";
$sql_cus = mysqli_query($con, "SELECT DISTINCT a.id_po_detail, a.user_created, a.nama_customer, a.daerah, b.kode_region 
                FROM tbl_po_detail a
                LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang 
                WHERE a.bln_po = '$bulan' AND a.thn_po = '$tahun' $region_condition $daerah_condition $fltr_user_all $fltr_tujuan");
if (!$sql_cus) {
    ob_clean();
    die("Query customer error: " . mysqli_error($con));
}

while ($data_cus = mysqli_fetch_assoc($sql_cus)) {
    $kode = $data_cus['id_po_detail'];
    $nama_customer = $data_cus['nama_customer'];
    $daerah = $data_cus['daerah'];

    $query_cabang = mysqli_query($con, "SELECT nama_cabang FROM tbl_cabang WHERE kode_cabang = '$daerah'");
    $cabang = mysqli_fetch_assoc($query_cabang);
    $nama_cabang = $cabang ? $cabang['nama_cabang'] : $daerah;

    // Candidate plants - ambil semua plant yang sesuai filter
    $candidatePlants = [];
    $candidate_plant_filter = "";
    if (!$is_all_plant && is_array($plant_array) && count($plant_array) > 0) {
        $plant_escaped = array_map(function($p) use ($con) { return mysqli_real_escape_string($con, $p); }, $plant_array);
        $candidate_conditions = [];
        foreach ($plant_escaped as $p) {
            $candidate_conditions[] = "plant = '$p'";
        }
        $candidate_plant_filter = "AND (" . implode(" OR ", array_unique($candidate_conditions)) . ")";
    }

    $qPlants = mysqli_query($con, "SELECT DISTINCT plant 
        FROM tbl_po_transaksi 
        WHERE id_po_detail = '$kode' $fltr_user_all_2
        $candidate_plant_filter
        UNION
        SELECT DISTINCT plant 
        FROM tbl_po_realisasi 
        WHERE id_po_detail = '$kode' $fltr_user_all_2
        $candidate_plant_filter
        ORDER BY plant ASC");
    while ($p = mysqli_fetch_assoc($qPlants)) {
        if (!empty($p['plant'])) {
            $candidatePlants[] = $p['plant'];
        }
    }
    
    // Jika all plant, ambil semua plant yang ada tanpa filter
    if ($is_all_plant) {
        $qPlants = mysqli_query($con, "SELECT DISTINCT plant 
            FROM tbl_po_transaksi 
            WHERE id_po_detail = '$kode' $fltr_user_all_2
            UNION
            SELECT DISTINCT plant 
            FROM tbl_po_realisasi 
            WHERE id_po_detail = '$kode' $fltr_user_all_2
            ORDER BY plant ASC");
        while ($p = mysqli_fetch_assoc($qPlants)) {
            if (!empty($p['plant'])) {
                $candidatePlants[] = $p['plant'];
            }
        }
    }
    
    // Unikkan plant
    $candidatePlants = array_unique($candidatePlants);
    if (empty($candidatePlants)) continue;

    $plantSections = [];
    $hasAnyData = false;

    foreach ($candidatePlants as $plant) {
        $plant_esc = mysqli_real_escape_string($con, $plant);
        // Filter untuk plant ini
        $plant_filter_for_subquery = "AND plant = '$plant_esc'";
        
        $detailQuery = "
            SELECT DISTINCT
                v.plant, 
                v.ukuran, 
                v.motif, 
                v.warna, 
                v.kwalitas,
                v.keterangan,
                v.no_po_list, 
                v.jml_po, 
                v.total, 
                v.outstanding,
                s.available,
                s.tgl_info,
                v.tgl_realisasi_list,
                v.nmr_sj_list,
                v.tgl_po,
                v.status_barang,
                v.keterangan_status
            FROM (
                SELECT  
                    a.plant_group AS plant, 
                    a.ukuran, 
                    a.motif, 
                    a.warna, 
                    a.kwalitas,
                    a.keterangan,
                    a.no_po_list,
                    a.tgl_po,
                    IFNULL(a.jml_po, 0) AS jml_po, 
                    IFNULL(b.total, 0) AS total, 
                    IFNULL(a.jml_po, 0) - IFNULL(b.total, 0) AS outstanding,
                    b.tgl_realisasi_list,
                    b.nmr_sj_list,
                    a.status_barang,
                    a.keterangan_status
                FROM (
                    -- PO
                    SELECT 
                        a.plant AS plant_group, 
                        a.ukuran, 
                        a.motif, 
                        a.warna, 
                        a.kwalitas,
                        MAX(b.keterangan) AS keterangan,
                        SUM(b.jml_po) AS jml_po,
                        GROUP_CONCAT(DISTINCT b.no_po SEPARATOR ' | ') AS no_po_list,
                        b.tgl_po,
                        a.status_barang,
                        a.keterangan_status
                    FROM tbl_po_transaksi a 
                    LEFT JOIN tbl_po_transaksi_detail b 
                        ON a.id_po_transaksi = b.id_po_transaksi
                        AND (b.no_po IS NULL OR b.no_po <> 'BY REALISASI')
                    WHERE 
                        a.id_po_detail = '$kode' 
                        $fltr_user_all
                        AND a.plant = '$plant_esc'
                    GROUP BY 
                        plant_group, 
                        a.ukuran, 
                        a.motif, 
                        a.warna, 
                        a.kwalitas,
                        a.status_barang,
                        a.keterangan_status
                ) a 
                LEFT JOIN (
                    -- REALISASI
                    SELECT 
                        plant AS plant_group, 
                        ukuran, 
                        motif, 
                        warna, 
                        kwalitas,
                        SUM(qty) AS total,
                        GROUP_CONCAT(DISTINCT CONCAT('TGL ', DAY(tgl_realisasi)) ORDER BY tgl_realisasi SEPARATOR ' | ') AS tgl_realisasi_list,
                        GROUP_CONCAT(DISTINCT 
                            IF(nmr_sj LIKE 'BJK-%', SUBSTRING(nmr_sj, 5), nmr_sj) 
                            ORDER BY nmr_sj SEPARATOR ' | ') AS nmr_sj_list
                    FROM (
                        SELECT 
                            plant, ukuran, motif, warna,
                            'Exp' AS kwalitas,
                            exp AS qty,
                            tgl_realisasi,
                            nmr_sj
                        FROM tbl_po_realisasi
                        WHERE exp != 0 
                            AND id_po_detail = '$kode' 
                            $fltr_user_all_2
                            $plant_filter_for_subquery
                        UNION ALL
                        SELECT 
                            plant, ukuran, motif, warna,
                            'Eco' AS kwalitas,
                            eco AS qty,
                            tgl_realisasi,
                            nmr_sj
                        FROM tbl_po_realisasi
                        WHERE eco != 0 
                            AND id_po_detail = '$kode' 
                            $fltr_user_all_2
                            $plant_filter_for_subquery
                    ) x
                    GROUP BY plant_group, ukuran, motif, warna, kwalitas
                ) b 
                ON a.plant_group = b.plant_group 
                    AND a.ukuran = b.ukuran 
                    AND a.motif = b.motif 
                    AND a.warna = b.warna 
                    AND a.kwalitas = b.kwalitas
                WHERE a.plant_group = '$plant_esc'
            ) v
            LEFT JOIN ($stok_subquery) s 
                ON v.motif = s.motif 
                AND v.warna = s.warna 
                AND v.ukuran = s.ukuran 
                AND v.kwalitas = s.target_kwalitas
                -- HAPUS: AND s.plant_asal = v.plant
            $fltr
            GROUP BY v.plant, v.ukuran, v.motif, v.warna, v.kwalitas
            ORDER BY v.ukuran, v.motif, v.warna, v.kwalitas
        ";
        
        $resDetail = mysqli_query($con, $detailQuery);
        if (!$resDetail) {
            error_log("Query error for plant $plant: " . mysqli_error($con));
            continue;
        }
        
        if (mysqli_num_rows($resDetail) > 0) {
            $hasAnyData = true;
            $rows = [];
            $total_po = 0; $total_real = 0; $total_out = 0;
            while ($row = mysqli_fetch_assoc($resDetail)) {
                $rows[] = $row;
                $total_po += $row['jml_po'];
                $total_real += $row['total'];
                $total_out += $row['outstanding'];
            }
            $plantSections[] = array(
                'plant' => $plant,
                'rows' => $rows,
                'totals' => array('alokasi' => $total_po, 'realisasi' => $total_real, 'outstanding' => $total_out)
            );
        }
    }

    if (!$hasAnyData) continue;

    // ========== BUAT SHEET dengan try-catch untuk keamanan ==========
    try {
        $objWorkSheet = $objPHPExcel->createSheet($sheetIndex);
        $objPHPExcel->setActiveSheetIndex($sheetIndex);
        $sheet = $objPHPExcel->getActiveSheet();
        $sheet->setShowGridlines(false);

        // TAMBAH KOLOM O dan P untuk STATUS dan KET STATUS
        $colWidths = array(10,15,15,15,15,15,15,20,30,30,35,25,30,30,15,25);
        $cols = array('A','B','C','D','E','F','G','H','I','J','K','L','M','N','O','P');
        for ($i=0; $i<count($cols); $i++) $sheet->getColumnDimension($cols[$i])->setWidth($colWidths[$i]);

        $styleHeader = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER),
            'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'f7d21c')),
            'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
            'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => '000000'), 'name' => 'Arial')
        );
        $styleTotal = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER),
            'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => '0c7c49')),
            'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
            'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => 'FFFFFF'), 'name' => 'Arial')
        );
        $styleData = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER),
            'fill' => array('type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => array('rgb' => 'FFFFFF')),
            'borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)),
            'font' => array('bold' => false, 'size' => 10, 'color' => array('rgb' => '000000'), 'name' => 'Arial')
        );
        $uk = array(
            'alignment' => array('horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER, 'vertical' => PHPExcel_Style_Alignment::VERTICAL_CENTER),
            'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => '000000'), 'name' => 'Arial')
        );
        $bold = array(
            'font' => array('bold' => true, 'size' => 10, 'color' => array('rgb' => '000000'), 'name' => 'Arial')
        );

        $baris_header = 4;
        $baris_data = 5;
        $judul1 = 1;
        $judul2 = 2;
        $judul3 = 3;

        foreach ($plantSections as $section) {
            $plant = $section['plant'];
            $rows = $section['rows'];
            $totals = $section['totals'];

            $sheet->setCellValue('G'.$judul1, 'OUTSTANDING '.$nama_customer.' - '.strtoupper($nama_cabang));
            $sheet->setCellValue('G'.$judul2, 'PER '.$bulan.' '.$tahun);
            $sheet->setCellValue('B'.$judul3, $plant);
            $sheet->getStyle('G'.$judul1)->applyFromArray($uk);
            $sheet->getStyle('G'.$judul2)->applyFromArray($uk);
            $sheet->getStyle('B'.$judul3)->applyFromArray($bold);

            // HEADER - TAMBAH STATUS dan KET STATUS (kolom O dan P)
            $sheet->getStyle("B".$baris_header.":Q".$baris_header)->applyFromArray($styleHeader);
            $sheet->setCellValue('B'.$baris_header, 'UKURAN')
                  ->setCellValue('C'.$baris_header, 'TYPE')
                  ->setCellValue('D'.$baris_header, 'WARNA')
                  ->setCellValue('E'.$baris_header, 'KWALITAS')
                  ->setCellValue('F'.$baris_header, 'ALOKASI')
                  ->setCellValue('G'.$baris_header, 'REALISASI')
                  ->setCellValue('H'.$baris_header, 'OUTSTANDING')
                  ->setCellValue('I'.$baris_header, 'TGL PO')
                  ->setCellValue('J'.$baris_header, 'NO PO')
                  ->setCellValue('K'.$baris_header, 'KETERANGAN')
                  ->setCellValue('L'.$baris_header, 'AVAILABLE')
                  ->setCellValue('M'.$baris_header, 'PRODUKSI')
                  ->setCellValue('N'.$baris_header, 'TGL KIRIM')
                  ->setCellValue('O'.$baris_header, 'NMR SJ')
                  ->setCellValue('P'.$baris_header, 'STATUS')
                  ->setCellValue('Q'.$baris_header, 'KET STATUS');

            foreach ($rows as $row2) {
                $sheet->getStyle("B".$baris_data.":Q".$baris_data)->applyFromArray($styleData);
                $sheet->getStyle("F".$baris_data.":H".$baris_data)->getNumberFormat()->setFormatCode("#,##0");
                $sheet->setCellValue('B'.$baris_data, $row2['ukuran'])
                      ->setCellValue('C'.$baris_data, $row2['motif'])
                      ->setCellValue('D'.$baris_data, $row2['warna'])
                      ->setCellValue('E'.$baris_data, $row2['kwalitas'])
                      ->setCellValue('F'.$baris_data, $row2['jml_po'])
                      ->setCellValue('G'.$baris_data, $row2['total'])
                      ->setCellValue('H'.$baris_data, $row2['outstanding'])
                      ->setCellValue('I'.$baris_data, $row2['tgl_po'])
                      ->setCellValue('J'.$baris_data, isset($row2['no_po_list']) ? $row2['no_po_list'] : '')
                      ->setCellValue('K'.$baris_data, isset($row2['keterangan']) ? $row2['keterangan'] : '')
                      ->setCellValue('L'.$baris_data, isset($row2['available']) ? $row2['available'] : '-')
                      ->setCellValue('M'.$baris_data, isset($row2['tgl_info']) ? $row2['tgl_info'] : '')
                      ->setCellValue('N'.$baris_data, isset($row2['tgl_realisasi_list']) ? $row2['tgl_realisasi_list'] : '')
                      ->setCellValue('O'.$baris_data, isset($row2['nmr_sj_list']) ? $row2['nmr_sj_list'] : '')
                      // TAMBAH STATUS dan KET STATUS
                      ->setCellValue('P'.$baris_data, isset($row2['status_barang']) ? $row2['status_barang'] : 'Ready')
                      ->setCellValue('Q'.$baris_data, isset($row2['keterangan_status']) ? $row2['keterangan_status'] : '');
                $baris_data++;
            }

            // TOTAL - TAMBAH kolom P dan Q untuk STATUS dan KET STATUS (kosong)
            $sheet->getStyle("B".$baris_data.":Q".$baris_data)->applyFromArray($styleTotal);
            $sheet->getStyle("F".$baris_data.":H".$baris_data)->getNumberFormat()->setFormatCode("#,##0");
            $sheet->setCellValue('B'.$baris_data, 'TOTAL')
                  ->setCellValue('F'.$baris_data, $totals['alokasi'])
                  ->setCellValue('G'.$baris_data, $totals['realisasi'])
                  ->setCellValue('H'.$baris_data, $totals['outstanding'])
                  ->setCellValue('J'.$baris_data, '')
                  ->setCellValue('K'.$baris_data, '')
                  ->setCellValue('L'.$baris_data, '')
                  ->setCellValue('M'.$baris_data, '')
                  ->setCellValue('N'.$baris_data, '')
                  ->setCellValue('O'.$baris_data, '')
                  ->setCellValue('P'.$baris_data, '')
                  ->setCellValue('Q'.$baris_data, '');
            $baris_data++;

            $judul1 = $baris_data + 1;
            $judul2 = $baris_data + 2;
            $judul3 = $baris_data + 3;
            $baris_header = $judul3 + 1;
            $baris_data = $baris_header + 1;
        }

        // Gunakan fungsi sanitasi untuk judul sheet
        $sheetTitle = sanitizeSheetTitle($nama_customer.' - '.$daerah);
        $objWorkSheet->setTitle($sheetTitle);
        $sheetIndex++;
    } catch (Exception $e) {
        // Jika gagal membuat sheet, catat dan lanjut
        error_log("Error creating sheet for $kode: " . $e->getMessage());
        continue;
    }
}

// ========== KIRIM RESPONSE ==========
if ($sheetIndex <= 1) {
    ob_clean();
    echo "Tidak ada data untuk kriteria yang dipilih.";
    exit;
}

while (ob_get_level()) ob_end_clean();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="OS_'.$bulan.'_'.$tahun.'.xlsx"');
header('Cache-Control: max-age=0');
$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
?>