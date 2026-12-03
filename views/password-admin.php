<?php
if (!defined('website')) {include("index.php");die();}
?>
<div class="content-wrapper">
<section class="content-header">
  <h1>
	Ganti Password
	<small>Aplikasi Manajemen Pembelian dan Penjualan (PGKAdmin)</small>
  </h1>
  <ol class="breadcrumb">
	<li><a href="#"><i class="fa fa-lock"></i> Ganti Password</a></li>
	<li class="active">Tampilan</li>
  </ol>
</section>

<section class="content">
	<div class="box box-primary">
		<form role="form" action="" method="POST">
			<div class="box-body">
				<div class="form-group">
				  <label>Password Lama</label>
				  <input type="password" name="passLama" class="form-control" autofocus required>
				</div>
				<div class="form-group">
				  <label>Password Baru</label>
				  <input type="password" name="passBaru" class="form-control" required>
				</div>
			</div>
			<div class="box-footer">
				<button type="submit" name="gantipassword" class="btn btn-danger"><i class="fa fa-lock"></i> Ganti Password</button>
			</div>
		</form>
	</div>
</section>
</div>

  

