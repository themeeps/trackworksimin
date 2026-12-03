<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailForecast($con,$kode);

if(!empty($forecast)) {
    if($forecast == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data Rencana Produksi berhasil ditambahkan !!",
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
                text: "Data Rencana Produksi gagal ditambahkan!!",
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
  		<h1>Input Master Periode <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Master Periode</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="<?php echo 'forecast&detail='.$kode.'&token='.$token.'.php'; ?>" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Plant</label>
                        <select name="plant" class="form-control select2" id="keyword2">
                            <option value="<?php echo $data['plant'] ?>"><?php echo $data['plant'] ?></option>
                            <?php
							echo '<option value="">-- Pilih Plant --</option>';
							$plants = $database->tampilPlant($con);
							foreach($plants as $plant) {
								echo '<option value="'.$plant['nama_plant'].'">'.ucwords($plant['nama_plant']).'</option>';
							}
							?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control select2" id="keyword2">
                            <option value="<?php echo $data['bln_forecast'] ?>"><?php echo $data['bln_forecast'] ?></option>
                            <option value="">-- Pilih Bulan --</option>
                            <option value="Januari">Januari</option>
                            <option value="Februari">Februari</option>
                            <option value="Maret">Maret</option>
                            <option value="April">April</option>
                            <option value="Mei">Mei</option>
                            <option value="Juni">Juni</option>
                            <option value="Juli">Juli</option>
                            <option value="Agustus">Agustus</option>
                            <option value="September">September</option>
                            <option value="Oktober">Oktober</option>
                            <option value="November">November</option>
                            <option value="Desember">Desember</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tahun</label>
                        <input type="text" name="tahun" class='form-control datepickerthn' value="<?php echo $data['thn_forecast']; ?>" placeholder="Tahun" autocomplete="off">
                    </div>
					<div class="form-group">
                        <label>Motif</label>
                        <select name="motif[]" class="form-control select2" multiple required>
                        <?php
                            $queryBarang = $database->tampilBarang($con);
                            echo "<option>-- Pilih Motif --</option>";
                            foreach ($queryBarang as $barang) {
                                $QueryForecastMotif = mysqli_query($con, "SELECT id_barang FROM tbl_forecast_detail WHERE id_barang = '$barang[id_barang]' AND id_forecast = '$kode'");

                                if(mysqli_num_rows($QueryForecastMotif) > 0) {
                                    echo "<option value='".$barang['id_barang']."' selected>".$barang['nmr_seri']." - ".strtoupper($barang['nama_warna'])."</option>";
                                } else {
                                    echo "<option value='".$barang['id_barang']."'>".$barang['nmr_seri']." - ".strtoupper($barang['nama_warna'])."</option>";
                                }
                            }
                        ?>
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