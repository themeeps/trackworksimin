<?php

    include "config.php";
    if($_POST['idx']) {

    $id  = $_POST['idx'];      
    $query_data = mysqli_query($con,"SELECT * FROM tbl_po_transaksi_detail WHERE id_po_transaksi_detail = '$id'");
    while($data = mysqli_fetch_array($query_data)) {
    ?>

    <div class="row">
        <div class="col-md-3" style="margin-bottom:10px" >
            <input type="text" value="<?php echo $data['motif']; ?>" class="form-control" readonly>
        </div>
        <div class="col-md-3" style="margin-bottom:10px" >
            <input type="text" value="<?php echo $data['warna']; ?>" class="form-control" readonly>
        </div>
        <div class="col-md-3" style="margin-bottom:10px" >
            <input type="text" value="<?php echo $data['ukuran']; ?>" class="form-control" readonly>
        </div>
        <div class="col-md-3" style="margin-bottom:10px" >
            <input type="text" value="<?php echo $data['tipe']; ?>" class="form-control" readonly>
        </div>
        <div class="col-md-12" style="margin-bottom:10px" >
            <label for="exampleInputEmail1">Tgl PO</label>
            <input type="hidden" name="idx" value="<?php echo $data['id_po_transaksi'] ?>" class="form-control">
            <input type="hidden" name="id_po_transaksi_detail" id="potransId" value="<?php echo $data['id_po_transaksi_detail'] ?>" class="form-control">
            <input type="date" name="tgl_po" id="potglId" value="<?php echo $data['tgl_po']; ?>" class="form-control" autocomplete="off" style="width:100%">
        </div>
        <div class="col-md-12" style="margin-bottom:10px" >
            <label for="exampleInputEmail1">No PO</label>
            <input type="text" name="no_po" id="nopoId" class="form-control" value="<?php echo $data['no_po'] ?>" autocomplete="off" style="width:100%">
        </div>
        <div class="col-md-12" style="margin-bottom:10px" >
            <label for="exampleInputEmail1">Jml PO</label>
            <input type="text" name="jml_po" id="pojmlId" class="form-control money" value="<?php echo $data['jml_po'] ?>" autocomplete="off" style="width:100%">
        </div>
        <div class="col-md-12" style="margin-bottom:10px" >
            <label for="exampleInputEmail1">Harga</label>
            <input type="text" name="harga" id="harga" class="form-control money" value="<?php echo $data['harga'] ?>" autocomplete="off" style="width:100%">
        </div>
        <div class="col-md-12" style="margin-bottom:10px">
            <label for="exampleInputEmail1">Periode PO</label>
            <select name="periode_po" class="form-control" style="width:100%">
                <option value="<?php echo $data['periode_po']; ?>"><?php echo $data['periode_po']; ?></option>
                <option value="Januari">Januari</option>
                <option value="Februari">Februari</option>
                <option value="Maret">Maret</option>
                <option value="April">April</option>
                <option value="Mei">Mei</option>
                <option value="Juni">Juni</option>
                <option value="Juli">Juli</option>
                <option value="Agustus">Agustus</option>
                <option value="September">September</option>
                <option value="Oktober">Oktober</option>
                <option value="November">November</option>
                <option value="Desember">Desember</option>
            </select>
        </div>
        <div class="col-md-12" style="margin-bottom:10px" >
            <label for="exampleInputEmail1">Keterangan</label>
            <textarea name="keterangan" class="form-control" style="width:100%"><?php echo $data['keterangan']; ?></textarea>
        </div>
    </div>
<?php } }?>

