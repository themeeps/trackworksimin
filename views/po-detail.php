<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["detail"]);
$data = $database -> detailPo($con,$kode);
?>

<div class="content-wrapper">
	<section class="content-header">
  		<h1>Detail Master PO <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master PO</a></li>
			<li class="active">Detail</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="<?php echo $BaseUrl; ?>/po.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">
			<div class="box-body">	
				<div class="row">
				  	<div class="col-md-12">
					  	<table class="table table-striped">
							<tr>
								<td style="width:150px;font-weight:bold">Bulan</td>
								<td> : <?php echo $data["bln_po"]; ?></td>
							</tr>
							<tr>
								<td style="width:150px;font-weight:bold">Tahun</td>
								<td> : <?php echo $data["thn_po"]; ?></td>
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
						<div class="table-nowrap">
							<div class="overflow-auto">
			                    <table id="example3" class="table table-condensed table-striped table-responsive table-bordered">
			                        <thead>
			                            <tr>
			                                <th>No</th>
			                                <th>Nama Customer</th>
			                                <th>Bulan</th>
	                                        <th>Tahun</th>
											<th>Tujuan</th>
											<th>Detail</th>
											<th>Edit</th>
											<th>Delete</th>
			                            </tr>
			                        </thead>
			                        <tbody>
			                            <?php
			                            $no=1;
			                            $query1 = $database -> tampilPoCustomer($con,$data['user_created'],$data['bln_po'],$data['thn_po']);
			                            foreach($query1 as $cust)
			                            {
			                                echo '<tr>';
			                                echo '<td>'.$no.'</td>';
			                                echo '<td>'.$cust["nama_customer"].'</td>';
			                                echo '<td>'.$cust["bln_po"].'</td>';
											echo '<td>'.$cust["thn_po"].'</td>';
											echo '<td>'.$cust["tujuan"].'</td>';
											echo '<td><a href="'.$BaseUrl.'/po&detail-plant='.$cust["id_po"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-blue">Detail</a></td>';
											echo '<td><a href="'.$BaseUrl.'/po&edit='.$cust["id_po"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-green">Edit</a></td>';
											echo '<td><a href="'.$BaseUrl.'/po&detail-plant='.$cust["id_po"].'&token='.$token.'.php" class="btn btn-sm btn-flat bg-red">Hapus</a></td></tr>';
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
		</div>
	</section>
</div>