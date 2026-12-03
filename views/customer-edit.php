<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con,$_GET["edit"]);
$data = $database -> detailCustomer($con,$kode);

if(!empty($customer)) {
    if($customer == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data customer berhasil diubah !!",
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
                text: "Data customer gagal diubah !!",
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
  		<h1>Input Customer <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Customer</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="customer.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">
                <div class="box-body">
                    <div class="form-group">
                        <label>Nomor customer</label>
                        <input type="text" name="nmr_customer" value="<?php echo $data['nmr_customer'] ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Nama customer</label>
                        <input type="text" name="nama_customer" value="<?php echo $data['nama_customer'] ?>" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Cabang</label>
                        <select name="cabang" class="form-control select2" required>
                            <?php
                            echo '<option value="'.$data['kode_cabang'].'">'.ucwords($data['nama_cabang']).'</option>';
                            echo '<option value="">-- Pilih Cabang --</option>';
                            $cabangs = $database->tampilCabang($con);
                            foreach($cabangs as $cabang) {
                                echo '<option value="'.$cabang['kode_cabang'].'">'.ucwords($cabang['nama_cabang']).'</option>';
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
