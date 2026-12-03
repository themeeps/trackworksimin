<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailRegion($con,$kode);

if(!empty($region)) {
    if($region == 'true')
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
  		<h1>Input Region <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Region</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="region.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>Kode Region</label>
			  			<input type="text" name="kode_region" class="form-control" value="<?php echo $data['kode_region']; ?>" required>
					</div>
					<div class="form-group">
			  			<label>Nama Region</label>
			  			<input type="text" name="nama_region" class="form-control" value="<?php echo $data['nama_region']; ?>" required>
					</div>
					<div class="form-group">
			  			<label>Status</label>
						<select name="status" required class="form-control">
							<option value="CSA" <?php if($data['status'] == 'CSA') {echo "selected";} ?>>CSA</option>
							<option value="NCSA" <?php if($data['status'] == 'NCSA') {echo "selected";} ?>>NCSA</option>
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
