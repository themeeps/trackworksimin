<?php
if (!defined('website')) {include("index.php");die();}

$kode = mysqli_real_escape_string($con, $_GET['edit']);
$data = $database->detailUserToko($con,$kode);
if(!empty($toko)) {
    if($toko == 'true')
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
  		<h1>Input User Toko <small><?php echo $subtitle; ?></small></h1>
		<ol class="breadcrumb">
			<li><a href="#"><i class="fa fa-book"></i> User Toko</a></li>
			<li class="active">Input</li>
  		</ol>
	</section>

	<section class="content">
		<p><a href="user-toko.php" class="btn btn-lg btn-block btn-flat btn-warning"><i class="fa fa-backward"></i> Kembali</a></p>
		<div class="box box-success">		
			<form role="form" action="" method="POST">	
				<div class="box-body">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Daerah</label>
                        <select name="daerah" id="daerah" class="form-control select2" style="width:100%">
                            <?php
                            echo '<option value="">-- Pilih Daerah --</option>';
                            $cabangs = $database->tampilCabang($con);
                            foreach($cabangs as $cabang) {
                                if($data['kd_daerah'] == $cabang['kode_cabang']) { $selected = "selected"; } else { $selected = ""; }
                                echo '<option value="'.$cabang['kode_cabang'].'" '.$selected.'>'.strtoupper($cabang['nama_cabang']).'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Customer</label>
                        <select class="me-sm-2 default-select form-control wide select2" name="customer" id="inlineFormCustomSelect">
                            <option>-- Pilih Customer --</option>
                            <?php
                            if($data['id_customer'] == "0") {
                                echo '<option value="'.$row['id_customer'].'" selected>GUDANG</option>';
                            }
                            $result = $database->tampilCustomer($con);
                            foreach ($result as $row) {
                                if($data['id_customer'] == $row['id_customer']) { $selected = "selected"; } else { $selected = ""; }
                                echo '<option value="'.$row['id_customer'].'" '.$selected.'>'.$row['nama_customer'].'</option>';
                            }
                            ?>
                        </select>
                    </div>
					<div class="form-group">
			  			<label>Usersname</label>
			  			<input type="text" name="username" class="form-control" value="<?php echo $data['username']; ?>" required>
					</div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" autocomplete="off">
                        <p>* Kosongkan jika tidak ingin mengubah password</p>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="me-sm-2 default-select form-control wide" name="status" id="inlineFormCustomSelect" required />
                            <option value="Aktif" <?php if($data['status'] == 'Aktif') { echo "selected"; } ?>> Aktif </option>
                            <option value="Non Aktif" <?php if($data['status'] == 'Non Aktif') { echo "selected"; } ?>> Non Aktif </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Admin</label>
                        <select class="form-control select2" name="admin_at[]" multiple />
                            <?php
                                $admin_at_existing = explode(", ", $data['admin_at']); // Misalnya "rudi, adi"

                                $tampil_user = $database->tampilUsers($con);
                                foreach ($tampil_user as $row) {
                                    // Periksa apakah user sudah ada dalam admin_at yang dipilih
                                    $selected = in_array($row['username'], $admin_at_existing) ? 'selected' : '';
                                    echo '<option value="' . $row['username'] . '" ' . $selected . '>' . $row['username'] . '</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Customer Group</label>
                        <select class="form-control select2" name="customer_group[]" multiple />
                            <option>-- Pilih Customer --</option>
                            <?php
                                $customer_group_existing = explode(", ", $data['customer_group']); // Misalnya "rudi, adi"

                                $result = $database->tampilCustomer($con);
                                foreach ($result as $row) {
                                    // Periksa apakah user sudah ada dalam admin_at yang dipilih
                                    $selected = in_array($row['id_customer'], $customer_group_existing) ? 'selected' : '';
                                    echo '<option value="'.$row['id_customer'].'" '.$selected.'>['.$row['nmr_customer'].'] '.$row['nama_customer'].' '.$row['kd_daerah'].'</option>';
                                }
                            ?>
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
