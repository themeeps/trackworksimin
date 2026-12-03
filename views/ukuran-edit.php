<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailUkuran($con,$kode);

if(!empty($ukuran)) {
    if($ukuran == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data ukuran berhasil diubah !!",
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
                text: "Data ukuran gagal diubah !!",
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
  		<h1>Input Ukuran <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Ukuran</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="ukuran.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>Kategori</label>
			  			<select name="kategori" class="form-control" required>
						  	<option value="<?php echo $data['kategori']; ?>"><?php echo $data['kategori']; ?></option>
							<option value="Arwana">Arwana</option>
							<option value="UNO">UNO</option>
							<option value="ARNA">ARNA</option>
							<option value="Gloria">Gloria</option>
						</select>
					</div>
					<div class="form-group">
			  			<label>Nama Ukuran</label>
			  			<input type="text" name="nama_ukuran" class="form-control" value="<?php echo $data['nama_ukuran']; ?>" required>
					</div>
					<div class="form-group">
			  			<label>Kode Ukuran</label>
			  			<input type="text" name="kode_ukuran" value="<?php echo $data['kode_ukuran']; ?>" class="form-control" required>
						<p style="color:red;font-style:italic">*Contoh : 60x60</p>
					</div>
					<div class="form-group">
			  			<label>Meter</label>
			  			<input type="text" name="meter" value="<?php echo $data['meter']; ?>" class="form-control" required>
					</div>
					<div class="form-group">
			  			<label>Volume</label>
			  			<input type="text" name="volume" value="<?php echo $data['volume']; ?>" class="form-control" required>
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
