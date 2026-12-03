<?php
if (!defined('website')) {include("index.php");die();}

if(!empty($toko)) {
    if($toko == 'true')
    {
        echo '
        <script>
            swal({
                text: "Data Users berhasil ditambahkan !!",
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
                text: "Data Users gagal ditambahkan!!",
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
                                echo '<option value="'.$cabang['kode_cabang'].'">'.strtoupper($cabang['nama_cabang']).'</option>';
                            }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Nama Customer</label>
                        <select class="me-sm-2 default-select form-control wide select2" name="customer" id="toko">
                            <option>-- Pilih Customer --</option>
                        </select>
                    </div>
					<div class="form-group">
			  			<label>Usersname</label>
			  			<input type="text" name="username" class="form-control" required>
					</div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="me-sm-2 default-select form-control wide" name="status" id="inlineFormCustomSelect" required />
                            <option value="Aktif"> Aktif </option>
                            <option value="Non Aktif"> Non Aktif </option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Admin</label>
                        <select class="form-control select2" name="admin_at[]" multiple />
                            <?php
                                $tampil_user = $database->tampilUsers($con);
                                foreach ($tampil_user as $row) {
                                    echo '<option value="'.$row['username'].'">'.$row['username'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Customer Group</label>
                        <select class="form-control select2" name="customer_group[]" multiple />
                            <option>-- Pilih Customer --</option>
                            <?php
                                $result = $database->tampilCustomer($con);
                                foreach ($result as $row) {
                                    echo '<option value="'.$row['id_customer'].'">['.$row['nmr_customer'].'] '.$row['nama_customer'].' '.$row['kd_daerah'].'</option>';
                                }
                            ?>
                        </select>
                    </div>
				</div>
				<div class="box-footer">
					<button type="submit" name="simpan" class="btn btn-lg btn-danger"><i class="fa fa-edit"></i> Simpan</button>
				</div>
			</form>
		</div>
		<div class="callout callout-info">
			<p>Isilah data dengan benar, sesuai dengan petunjuk administrator maupun manajemen perusahaan.</p>
		</div>
	</section>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {

        $("#daerah").change(function() {

            $('#toko').after('<span class="loading"></span>');
            $('#toko').load('act_toko_user.php?daerah=' + $(this).val(),function(responseTxt,statusTxt,xhr)
            {
            if(statusTxt=="success")
                $('.loading').remove();
            });
            return false;
            
        });
    });
</script>