<?php

    include "config.php";
    if($_POST['idx']) {

        $id  = $_POST['idx'];      
        $query_data = mysqli_query($con,"SELECT a.*, b.* FROM tbl_po_transaksi a, tbl_po_detail b WHERE a.id_po_detail = b.id_po_detail AND a.id_po_transaksi = '$id'");
        while($data = mysqli_fetch_array($query_data)) {
        ?>

        <div class="row">
            <div class="col-md-12" style="margin-bottom:10px">
                <label for="exampleInputEmail1">Plant</label>
                <input type="hidden" value="<?php echo $data['id_po_transaksi']; ?>" name="idx">
                <select name="plant" class="form-control select2" id="keyword2" style="width:100%" required>
                    <?php
                    echo '<option value="'.$data['plant'].'">'.$data['plant'].'</option>';
                    echo '<option value="">-- Pilih Plant --</option>';
                    $plants = mysqli_query($con, "SELECT * FROM tbl_plant ORDER BY nama_plant ASC");
                    while($plant=mysqli_fetch_array($plants)) {
                        echo '<option value="'.$plant['nama_plant'].'">'.ucwords($plant['nama_plant']).'</option>';
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-12" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Tahun</label>
                <input type="text" name="tahun" class='form-control' value="<?php echo $data['thn_po']; ?>" autocomplete="off" readonly>
            </div>
            <div class="col-md-12" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Bulan</label>
                <input type="text" name="bulan" class='form-control' value="<?php echo $data['bln_po']; ?>" autocomplete="off" readonly>
            </div>
            <div class="col-md-12" style="margin-bottom:10px">
                <label for="exampleInputEmail1">Motif</label>
                <select name="motif" class="form-control select2" style="width:100%" required>
                    <?php
                        // $motif = mysqli_query($con, "SELECT a.*, b.* FROM tbl_barang a, tbl_warna b WHERE a.id_warna = b.id_warna ORDER BY a.nmr_seri ASC");
                        echo "<option value='".$data['id_barang']."'>".$data['motif']." - ".strtoupper($data['warna'])."</option>";
                        // echo "<option>-- Pilih Motif --</option>";
                        // while($barang=mysqli_fetch_array($motif)) {
                        //     echo "<option value='".$barang['id_barang']."'>".$barang['nmr_seri']." - ".strtoupper($barang['nama_warna'])."</option>";
                        // }
                    ?>
                </select>
            </div>
            <div class="col-md-12" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Kwalitas</label>
                <select name="kwalitas" class='form-control'>
                    <option value="<?php echo $data['kwalitas'] ?>"><?php echo $data['kwalitas'] ?></option>
                    <option value="Exp">Exp</option>
                    <option value="Eco">Eco</option>
                </select>
            </div>
            <div class="col-md-12" style="margin-bottom:10px">
                <label for="exampleInputEmail1">Status Barang</label>
                <select name="status_barang" class='form-control'>
                    <option value="<?php echo $data['status_barang'] ?>"><?php echo $data['status_barang'] ?></option>
                    <option value="Ready">Ready</option>
                    <option value="Tidak Produksi">Tidak Produksi</option>
                    <option value="Tidak ada Stok">Tidak ada Stok</option>
                    <option value="Rencana Produksi">Rencana Produksi</option>
                </select>
            </div>
        </div> 
<?php } }?>

