<?php
include "../config.php";
include "../fungsi.php";
require_once "../Classes/PHPExcel.php";

$id = $_GET['id'];

$query = mysqli_query($con, "SELECT a.*, b.id_customer, b.nama_customer, b.bln_poid, b.bln_po, b.thn_po, b.user_created, c.nama_cabang, c.kode_cabang 
                             FROM tbl_paket a, tbl_po_detail b, tbl_cabang c 
                             WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_paket = '$id'");
$data = mysqli_fetch_array($query);

$id_po_detail = $data['id_po_detail'];
$brand = $data['brand'];
$satuan = $data['satuan'];
$users = $data['user_created'];

$brand_array = explode(',', $brand);
$brand_array = array_map('trim', $brand_array);
$brand_array = array_map(function($v) { return "'" . $v . "'"; }, $brand_array);
$brand_list = implode(', ', $brand_array);

if ($satuan == 'Dus') {
    $sql_satuan = "exp, eco";
    $sql_satuan2 = "a.exp, a.eco";
} else {
    $sql_satuan = "exp, eco, total_meter";
    $sql_satuan2 = "a.exp, a.eco, a.total_meter";
}

$objPHPExcel = new PHPExcel();
$sheet = $objPHPExcel->getActiveSheet();
$sheet->setTitle('Report Paket');
$sheet->setShowGridlines(false); // Hilangkan gridlines

// Matikan auto size untuk semua kolom yang akan diatur lebarnya
$columns = ['A','B','C','D','E','F'];
foreach ($columns as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(false);
    $sheet->getColumnDimension($col)->setWidth(15);
}

// Style dasar untuk border semua sisi
$borderAll = ['borders' => ['allborders' => ['style' => PHPExcel_Style_Border::BORDER_THIN]]];

// Style header tabel
$headerStyle = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => '96df8f']]
] + $borderAll;

// Style untuk total (kanan, bold, background hijau, border)
$totalStyle = [
    'font' => ['bold' => true],
    'alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT],
    'fill' => ['type' => PHPExcel_Style_Fill::FILL_SOLID, 'color' => ['rgb' => '96df8f']]
] + $borderAll;

// Style untuk data biasa (border, alignment center untuk kolom tanggal)
$dataStyle = $borderAll;
$centerAlign = ['alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_CENTER]];
$rightAlign = ['alignment' => ['horizontal' => PHPExcel_Style_Alignment::HORIZONTAL_RIGHT]];

$row = 1;

// Header kiri (tanpa border)
$sheet->setCellValue('A'.$row, 'To : Bp. Agustinus');
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, 'Finance Kantor Pusat');
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row += 2;

// Info paket (tanpa border)
$sheet->setCellValue('A'.$row, 'Total Paket : '.number_format(round($data['total_paket']),0,',','.'));
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, 'Total Perbulan : '.number_format(round($data['total_bulanan']),0,',','.'));
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, 'Periode : '.$data['periode']);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, 'Kategori : '.$data['brand']);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, 'Satuan : '.$data['satuan']);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row += 2;

