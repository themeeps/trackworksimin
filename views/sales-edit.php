<?php
if (!defined('website')) {include("index.php");die();}

$kode = pg_escape_string($con,$_GET["edit"]);
$data = $database -> detailsales($con,$kode);

if(!empty($sales)) {
    if($sales == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data sales berhasil diubah !!",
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
                text: "Data sales gagal diubah !!",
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
  		<h1>Input Sales <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Sales</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="sales.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>Kode Sales</label>
			  			<input type="text" name="kode_sales" class="form-control" value="<?php echo $data['kode_sales']; ?>" required>
					</div>
                    <div class="form-group">
                        <label>Nama Sales</label>
                        <input type="text" name="nama_sales" class="form-control" value="<?php echo $data['nama_sales']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            <option value="<?php echo $data['status']; ?>"><?php echo $data['status']; ?></option>
                            <option>-- Pilih Status --</option>
                            <option value="Aktif">Aktif</option>
                            <option value="Non Aktif">Non Aktif</option>
                        </select>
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
