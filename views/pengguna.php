<?php
if (!defined('website')) {include("index.php");die();}

//tambah data
if(!empty($_GET["tambahdata"]) && md5($_SESSION["userapp"]) == $_GET["tambahdata"])
{
	echo '
	<div class="content-wrapper">
	<section class="content-header">
	  <h1>
		Tambah Pengguna 
		<small>Aplikasi Buku Tamu Sekolah</small>
	  </h1>
	  <ol class="breadcrumb">
		<li><a href="pengguna.php"><i class="fa fa-users"></i> Data Pengguna</a></li>
		<li class="active">Tambah</li>
	  </ol>
	</section>

	<section class="content">
	  <div class="box">
		<div class="box-header with-border">
		  <h3 class="box-title"></h3>
		  <div class="box-tools pull-right">
			<a href="pengguna.php" class="btn btn-sm btn-default"><i class="fa fa-backward"></i> Kembali</a>
		  </div>
		</div>
		<div class="box-body">
		<form role="form" action="" method="POST">	
			<div class="form-group">
			  <label>Username</label>
			  <input type="text" name="username" class="form-control" autofocus required>
			</div>
			<div class="form-group">
			  <label>Nama Administrator</label>
			  <input type="text" name="nama" class="form-control" required>
			</div>
			<div class="form-group">
			  <label>Password</label>
			  <input type="password" name="password" class="form-control" required>
			</div>
			<div class="form-group">
			  <label>Role Dalam Aplikasi</label>
			  <select name="status" class="form-control">
				<option value="0">PETUGAS</option>
				<option value="1">ADMINISTRATOR</option>
			  </select>
			</div>

			<button type="submit" name="tambah" class="btn btn-danger"><i class="fa fa-plus"></i> Tambah Pengguna</button>
			
		</form>
		</div>
	  </div>
	</section>
	</div>
	';
}
//edit data
else if(!empty($_GET["editdata"]))
{
	$kode = mysqli_escape_string($con,$_GET["editdata"]);
	$data = $database -> detailPengguna($con,$kode);
	
	if($data["status"] == "1")
	{
		$role = "ADMINISTRATOR";
	}
	if($data["status"] == "0")
	{
		$role = "PETUGAS";
	}
	
	echo '
	<div class="content-wrapper">
	<section class="content-header">
	  <h1>
		Edit Pengguna 
		<small>Aplikasi Buku Tamu Sekolah</small>
	  </h1>
	  <ol class="breadcrumb">
		<li><a href="pengguna.php"><i class="fa fa-users"></i> Data Pengguna</a></li>
		<li class="active">Edit</li>
	  </ol>
	</section>

	<section class="content">
	  <div class="box">
		<div class="box-header with-border">
		  <h3 class="box-title"></h3>
		  <div class="box-tools pull-right">
			<a href="pengguna.php" class="btn btn-sm btn-default"><i class="fa fa-backward"></i> Kembali</a>
		  </div>
		</div>
		<div class="box-body">
		<form role="form" action="" method="POST">	
			<div class="form-group">
			  <label>Username</label>
			  <input type="text" name="username" value="'.$data["username"].'" class="form-control" autofocus required>
			</div>
			<div class="form-group">
			  <label>Nama Admin</label>
			  <input type="text" name="nama" value="'.$data["nama_user"].'" class="form-control" required>
			</div>
			<div class="form-group">
			  <label>Password</label>
			  <input type="password" name="password" class="form-control">
			  <small>Kosongi Jika tidak berubah</small>
			</div>
			<div class="form-group">
			  <label>Role Dalam Aplikasi</label>
			  <select name="status" class="form-control">
				<option value="'.$data["status"].'">'.$role.'</option>
				<option value="0">PETUGAS</option>
				<option value="1">ADMINISTRATOR</option>
			  </select>
			</div>

			<button type="submit" name="edit" class="btn btn-danger"><i class="fa fa-pencil"></i> Edit Pengguna</button>
			
		</form>
		</div>
	  </div>
	</section>
	</div>
	';
}
//delete data
else if(!empty($_GET["hapusdata"]))
{
	$kode = mysqli_escape_string($con,$_GET["hapusdata"]);
	$hapus = $database -> adminHapus($con,$kode);
}
else
{
?>
	<div class="content-wrapper">
	<section class="content-header">
	  <h1>
		Management Pengguna 
		<small>Aplikasi Buku Tamu Sekolah</small>
	  </h1>
	  <ol class="breadcrumb">
		<li><a href="#"><i class="fa fa-users"></i> Data Pengguna</a></li>
		<li class="active">Daftar</li>
	  </ol>
	</section>

	<section class="content">
	  <div class="box">
		<div class="box-header with-border">
		  <h3 class="box-title"></h3>
		  <div class="box-tools pull-right">
			<a href="pengguna&tambahdata=<?php echo md5("$_SESSION[userapp]");?>.php" class="btn btn-sm btn-default"><i class="fa fa-plus"></i> Tambah Pengguna</a>
		  </div>
		</div>
		<div class="box-body">
			<div class="table-responsive">
			<table class="table table-condensed table-striped table-responsive table-bordered">
				<thead>
					<tr>
						<th>No</th>
						<th>Username</th>
						<th>Nama User</th>
						<th>Role</th>
						<th>Edit</th>
						<th>Hapus</th>
					</tr>
				</thead>
				<tbody>
				<?php
				$no=1;
				$query = $database -> daftarPengguna($con);
				foreach($query as $data)
				{
					if($data["status"] == "1")
					{
						$role = "ADMINISTRATOR";
					}
					if($data["status"] == "0")
					{
						$role = "PETUGAS";
					}
					echo '
					<tr>
						<td>'.$no.'</td>
						<td>'.$data["username"].'</td>
						<td>'.$data["nama_user"].'</td>
						<td>'.$role.'</td>
						<td style="width:50px;">
							<a href="pengguna&editdata='.md5($data["id_user"]).'.php" class="btn btn-sm btn-flat bg-purple"><i class="fa fa-pencil"></i> Edit</a>
						</td>
						<td style="width:50px;">
							<a onclick="return confirm(\'Apakah anda yakin ingin menghapus data ini ?\');" href="pengguna&hapusdata='.md5($data["id_user"]).'.php" class="btn btn-sm btn-flat bg-red"><i class="fa fa-trash"></i> Hapus</a>
						</td>
					</tr>
					';
					$no++;
				}
				?>
				</tbody>
			</table>
			</div>
		</div>
	  </div>
	</section>
	</div>
<?php
}
?>