// Judul tengah (tanpa border)
$sheet->setCellValue('A'.$row, $data['nama_paket']);
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, $data['bln_po'].' '.$data['thn_po']);
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, strtoupper($data['nama_customer']));
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row++;
$sheet->setCellValue('A'.$row, strtoupper($data['nama_cabang']));
$sheet->mergeCells('A'.$row.':F'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row += 2;

// Header tabel
$headers = ['Tgl', 'SJ', 'Type', 'Warna', 'Exp', 'Eco'];
$col = 'A';
foreach ($headers as $h) {
    $sheet->setCellValue($col.$row, $h);
    $sheet->getStyle($col.$row)->applyFromArray($headerStyle);
    $col++;
}
$row++;

// Data plant
$sql_plants = mysqli_query($con, "SELECT DISTINCT
    CASE WHEN nama_plant IN ('Plant 5A','Plant 5B','Plant 5C') THEN 'Plant 5' ELSE nama_plant END AS nama_plant
    FROM tbl_plant GROUP BY nama_plant ASC");
$grand_total = 0;

while ($plant = mysqli_fetch_array($sql_plants)) {
    // Nama plant (background abu, tebal, tanpa border)
    $sheet->setCellValue('A'.$row, $plant['nama_plant']);
    $sheet->mergeCells('A'.$row.':F'.$row);
    $sheet->getStyle('A'.$row)->getFont()->setBold(true);
    $sheet->getStyle('A'.$row)->getFill()->setFillType(PHPExcel_Style_Fill::FILL_SOLID)->getStartColor()->setRGB('e6e6e6');
    $row++;

    $q_detail = mysqli_query($con, "SELECT tgl_realisasi, nmr_sj, motif, warna, $sql_satuan FROM (
        SELECT a.tgl_realisasi, a.nmr_sj, a.motif, a.warna,
            CASE WHEN a.plant IN ('Plant 5A','Plant 5B','Plant 5C') THEN 'Plant 5' ELSE a.plant END AS plant,
            $sql_satuan2
        FROM tbl_po_realisasi a
        LEFT JOIN tbl_barang b ON a.id_barang = b.id_barang
        LEFT JOIN tbl_ukuran c ON b.id_ukuran = c.id_ukuran
        WHERE a.id_po_detail = '$id_po_detail' AND c.kategori IN ($brand_list)
    ) v WHERE plant = '".$plant['nama_plant']."' ORDER BY tgl_realisasi ASC");

    $total_plant = 0;
    while ($row_detail = mysqli_fetch_array($q_detail)) {
        $sheet->setCellValue('A'.$row, date('d', strtotime($row_detail['tgl_realisasi'])));
        $sheet->setCellValue('B'.$row, $row_detail['nmr_sj']);
        $sheet->setCellValue('C'.$row, $row_detail['motif']);
        $sheet->setCellValue('D'.$row, $row_detail['warna']);

        if ($satuan == 'Dus') {
            $exp = $row_detail['exp'];
            $eco = $row_detail['eco'];
            $sheet->setCellValue('E'.$row, number_format($exp,0,',','.'));
            $sheet->setCellValue('F'.$row, number_format($eco,0,',','.'));
            $total_plant += $exp + $eco;
        } else {
            $exp_m = ($row_detail['exp'] != 0) ? $row_detail['total_meter'] : 0;
            $eco_m = ($row_detail['eco'] != 0) ? $row_detail['total_meter'] : 0;
            $sheet->setCellValue('E'.$row, number_format($exp_m,0,',','.'));
            $sheet->setCellValue('F'.$row, number_format($eco_m,0,',','.'));
            $total_plant += $exp_m + $eco_m;
        }
        // Border untuk data
        $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($dataStyle);
        // Alignment
        $sheet->getStyle('A'.$row)->applyFromArray($centerAlign);
        $sheet->getStyle('E'.$row.':F'.$row)->applyFromArray($rightAlign);
        $row++;
    }
    // Total plant (border, background hijau, tebal)
    $sheet->setCellValue('A'.$row, 'Total');
    $sheet->mergeCells('A'.$row.':D'.$row);
    $sheet->setCellValue('E'.$row, number_format($total_plant,0,',','.'));
    $sheet->mergeCells('E'.$row.':F'.$row);
    $sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($totalStyle);
    $row++;

    $grand_total += $total_plant;
}

// Grand total
$sheet->setCellValue('A'.$row, 'Grand Total');
$sheet->mergeCells('A'.$row.':D'.$row);
$sheet->setCellValue('E'.$row, number_format($grand_total,0,',','.'));
$sheet->mergeCells('E'.$row.':F'.$row);
$sheet->getStyle('A'.$row.':F'.$row)->applyFromArray($totalStyle);
$row += 2;

// Tabel Note (sama persis dengan query asli)
$query_total = mysqli_query($con, "WITH LatestPoDetail AS (
    SELECT 
        a.id_customer,
        b.nama_cabang, 
        f.nama_customer,
        a.bln_poid,
        c.total
    FROM tbl_po_detail a
    JOIN tbl_cabang b ON a.daerah = b.kode_cabang
    JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
    JOIN tbl_barang d ON c.id_barang = d.id_barang
    JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
    JOIN tbl_customer f ON a.id_customer = f.id_customer
    WHERE a.tujuan = 'BLK'
      AND a.`user_created` = '".$users."'
      AND a.bln_poid <= '".$data['bln_poid']."'
      AND a.thn_po = '".$data['thn_po']."'
      AND a.`daerah` = '".$data['kode_cabang']."'
      AND e.kategori IN (".$brand_list.")
      AND a.id_customer = '".$data['id_customer']."'
),
MaxPoid AS (
    SELECT 
        MAX(id_po_detail) AS id_po_detail, 
        id_customer, 
        MAX(bln_poid) AS max_bln_poid
    FROM tbl_po_detail
    WHERE tujuan = 'BLK'
      AND `user_created` = '".$users."'
      AND bln_poid <= '".$data['bln_poid']."'
      AND thn_po = '".$data['thn_po']."'
      AND `daerah` = '".$data['kode_cabang']."'
    GROUP BY id_customer
)
SELECT 
    max_poid.id_po_detail,
    a.id_customer, 
    a.nama_cabang, 
    a.nama_customer, 
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 1 THEN a.total ELSE 0 END), 0),0) AS bln_1,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 2 THEN a.total ELSE 0 END), 0),0) AS bln_2,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 3 THEN a.total ELSE 0 END), 0),0) AS bln_3,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 4 THEN a.total ELSE 0 END), 0),0) AS bln_4,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 5 THEN a.total ELSE 0 END), 0),0) AS bln_5,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 6 THEN a.total ELSE 0 END), 0),0) AS bln_6,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 7 THEN a.total ELSE 0 END), 0),0) AS bln_7,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 8 THEN a.total ELSE 0 END), 0),0) AS bln_8,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 9 THEN a.total ELSE 0 END), 0),0) AS bln_9,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 10 THEN a.total ELSE 0 END), 0),0) AS bln_10,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 11 THEN a.total ELSE 0 END), 0),0) AS bln_11,
    IFNULL(COALESCE(SUM(CASE WHEN a.bln_poid = 12 THEN a.total ELSE 0 END), 0),0) AS bln_12
