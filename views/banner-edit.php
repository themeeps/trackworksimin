<?php
if (!defined('website')) {include("index.php");die();}
$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database->detailBanner($con,$kode);
if(!empty($banner)) {
    if($banner == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data berhasil ditambahkan !!",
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
  		<h1>Input banner <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> banner</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="banner.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data"> 	
				<div class="box-body">
					<div class="form-group">
			  			<label>Upload Banner</label>
                        <div class="input-block mb-3">
                            <?php if($data['photo'] == "") { ?>
                                <img src="uploads/no-name.jpg"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            <?php } else { ?>
                                <img src="uploads/banner/<?php echo $data["photo"]; ?>"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            <?php } ?>
                        </div>
                        <br>
                        <input type="file" name="photo" class="form-control" id="image-source1" onchange="previewImage1();" required>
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
