<?php
session_start();
require_once 'config.php';
require_once 'Classes/PHPExcel.php';

if (!isset($_SESSION['userapp'])) {
    die('Unauthorized');
}

// Ambil filter dari query string (GET)
$plant_filter  = isset($_GET['plant_filter'])  ? mysqli_real_escape_string($con, $_GET['plant_filter'])  : '';
$ukuran_filter = isset($_GET['ukuran_filter']) ? mysqli_real_escape_string($con, $_GET['ukuran_filter']) : '';
$plant_ket     = isset($_GET['plant_ket'])     ? mysqli_real_escape_string($con, $_GET['plant_ket'])     : '';
$bulan_filter  = isset($_GET['bulan_filter'])  ? mysqli_real_escape_string($con, $_GET['bulan_filter'])  : '';
$tahun_filter  = isset($_GET['tahun_filter'])  ? mysqli_real_escape_string($con, $_GET['tahun_filter'])  : '';

$bulan_list = [
    'Januari'=>1,'Februari'=>2,'Maret'=>3,'April'=>4,'Mei'=>5,'Juni'=>6,
    'Juli'=>7,'Agustus'=>8,'September'=>9,'Oktober'=>10,'November'=>11,'Desember'=>12
];

// Bangun WHERE clause dinamis
$where = ["1=1"];

if ($plant_filter !== '')  $where[] = "plant = '$plant_filter'";
if ($ukuran_filter !== '') $where[] = "ukuran = '$ukuran_filter'";
if ($plant_ket !== '')     $where[] = "ket = '$plant_ket'";
if ($bulan_filter !== '' && isset($bulan_list[$bulan_filter])) {
    $where[] = "MONTH(tgl_awal) = ".$bulan_list[$bulan_filter];
}
if ($tahun_filter !== '') $where[] = "YEAR(tgl_awal) = ".(int)$tahun_filter;

$sql = "SELECT * FROM tbl_stok_produksi WHERE ".implode(' AND ', $where)." ORDER BY tgl_awal ASC";
$result = mysqli_query($con, $sql);

if (!$result) {
    die('Query error: '.mysqli_error($con));
}

// ==== Bangun file Excel pakai PHPExcel ====
$objPHPExcel = new PHPExcel();
$objPHPExcel->getProperties()
    ->setCreator($_SESSION['userapp'])
    ->setTitle('Data Stok & Produksi');

$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle('Stok Produksi');

// Header
$headers = ['No','Plant','Ukuran','Motif','Warna','Kwalitas','Keterangan','Qty','Tgl Awal','Tgl Akhir'];
$col = 'A';
foreach ($headers as $h) {
    $sheet->setCellValue($col.'1', $h);
    $col++;
}
$sheet->getStyle('A1:J1')->getFont()->setBold(true);
$sheet->getStyle('A1:J1')->getFill()
    ->setFillType(PHPExcel_Style_Fill::FILL_SOLID)
    ->getStartColor()->setARGB('FF3C8DBC');
$sheet->getStyle('A1:J1')->getFont()->getColor()->setARGB('FFFFFFFF');
$sheet->getStyle('A1:J1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);

// Data
$row = 2;
$no  = 1;
$total_qty = 0;
while ($data = mysqli_fetch_assoc($result)) {
    $total_qty += (float)$data['qty'];

    $sheet->setCellValue('A'.$row, $no++);
    $sheet->setCellValue('B'.$row, $data['plant']);
    $sheet->setCellValue('C'.$row, $data['ukuran']);
    $sheet->setCellValue('D'.$row, $data['motif']);
    $sheet->setCellValue('E'.$row, $data['warna']);
    $sheet->setCellValue('F'.$row, $data['kwalitas']);
    $sheet->setCellValue('G'.$row, $data['ket']);
    $sheet->setCellValue('H'.$row, (float)$data['qty']);
    $sheet->setCellValueExplicit('I'.$row, date('d-m-Y', strtotime($data['tgl_awal'])), PHPExcel_Cell_DataType::TYPE_STRING);
    $sheet->setCellValueExplicit('J'.$row, date('d-m-Y', strtotime($data['tgl_akhir'])), PHPExcel_Cell_DataType::TYPE_STRING);

    $row++;
}

// Baris Total
$sheet->setCellValue('G'.$row, 'TOTAL QTY');
$sheet->setCellValue('H'.$row, $total_qty);
$sheet->getStyle('G'.$row.':H'.$row)->getFont()->setBold(true);

// Auto-size semua kolom
foreach (range('A','J') as $c) {
    $sheet->getColumnDimension($c)->setAutoSize(true);
}

// Border seluruh tabel data
$lastRow = $row;
$sheet->getStyle('A1:J'.$lastRow)
    ->getBorders()->getAllBorders()
    ->setBorderStyle(PHPExcel_Style_Border::BORDER_THIN);

// Nama file mengandung info filter
$labelBulan = $bulan_filter !== '' ? $bulan_filter : 'SemuaBulan';
$labelTahun = $tahun_filter !== '' ? $tahun_filter : 'SemuaTahun';
$filename = "Stok_Produksi_{$labelBulan}_{$labelTahun}_".date('Ymd_His').'.xlsx';

// Output ke browser sebagai file .xlsx
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="'.$filename.'"');
header('Cache-Control: max-age=0');
header('Pragma: public');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;