FROM LatestPoDetail a
JOIN MaxPoid max_poid ON a.id_customer = max_poid.id_customer
WHERE a.bln_poid <= max_poid.max_bln_poid
GROUP BY a.id_customer, a.nama_customer, a.nama_cabang
ORDER BY a.id_customer");
$row_total = mysqli_fetch_array($query_total);

// Tabel Note
$sheet->setCellValue('A'.$row, 'Note');
$sheet->mergeCells('A'.$row.':B'.$row);
$row++;
$sheet->setCellValue('A'.$row, 'Periode');
$sheet->setCellValue('B'.$row, 'Volume');
$sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($headerStyle);
$row++;

$bulanArr = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$total_note = 0;
for ($i=1; $i<=12; $i++) {
    $val = $row_total['bln_'.$i];
    $total_note += $val;
    $sheet->setCellValue('A'.$row, $bulanArr[$i-1]);
    $sheet->setCellValue('B'.$row, number_format($val,0,',','.'));
    $sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($borderAll);
    $sheet->getStyle('B'.$row)->applyFromArray($rightAlign);
    $row++;
}
$sheet->setCellValue('A'.$row, 'TOTAL');
$sheet->setCellValue('B'.$row, number_format($total_note,0,',','.'));
$sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
$row++;

$sheet->setCellValue('A'.$row, 'TOTAL PAKET');
$sheet->setCellValue('B'.$row, number_format(round($data['total_paket']),0,',','.'));
$sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
$row++;

$kekurangan = $data['total_paket'] - $total_note;
$sheet->setCellValue('A'.$row, 'TOTAL KEKURANGAN');
$sheet->setCellValue('B'.$row, number_format(round($kekurangan),0,',','.'));
$sheet->getStyle('A'.$row.':B'.$row)->applyFromArray($totalStyle);
$row += 2;

$sheet->setCellValue('A'.$row, 'Jakarta, '.date('d F Y'));
$sheet->mergeCells('A'.$row.':B'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row += 1;
$sheet->setCellValue('A'.$row, 'Mengetahui,');
$sheet->mergeCells('A'.$row.':B'.$row);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$row += 4;
$sheet->setCellValue('A'.$row, $data['mengetahui']);
$sheet->mergeCells('A'.$row.':B'.$row);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1
$sheet->getStyle('A'.$row)->getFont()->setUnderline(true);
$row++;
$sheet->setCellValue('A'.$row, 'General Manager');
$sheet->mergeCells('A'.$row.':B'.$row);
$sheet->getStyle('A'.$row)->getFont()->setBold(true);
$sheet->getStyle('A'.$row)->getAlignment()->setIndent(1); // indent 1

$sheet->getColumnDimension('A')->setWidth(15);
$sheet->getColumnDimension('B')->setWidth(15);

// Output
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="Report_Paket_'.$data['bln_po'].'_'.$data['thn_po'].'.xlsx"');
header('Cache-Control: max-age=0');

$objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
$objWriter->save('php://output');
exit;
?>