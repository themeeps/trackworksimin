<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailBarang($con,$kode);
?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Barang <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Barang</a></li>
			<li class="active">Detail</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="<?php echo $BaseUrl; ?>/barang.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">
			<div class="box-body">	
				<div class="row">
				  	<div class="col-md-12">
					  	<table class="table table-striped">
							<tr>
								<td style="width:150px;">Nama Barang</td>
								<td> : <?php echo $data["nmr_seri"]; ?></td>
							</tr>
							<tr>
								<td>Brand</td>
								<td> : <?php echo $data["kategori"]; ?></td>
							</tr>
							<tr>
								<td>Ukuran</td>
								<td> : <?php echo $data["nama_ukuran"]; ?></td>
							</tr>
							<tr>
								<td>Tipe</td>
								<td> : <?php echo $data["nama_tipe"]; ?></td>
							</tr>
							<tr>
								<td>Warna</td>
								<td> : <?php echo $data["nama_warna"]; ?></td>
							</tr>
						</table>
				  	</div>
				</div>
			</div>
		</div>
	</section>
</div>