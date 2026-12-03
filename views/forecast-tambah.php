<?php
if (!defined('website')) {include("index.php");die();}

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
		<p><a href="forecast.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST" enctype="multipart/form-data">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Plant</label>
                        <select name="plant" class="form-control select2" id="keyword2">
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
                        <select name="bulan" class="form-control select2" id="keyword2" required>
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
                        <input type="text" name="tahun" class='form-control datepickerthn' placeholder="Tahun" autocomplete="off">
                    </div>
					<div class="form-group">
                        <label>Motif</label>
                        <select name="motif[]" class="form-control select2" multiple required>
                        <?php
                            $query = $database->tampilBarang($con);
                            echo "<option>-- Pilih Motif --</option>";
                            foreach ($query as $barang) {
                                echo "<option value='".$barang['id_barang']."'>".$barang['nmr_seri']." - ".strtoupper($barang['nama_warna'])."</option>";
                            }
                        ?>
                        </select>
                    </div>
				</div>
				<div class="box-footer">
					<button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>