<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailCabang($con,$kode);

if(!empty($cabang)) {
    if($cabang == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data berhasil diubah !!",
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
                text: "Data gagal diubah !!",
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
  		<h1>Input Cabang <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Cabang</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="cabang.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>Kode Cabang</label>
			  			<input type="text" name="kode_cabang" value="<?php echo $data['kode_cabang'] ?>" class="form-control" required>
					</div>
					<div class="form-group">
			  			<label>Nama Cabang</label>
			  			<input type="text" name="nama_cabang" class="form-control" value="<?php echo $data['nama_cabang'] ?>" required>
					</div>
					<div class="form-group">
			  			<label>Region</label>
			  			<select name="region" class="form-control select2" required>
							<?php
							echo '<option value="'.$data['kode_region'].'">'.ucwords($data['nama_region']).'</option>';
							echo '<option value="">-- Pilih Region --</option>';
							$regions = $database->tampilRegion($con);
							foreach($regions as $region) {
								echo '<option value="'.$region['kode_region'].'">'.ucwords($region['nama_region']).'</option>';
							}
							?>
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
