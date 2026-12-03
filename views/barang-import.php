<?php
if (!defined('website')) {include("index.php");die();}

if(!empty($barang)) {
    if($barang == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data barang berhasil ditambahkan !!",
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
                text: "Data barang gagal ditambahkan!!",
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
  		<h1>Import Barang <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Barang</a></li>
			<li class="active">Import</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="barang.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>

        <div class="box box-warning">
            <div class="box-header with-border">
                <h3 class="box-title">Warning</h3>
            </div>
            <div class="box-body">
                Contoh file import <a href="" style="font-weight:bold;color:red">Download Disini</a>
            </div>
        </div>

		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
					<div class="form-group">
			  			<label>File Upload</label>
			  			<input type="file" name="file" class="form-control" onkeyup="this.value = this.value.toUpperCase()" autocomplete="off" required>
					</div>
				</div>
				<div class="box-footer">
					<button type="submit" name="import" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>
