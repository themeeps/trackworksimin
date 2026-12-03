<?php
if (!defined('website')) {include("index.php");die();}
$kode = mysqli_escape_string($con,$_GET["edit"]);
$data = $database -> detailUsers($con,$kode);

if(!empty($users)) {
    if($users == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data Users berhasil diubah !!",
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
                text: "Data Users gagal diubah!!",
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
  		<h1>Input Users <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> Users</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="users.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama_user" class="form-control" value="<?php echo $data['fullname']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" class="form-control" value="<?php echo $data['email']; ?>" required>
                    </div>
					<div class="form-group">
			  			<label>Usersname</label>
			  			<input type="text" name="username" value="<?php echo $data['username']; ?>" class="form-control" required>
					</div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" autocomplete="off">
                        <p style="font-size:12px">* Kosongkan Password jika tidak diubah</p>
                    </div>
                    <div class="form-group">
                        <label>Role</label>
                        <select class="me-sm-2 default-select form-control wide" name="role" id="inlineFormCustomSelect">
                            <option value="<?php echo $data['role']; ?>"><?php echo ucwords($data['role']); ?></option>
                            <option>-- Pilih Role --</option>
                            <option value="SA"> SA </option>
                            <option value="USER"> USER </option>
                            <option value="MKT"> MKT </option>
                            <option value="ANALYST"> ANALYST </option>
                            <option value="Plant 1">Plant 1</option>
                            <option value="Plant 2">Plant 2</option>
                            <option value="Plant 3">Plant 3</option>
                            <option value="Plant 4">Plant 4</option>
                            <option value="Plant 5">Plant 5</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="me-sm-2 default-select form-control wide" name="status" id="inlineFormCustomSelect" required />
                            <option value="<?php echo $data['status']; ?>"><?php echo ucwords($data['status']); ?></option>
                            <option value="Aktif"> Aktif </option>
                            <option value="Non Aktif"> Non Aktif </option>
                        </select>
                    </div>
				</div>
				<div class="box-footer">
					<button type="submit" name="ganti" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>
