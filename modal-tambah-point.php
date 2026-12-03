<?php
include "config.php";
if($_POST['idx']) {
    $id  = $_POST['idx'];   
    $brand = $_POST['brand'];  
    $satuan = $_POST['satuan'];
    $token = $_POST['token']; 

    // Query to fetch data
    $query_data = mysqli_query($con,"SELECT a.*, b.nama_cabang FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_po_detail = '$id'");
    $data = mysqli_fetch_array($query_data);
?>
    <div class="row">
        <div class="col-md-12" style="margin-bottom:10px">
            <table class="table table-striped">
                <tr>
                    <td style="width:150px;font-weight:bold">Nama Customer</td>
                    <td> : <?php echo $data["nama_customer"]; ?></td>
                </tr>
                <tr>
                    <td style="width:150px;font-weight:bold">Daerah</td>
                    <td> : <?php echo strtoupper($data["nama_cabang"]); ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Table for Motif and Warna with Checkbox -->
        <div class="col-md-12" style="margin-bottom:10px">
            <input type="hidden" name="id_po_detail" value="<?php echo $data["id_po_detail"]; ?>">
            <input type="hidden" name="brand" value="<?php echo $brand; ?>">

            <!-- DataTable -->
            <table id="example" class="table table-striped display nowrap" style="width:100%">
                <thead>
                    <tr>
                        <th style="font-weight:bold">No SJ</th>
                        <th style="font-weight:bold">Tgl SJ</th>
                        <th style="font-weight:bold">Motif</th>
                        <th style="font-weight:bold">Warna</th>
                        <th style="font-weight:bold">Kwalitas</th>
                        <th style="font-weight:bold">Ukuran</th>
                        <th style="font-weight:bold">Qty</th>
                        <th style="font-weight:bold">Checked</th>
                        <th style="font-weight:bold">Exclude</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Query to fetch data
                    $query_data = mysqli_query($con,"SELECT id_po_realisasi, id_barang, motif, warna, ukuran, status_point, nmr_sj, tgl_realisasi, exp, eco FROM tbl_po_realisasi WHERE id_po_detail = '$id' ORDER BY nmr_sj ASC");
                    $no = 1;
                    while($data = mysqli_fetch_array($query_data)) {
                        $id_barang = $data["id_barang"];
                        $motif = $data["motif"];
                        $warna = $data["warna"];
                        $ukuran = $data["ukuran"];
                        $nmr_sj = $data["nmr_sj"];
                        $id_po_realisasi = $data["id_po_realisasi"];
                        $tgl_sj = date('d/m/Y',strtotime($data["tgl_realisasi"]));
                        if($data["eco"] !== '0') {
                            $kwalitas = 'Eco';
                            $qty = $data["eco"];
                        } else {
                            $kwalitas = 'Exp';
                            $qty = $data["exp"];
                        }

                        $exclude = ($data["status_point"] == 'exclude') ? 'checked' : '';

                        $checked = ($data["status_point"] == 'checked') ? 'checked' : '';

                        $warnas = str_replace(' ', '', $warna);
                        echo '
                            <tr id="row_'.$id_barang.''.$nmr_sj.''.$kwalitas.''.$warnas.'">
                                <td>'.$nmr_sj.'</td>
                                <td>'.$tgl_sj.'</td>
                                <td>'.$motif.'</td>
                                <td>'.$warna.'</td>
                                <td>'.$kwalitas.'</td>
                                <td>'.$ukuran.'</td>
                                <td>'.$qty.'</td>
                                <td><input type="checkbox" name="checked[]" value="'.$id_barang.'-'.$nmr_sj.'-'.$id_po_realisasi.'" class="checkbox" '.$checked.' onclick="toggleCheckbox(this, \'row_'.$id_barang.''.$nmr_sj.''.$kwalitas.''.$warnas.'\')"></td>
                                <td><input type="checkbox" name="exclude[]" value="'.$id_barang.'-'.$nmr_sj.'-'.$id_po_realisasi.'" class="checkbox" '.$exclude.' onclick="toggleCheckbox(this, \'row_'.$id_barang.''.$nmr_sj.''.$kwalitas.''.$warnas.'\')"></td>
                            </tr>
                        ';

                        $no++;
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php } ?>
