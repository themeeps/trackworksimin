<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailForecast($con,$kode);
?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Master Periode <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Periode</a></li>
			<li class="active">Detail</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="<?php echo $BaseUrl; ?>/forecast.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">
			<div class="box-body">	
				<div class="row">
				  	<div class="col-md-12">
					  	<table class="table table-striped">
							<tr>
								<td style="width:150px;font-weight:bold">Bulan</td>
								<td> : <?php echo $data["bln_forecast"]; ?></td>
							</tr>
							<tr>
								<td style="width:150px;font-weight:bold">Tahun</td>
								<td> : <?php echo $data["thn_forecast"]; ?></td>
							</tr>
							<tr>
								<td style="width:150px;font-weight:bold">User</td>
								<td> : <?php echo ucwords($data["user_created"]); ?></td>
							</tr>
							<tr>
								<td style="width:150px;font-weight:bold">Created</td>
								<td> : <?php echo $data["created_at"]; ?></td>
							</tr>
							<tr>
								<td style="width:150px;font-weight:bold">Updated</td>
								<td> : <?php echo $data["updated_at"]; ?></td>
							</tr>
						</table>
				  	</div>
				</div>

                <div class="row">
					<div class="col-md-12">
						<div class="table-wrap">
		                    <table id="example3" class="table table-condensed table-striped table-responsive table-bordered">
		                        <thead>
		                            <tr>
		                                <th>No</th>
		                                <th>Plant</th>
		                                <th>Bulan</th>
                                        <th>Tahun</th>
										<th>Detail</th>
										<th>Edit</th>
										<th>Delete</th>
		                            </tr>
		                        </thead>
		                        <tbody>
		                            <?php
		                            $no=1;
		                            $query1 = $database -> tampilForcastPlant($con,$data['user_created'],$data['bln_forecast'],$data['thn_forecast']);
		                            foreach($query1 as $barang)
		                            {
		                                echo '<tr>';
		                                echo '<td>'.$no.'</td>';
		                                echo '<td>'.$barang["plant"].'</td>';
		                                echo '<td>'.$barang["bln_forecast"].'</td>';
										echo '<td>'.$barang["thn_forecast"].'</td>';
										echo '<td><a href="'.$BaseUrl.'/forecast&detail-plant='.$barang["id_forecast"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-blue">Detail</a></td>';
										echo '<td><a href="'.$BaseUrl.'/forecast&edit='.$barang["id_forecast"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-green">Edit</a></td>';
										echo '<td><a href="'.$BaseUrl.'/forecast&detail-plant='.$barang["id_forecast"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-red">Hapus</a></td></tr>';
		                                $no++;
		                            }
		                            ?>
		                        </tbody>
		                    </table>
		                </div>
		            </div>
				</div>
			</div>
		</div>
	</section>
</div>