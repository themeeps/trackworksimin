<?php
if (!defined('website')) {include("index.php");die();}

if(!empty($customer)) {
    if($customer == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data customer berhasil ditambahkan !!",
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
                text: "Data customer gagal ditambahkan!!",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
}

// Ambil ID terakhir dari tabel customer
$query_last_id = "SELECT MAX(nmr_customer) AS nomor FROM `tbl_customer` WHERE nmr_customer NOT IN (999999,777777);";
$result_last_id = mysqli_query($con, $query_last_id);
$last_id = mysqli_fetch_assoc($result_last_id)['nomor'];
$next_customer_code = $last_id + 1; // Misalnya, ID berikutnya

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
                        <input type="text" name="nmr_customer" class="form-control" value="<?php echo $next_customer_code; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Nama customer</label>
                        <input type="text" name="nama_customer" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Cabang</label>
                        <select name="region" class="form-control select2" required>
                            <?php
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
					<button type="submit" name="simpan" class="btn btn-md btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>
