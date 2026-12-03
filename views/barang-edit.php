<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailBarang($con,$kode);

if(!empty($barang)) {
    if($barang == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data barang berhasil diubah !!",
                icon: "success",
                type: "success"
            });
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            swal({
                text: "Data barang gagal diubah !!",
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
  		<h1>Input Barang <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Barang</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="barang.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" name="nama_barang" value="<?php echo $data['nmr_seri']; ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Warna</label>
                        <select name="warna" class="form-control select2" required>
                            <?php
                                echo '<option value="'.$data['id_warna'].'">'.$data['nama_warna'].'</option>';
                                echo '<option value="">Pilih Warna</option>'; 
                                $qWarna = $database -> tampilWarna($con);
                                foreach($qWarna as $warna)
                                {
                                    echo '<option value="'.$warna["id_warna"].'"> '.$warna['nama_warna'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Ukuran</label>
                        <select name="ukuran" class="form-control select2" required>
                            <?php
                                echo '<option value="'.$data['id_ukuran'].'">'.$data['nama_ukuran'].'</option>';
                                echo '<option value="">Pilih Ukuran</option>';
                                $qUkuran = $database -> tampilUkuran($con);
                                foreach($qUkuran as $ukuran)
                                {
                                    echo '<option value="'.$ukuran["id_ukuran"].'"> '.$ukuran['nama_ukuran'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipe</label>
                        <select name="tipe" class="form-control select2" required>
                            <?php
                                echo '<option value="'.$data['id_tipe'].'">'.$data['nama_tipe'].'</option>';
                                echo '<option value="">Pilih Tipe</option>';
                                $qTipe = $database -> tampilTipe($con);
                                foreach($qTipe as $tipe)
                                {
                                    echo '<option value="'.$tipe["id_tipe"].'"> '.$tipe['nama_tipe'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tipe</label>
                        <select name="is_valid" class="form-control select2" required>
                            <option value="valid"  <?php if($data['is_valid'] == 'valid') { echo 'selected'; } ?>>Valid</option>
                            <option value="invalid" <?php if($data['is_valid'] == 'invalid') { echo 'selected'; } ?>>Invalid</option>
                        </select>
                    </div>
				</div>
				<div class="box-footer">
					<button type="submit" name="ganti" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>
