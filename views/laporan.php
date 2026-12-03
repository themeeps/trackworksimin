<?php
if (!defined('website')) {include("index.php");die();}
/************************************************************************************************/
?>

<style>
@media (max-width: 767px) {
  .table-wrap table,
  .table-wrap thead,
  .table-wrap tbody,
  .table-wrap th,
  .table-wrap td,
  .table-wrap tr {
    display: block;
  }
  .table-wrap thead tr {
    position: absolute;
    top: -9999px;
    left: -9999px;
  }
  .table-wrap td {
    border: none;
    border-bottom: 1px solid #eee;
    position: relative;
    padding-left: 50%!important;
    white-space: normal;
    text-align: left;
  }
  .table-wrap td:before {
    position: absolute;
    top: 8px;
    left: 15px;
    width: 45%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    text-align: left;
    font-weight: bold;
  }
  .table-wrap td:first-child {
    padding-top: 17px;
  }
  .table-wrap td:last-child {
    padding-bottom: 16px;
  }
  .table-wrap td:first-child:before {
    top: 17px;
  }
  .table-wrap td:before {
    content: attr(data-title);
  }
  .table tbody tr {
    border-top: 1px solid #ddd;
  }
  .table tbody tr td {
    border: none;
  }
}
</style>

<div class="content-wrapper">
<section class="content-header">
  <h1>
	Laporan 
	<small>Aplikasi Buku Tamu Sekolah</small>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-file-o"></i> Laporan </a></li>
	<li class="active">Detail</li>
  </ol>
</section>

<section class="content">
  <div class="box box-success">
	<div class="box-header with-border">
		<div class="alert alert-info">
			<form class="form-inline" action="" method="POST">
			  <div class="form-group">
				<div class="input-group date">
					<div class="input-group-addon">
						<i class="fa fa-calendar"></i> Mulai
					</div>
					<?php 
					if(!empty($_GET["a"]) && !empty($_GET["b"]))
					{
						echo '
						<input type="text" style="width:100px;" value="'.$_GET["a"].'" data-date-format="yyyy-mm-dd" name="awal" class="form-control" id="datepicker" required>
						';
					}
					else
					{
						echo '
						<input type="text" style="width:100px;" value="'.date("Y-m-d").'" data-date-format="yyyy-mm-dd" name="awal" class="form-control" id="datepicker" required>
						';
					}
					?>				
				</div>
			  </div>
			  <div class="form-group">
				<div class="input-group date">
					<div class="input-group-addon">
						<i class="fa fa-calendar"></i> Akhir
					</div>
					<?php 
					if(!empty($_GET["a"]) && !empty($_GET["b"]))
					{
						echo '
						<input type="text" style="width:100px;" value="'.$_GET["b"].'" data-date-format="yyyy-mm-dd" name="akhir" class="form-control" id="datepicker2" required>
						';
					}
					else
					{
						echo '
						<input type="text" style="width:100px;" value="'.date("Y-m-d").'" data-date-format="yyyy-mm-dd" name="akhir" class="form-control" id="datepicker2" required>
						';
					}
					?>
				</div>
			  </div>
			  <button type="submit" class="btn btn-flat bg-orange"><i class="fa fa-share-square-o"></i> Tampilkan</button>
			  <?php
				if(!empty($_GET["a"]) && !empty($_GET["b"]))
				{
					echo '<a style="text-decoration:none" target="window" href="laporan&print=true&a='.$_GET["a"].'&b='.$_GET["b"].'.php" class="btn btn-flat bg-purple"><i class="fa fa-print"></i> Print</a> ';
					echo '<a style="text-decoration:none" target="window" href="laporan&download=true&a='.$_GET["a"].'&b='.$_GET["b"].'.php" class="btn btn-flat bg-green"><i class="fa fa-download"></i> Download</a>';
				}
			  ?>
			</form>
		</div>
	</div>
	<div class="box-body">
		<?php
		if(!empty($_POST["awal"]) && !empty($_POST["akhir"]))
		{
			$a = mysqli_real_escape_string($con,$_POST["awal"]);
			$b = mysqli_real_escape_string($con,$_POST["akhir"]);
			header("location: laporan&a=$a&b=$b.php");
		}
		if(!empty($_GET["a"]) && !empty($_GET["b"]))
		{
			$a = mysqli_real_escape_string($con,$_GET["a"]);
			$b = mysqli_real_escape_string($con,$_GET["b"]);
			
			echo '
			<div class="table-wrap">
			<table id="example1" class="table table-condensed table-striped table-responsive table-bordered">
			<thead>
				<tr>
					<th>No</th>
					<th>No.Identitas</th>
					<th>Nama Tamu</th>
					<th>Alamat</th>
					<th>Telp</th>
					<th>Bertemu Dengan</th>
					<th>Keperluan</th>
					<th>Tindak Lanjut</th>
					<th>Tanggal Berkunjung</th>
				</tr>
			</thead>
			<tbody>';
			$no=1;
			$query = $database -> daftarTamuByTgl($con,$a,$b);
			foreach($query as $data)
			{
				echo '<tr>';
				echo '<td>'.$no.'</td>';
				echo '<td>'.$data["no_identitas"].'</td>';
				echo '<td>'.$data["nama_tamu"].'</td>';
				echo '<td>'.$data["alamat"].'</td>';
				echo '<td>'.$data["tlp"].'</td>';
				echo '<td>'.$data["bertemu"].'</td>';
				echo '<td>'.$data["keperluan"].'</td>';
				echo '<td>'.$data["tindak_lanjut"].'</td>';
				echo '<td>'.$data["tgl_input"].'</td>';
				echo '</tr>';
				$no++;
			}
			echo '
			</tbody>
			</table>
			</div>
			';
		}
		else
		{
			echo '
			<div class="alert alert-danger">Pilih terlebih dahulu tanggal laporan dari tanggal awal ke tanggal akhir.</div>
			';
		}
		?>		
	</div>
  </div>
</section>
</div>
<script>
$(function() {
  $(".table-wrap").each(function() {
    var nmtTable = $(this);
    var nmtHeadRow = nmtTable.find("thead tr");
    nmtTable.find("tbody tr").each(function() {
      var curRow = $(this);
      for (var i = 0; i < curRow.find("td").length; i++) {
        var rowSelector = "td:eq(" + i + ")";
        var headSelector = "th:eq(" + i + ")";
        curRow.find(rowSelector).attr('data-title', nmtHeadRow.find(headSelector).text());
      }
    });
  });
});
</script>