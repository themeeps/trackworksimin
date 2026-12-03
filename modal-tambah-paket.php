<?php

    include "config.php";
    if($_POST['idx']) {

        $id  = $_POST['idx'];   
        $brand = $_POST['brand'];  
        $satuan = $_POST['satuan'];
        $token = $_POST['token']; 
        $lastId = $_POST['lastId'];
        $query_data = mysqli_query($con,"SELECT a.*, b.nama_cabang FROM tbl_po_detail a, tbl_cabang b WHERE a.daerah = b.kode_cabang AND a.id_po_detail = '$id'");
        $data = mysqli_fetch_array($query_data);

        $cek_paket = mysqli_query($con,"SELECT * FROM tbl_paket_master WHERE id_customer = '".$data["id_customer"]."' AND tahun = '".$data["thn_po"]."' GROUP BY id_customer ASC");
        $data_paket = mysqli_fetch_array($cek_paket);
        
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
            <div class="col-md-12" style="margin-bottom:10px">
                <label for="exampleInputEmail1">Nama Paket</label>
                <input type="hidden" name="id_po_detail" value="<?php echo $data["id_po_detail"]; ?>">
                <input type="hidden" name="lastId" value="<?php echo $lastId; ?>">
                <input type="text" name="nama_paket" class="form-control" autocomplete="off" oninput="this.value = this.value.toUpperCase();" value="<?php echo $data_paket["nama_paket"]; ?>" required>
                <input type="hidden" name="brand" value="<?php echo $brand; ?>">
                <input type="hidden" name="satuan" value="<?php echo $satuan; ?>">
            </div>
            <div class="col-md-6" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Periode</label>
                <input type="text" name="periode" class='form-control' value="<?php echo $data_paket["periode"]; ?>" placeholder="Januari 2024 - Desember 2024" autocomplete="off" required>
            </div>
            <div class="col-md-6" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Total Paket</label>
                <input type="text" name="total_paket" class='form-control money' value="<?php echo $data_paket["total_paket"]; ?>" autocomplete="off" required>
            </div>
            <div class="col-md-6" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Total Bulanan</label>
                <input type="text" name="total_bulanan" class='form-control money' value="<?php echo $data_paket["total_bulanan"]; ?>" autocomplete="off" required>
            </div>
            <div class="col-md-6" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Kepada / To</label>
                <select name="kepada" class='form-control' required>
                    <option value="Bp. Agustinus">Bp. Agustinus</option>
                </select>
            </div>
            <div class="col-md-6" style="margin-bottom:10px" >
                <label for="exampleInputEmail1">Nama Mengetahui</label>
                <select name="mengetahui" class='form-control' autocomplete="off" required>
                    <option value="Reny A Sandy">Reny A Sandy</option>
                </select>
            </div>
        </div> 
<?php } ?>

