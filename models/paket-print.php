<?php  
  
  include "../config.php";

  $id = $_GET['id'];
  
  $query    = mysqli_query($con,"SELECT a.*, b.nama_customer, b.bln_po, b.thn_po, c.nama_cabang FROM tbl_paket a, tbl_po_detail b, tbl_cabang c WHERE a.id_po_detail = b.id_po_detail AND b.daerah = c.kode_cabang AND a.id_paket = '$id'");
  $data     = mysqli_fetch_array($query);

  function fetch_data($id_po_detail, $brand, $satuan)
  {  
        $output = '';  

        include "../config.php";
        include "../fungsi.php";

        // Pecah string brand menjadi array berdasarkan koma
        $brand_array = explode(',', $brand);

        // Trim setiap nilai di dalam array untuk menghapus spasi tambahan
        $brand_array = array_map('trim', $brand_array);

        // Bungkus setiap elemen dengan tanda kutip tunggal
        $brand_array = array_map(function($value) {
            return "'" . $value . "'";
        }, $brand_array);

        // Gabungkan array menjadi string dengan koma
        $brand_list = implode(', ', $brand_array);

        if($satuan == 'Dus') {
            $sql_satuan = "exp, eco";
            $sql_satuan2 = "a.exp, a.eco";
        } else {
            $sql_satuan = "exp,eco,total_meter";
            $sql_satuan2 = "a.exp,a.eco,a.total_meter";
        }

        $total =0;
        $query_data    = mysqli_query($con,"SELECT DISTINCT
                CASE 
                    WHEN nama_plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                    ELSE nama_plant 
                END AS nama_plant
            FROM tbl_plant 
            GROUP BY nama_plant ASC");
        while($row = mysqli_fetch_array($query_data))  
        {       

            $output .= '<tr>
                        <td colspan="6" style="text-align:left;font-weight:bold;background-color:#e6e6e6">'.$row['nama_plant'].'</td>
                        </tr>';
            $query_detail = mysqli_query($con,"SELECT tgl_realisasi, 
                nmr_sj, 
                motif, 
                warna, 
                plant, $sql_satuan FROM(SELECT 
                a.tgl_realisasi, 
                a.nmr_sj, 
                a.motif, 
                a.warna, 
                CASE 
                    WHEN a.plant IN ('Plant 5A', 'Plant 5B', 'Plant 5C') THEN 'Plant 5' 
                    ELSE a.plant 
                END AS plant,
                $sql_satuan2
            FROM tbl_po_realisasi a LEFT JOIN tbl_barang b ON a.id_barang = b.id_barang LEFT JOIN tbl_ukuran c ON b.id_ukuran = c.id_ukuran
            WHERE a.id_po_detail = '".$id_po_detail."' AND c.kategori IN (".$brand_list.")
            ORDER BY a.plant, a.tgl_realisasi ASC) as v WHERE plant = '".$row['nama_plant']."' ORDER BY plant, tgl_realisasi ASC");
                $total_plant = 0;
                while($row_detail = mysqli_fetch_array($query_detail)){
                $output .= '<tr>
                        <td width="20%" style="text-align:center;;width:150px">'.date('d',strtotime($row_detail['tgl_realisasi'])).'</td>
                        <td width="20%" style="width:150px">'.$row_detail['nmr_sj'].'</td>
                        <td width="20%" style="width:150px">'.$row_detail['motif'].'</td>
                        <td width="20%" style="width:150px">'.$row_detail['warna'].'</td>';

                        if($satuan == 'Dus') {
                            $output .= '<td>'.rupiah($row_detail['exp']).'</td>
                            <td width="20%" style="width:150px">'.rupiah($row_detail['eco']).'</td>';
                        }

                        if($satuan == 'Meter') {
                            if($row_detail['exp'] == '0') {
                                $output .= '<td width="20%" style="width:150px">0</td>';
                            } else {
                                $output .= '<td width="20%" style="width:150px">'.rupiah($row_detail['total_meter']).'</td>';
                            }

                            if($row_detail['eco'] == '0') {
                                $output .= '<td width="20%" style="width:150px">0</td>';
                            } else {
                                $output .= '<td width="20%" style="width:150px">'.rupiah($row_detail['total_meter']).'</td>';
                            }
                        }


                        $output .='
                    </tr>';  
                    
                    if($satuan == 'Dus') {
                        $total += $row_detail['exp'] + $row_detail['eco'];
                        $total_plant += $row_detail['exp'] + $row_detail['eco'];   
                    } 

                    if($satuan == 'Meter') {
                        $total += $row_detail['total_meter'];
                        $total_plant += $row_detail['total_meter'];
                    }
                }

                $output .= '<tr>
                      <td colspan="4" style="text-align:right;font-weight:bold;background-color:#96df8f;">Total</td>
                      <td colspan="2" style="text-align:right;font-weight:bold;background-color:#96df8f;">'.rupiah($total_plant).'</td>
                      </tr>';
        }  

        $output .= '<tr>
                      <td colspan="4" style="text-align:left;font-weight:bold;background-color:#96df8f;font-size:10px">Grand Total</td>
                      <td colspan="2" style="text-align:right;font-weight:bold;background-color:#96df8f;font-size:10px">'.rupiah($total).'</td>
                      </tr>';

        return $output;  
 }  
  
  require_once('../tcpdf_min/tcpdf.php');  

  $obj_pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);  
  $obj_pdf->SetCreator(PDF_CREATOR);  
  $obj_pdf->SetTitle("Data Paket");  
  $obj_pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);  
  $obj_pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));  
  $obj_pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));  
  $obj_pdf->SetDefaultMonospacedFont('helvetica');  
  $obj_pdf->SetFooterMargin(PDF_MARGIN_FOOTER);  
  $obj_pdf->SetMargins(PDF_MARGIN_LEFT, '5', PDF_MARGIN_RIGHT);  
  $obj_pdf->setPrintHeader(false);  
  $obj_pdf->setPrintFooter(false);  
  $obj_pdf->SetAutoPageBreak(TRUE, 15);  
  $obj_pdf->SetFont('helvetica', '', 8);  
  $obj_pdf->AddPage();  
  $content = '';  
  $content .= ' 
            <h3 align="left"><b style="font-weight:bold">To : '.$data['kepada'].'</b> <br> <i style="font-weight:none">Finance Kantor Pusat</i></h3>

            <h3 align="left">
                <b style="font-weight:none">Total Paket : '.number_format(round($data['total_paket']), 0, ',', '.').' M<sup>2</sup></b> 
                <br> 
                <b style="font-weight:none">Total Perbulan : '.number_format(round($data['total_bulanan']), 0, ',', '.').' M<sup>2</sup></b> 
                <br>
                <b style="font-weight:none">Periode : '.$data['periode'].'</b>
                <br>
                <b style="font-weight:none">Kategori : '.$data['brand'].'</b>
                <br>
                <b style="font-weight:none">Satuan : '.$data['satuan'].'</b>
            </h3>

            <h3 align="center">
                <b style="font-weight:bold">'.$data['nama_paket'].'</b>
                <br>
                <b style="font-weight:bold">'.$data['bln_po'].' '.$data['thn_po'].'</b>
                <br>
                <b style="font-weight:bold">'.$data['nama_customer'].'</b>
                <br>
                <b style="font-weight:bold">'.strtoupper($data['nama_cabang']).'</b>
            </h3>
            <table border="1" cellspacing="0" cellpadding="5" width="100%">  
       <tr>  
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">Tgl</th>
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">SJ</th>
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">Type</th>
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">Warna</th>
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">Exp</th>
            <th width="20%" style="text-align:center;font-weight:bold;background-color:#96df8f;font-size:10px;width:150px">Eco</th>
       </tr>  
  ';  
  $content .= fetch_data($data['id_po_detail'], $data['brand'], $data['satuan']);  
  $content .= '</table>
                <div style="text-align:left;font-size:10px">
                <br><br>
                Jakarta, '.date('d F Y').'
                <br>
                Mengetahui,
                <br>
                <br>
                <br>
                <br>
                <br>
                <b style="font-weight:bold;text-decoration:underline">'.$data['mengetahui'].'</b>
                <br>
                <b style="font-weight:bold">General Manager</b><br>
                </div>
                ';  
  $obj_pdf->writeHTML($content);  
  $obj_pdf->Output('Print-paket-'.$data['nama_paket'].'.pdf', 'I');  

?>  