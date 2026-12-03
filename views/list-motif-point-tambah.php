<?php
if (!defined('website')) { include("index.php"); die(); }

if(!empty($point)) {
    if($point == 'true') {
        echo '
        <script>
            swal({
                text: "Data berhasil ditambahkan !!",
                icon: "success",
                type: "success"
            });
        </script>
        ';
    } else {
        echo '
        <script>
            swal({
                text: "Data gagal ditambahkan!!",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
}
?>

<div class="content-wrapper">
    <section class="content-header">
        <h1>Input List Motif Point <small><?php echo $subtitle; ?></small></h1>
        <ol class="breadcrumb">
            <li><a href="#"><i class="fa fa-book"></i> List Motif Point</a></li>
            <li class="active">Input</li>
        </ol>
    </section>

    <section class="content">
        <p><a href="list-point.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
        <div class="box box-success">        
            <form role="form" action="" method="POST">    
                <div class="box-body" id="form-container">
                    <!-- First Input Row -->
                    <div class="form-group" id="input-row-0">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <label>Bulan</label>
                                    <select name="bln" class="form-control select2" required>
                                        <option value="">-- Pilih Bulan --</option> 
                                        <option value="1">Januari</option>
                                        <option value="2">Februari</option>
                                        <option value="3">Maret</option>
                                        <option value="4">April</option>
                                        <option value="5">Mei</option>
                                        <option value="6">Juni</option>
                                        <option value="7">Juli</option>
                                        <option value="8">Agustus</option>
                                        <option value="9">September</option>
                                        <option value="10">Oktober</option>
                                        <option value="11">November</option>
                                        <option value="12">Desember</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label>Tahun</label>
                                    <select name="thn" class="form-control select2" required>
                                        <option value="">-- Pilih Tahun --</option>
                                        <?php
                                        $tahun = date('Y');
                                        for ($i = $tahun; $i >= 2010; $i--) {
                                            echo '<option value="'.$i.'">'.$i.'</option>';
                                        } ?>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group" id="input-row-1">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="col-md-3">
                                    <label>Nama Motif</label>
                                    <select name="motif[]" class="form-control select2">
                                        <option value="">-- Pilih Motif --</option>
                                        <?php
                                        $motif = $database->tampilBarang($con);
                                        foreach ($motif as $key => $value) {
                                            echo '<option value="'.$value['id_barang'].'">'.$value['nmr_seri'].' - '.$value['nama_warna'].'</option>';
                                        } ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label>Point</label>
                                    <input type="text" name="point[]" class="form-control" required>
                                </div>
                                <div class="col-md-5">
                                    <button type="button" class="btn btn-success btn-sm" style="height: 30px; margin-top: 25px;" id="add-row-btn">
                                        <i class="fa fa-plus"></i> Tambah
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" name="simpan" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                </div>
            </form>
        </div>
        <div class="callout callout-info">
            <p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
        </div>
    </section>
</div>

<script>
    // Initialize the row counter
    let rowCount = 1;

    // Function to add new input row when "Tambah" button is clicked
    document.getElementById('add-row-btn').addEventListener('click', function() {
        rowCount++;
        const newRow = `
            <div class="form-group" id="input-row-${rowCount}">
                <div class="row">
                    <div class="col-md-12">
                        <div class="col-md-3">
                            <label>Nama Motif</label>
                            <select name="motif[]" class="form-control select2">
                                <option value="">-- Pilih Motif --</option>
                                <?php
                                $motif = $database->tampilBarang($con);
                                foreach ($motif as $key => $value) {
                                    echo '<option value="'.$value['id_barang'].'">'.$value['nmr_seri'].' - '.$value['nama_warna'].'</option>';
                                } ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>Point</label>
                            <input type="text" name="point[]" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <button type="button" class="btn btn-danger btn-sm" style="height: 30px; margin-top: 25px;" onclick="removeRow(${rowCount})">
                                <i class="fa fa-minus"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
        // Append the new row to the form container
        document.getElementById('form-container').insertAdjacentHTML('beforeend', newRow);

        // Re-initialize Select2 for the newly added select element
        $('.select2').select2();
    });


    // Function to remove a specific row
    function removeRow(rowId) {
        const rowToRemove = document.getElementById(`input-row-${rowId}`);
        rowToRemove.remove();
    }
</script>
