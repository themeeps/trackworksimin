<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailwarna($con,$kode);

if(!empty($warna)) {
    if($warna == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data warna berhasil diubah !!",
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
                text: "Data warna gagal diubah !!",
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
  		<h1>Input Warna <small>Aplikasi Manajemen Pembelian dan Penjualan (PGKAdmin)</small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Warna</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="warna.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>Nama Warna</label>
			  			<input type="text" name="nama_warna" class="form-control" value="<?php echo $data['nama_warna']; ?>" required>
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
