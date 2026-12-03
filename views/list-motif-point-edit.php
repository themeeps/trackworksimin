<?php
if (!defined('website')) { include("index.php"); die(); }

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailListPoint($con,$kode);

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
        <h1>Edit List Motif Point <small><?php echo $subtitle; ?></small></h1>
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
                    <div class="box-body">
                        <div class="form-group">
                            <label>Motif</label>
                            <input type="text" name="nama_tipe" class="form-control" value="<?php echo $data['motif'].' '.$data['warna']; ?>" readonly required>
                        </div>
                        <div class="form-group">
                            <label>Point</label>
                            <input type="text" name="point" class="form-control" value="<?php echo $data['point']; ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="status" class="form-control" required>
                                <option value="Aktif" <?php if($data['status'] == 'Aktif') { echo 'selected'; } ?>>Aktif</option>
                                <option value="Tidak Aktif" <?php if($data['status'] == 'Tidak Aktif') { echo 'selected'; } ?>>Non-Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    <button type="submit" name="ganti" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Simpan</button>
                </div>
            </form>
        </div>
        <div class="callout callout-info">
            <p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
        </div>
    </section>
</div>
