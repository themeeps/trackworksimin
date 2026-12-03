<?php
$query = mysqli_query($con,"SELECT * FROM tbl_pic WHERE id_pic = '$_SESSION[userId]'");
$data = mysqli_fetch_array($query);

if(isset($_POST['simpan'])) {

    $nama_pic = mysqli_real_escape_string($con,$_POST['nama_pic']);
    $telp_pic = mysqli_real_escape_string($con,$_POST['telp_pic']);
    $username = mysqli_real_escape_string($con,$_POST['username']);
    $alamat_pic = mysqli_real_escape_string($con,$_POST['alamat_pic']);

    $update = mysqli_query($con,"UPDATE tbl_pic SET nama_pic = '$nama_pic', telp_pic = '$telp_pic', username = '$username', alamat_pic = '$alamat_pic' WHERE id_pic = '$_SESSION[userId]'");

    if($update)
    {
        echo '
        <script>
            Swal.fire({
                text: "Data berhasil diubah !!",
                icon: "success",
                type: "success"
            }).then(function() {
                window.location = "akun.php";
            })
        </script>
        ';
    }
    else    
    {
        echo '
        <script>
            Swal.fire({
                text: "Data gagal disimpan !!",
                icon: "error",
                type: "error"
            });
        </script>
        ';
    }
    
}
?>

<!-- Header Area-->
<div class="header-area" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div class="header-content header-style-four position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button">
                <a href="pengaturan.php">
                <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">Ubah Profil</h6>
            </div>

            <!-- User Profile-->
            <div class="user-profile-wrapper">
                <a class="user-profile-trigger-btn" href="#">
                <img src="assets/img/bg-img/20.jpg" alt="">
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-content-wrapper py-3">
    <!-- Element Heading -->
    <div class="container">
        <div class="element-heading">
            <h6>Ubah Profil</h6>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label" for="exampleInputText">Nama PIC</label>
                        <input class="form-control" type="text" name="nama_pic" value="<?= $data['nama_pic'] ?>" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">No Telepon</label>
                        <input class="form-control" type="number" name="telp_pic" value="<?= $data['telp_pic'] ?>" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Username</label>
                        <input class="form-control" type="text" name="username" value="<?= $data['username'] ?>" autocomplete="off" required readonly>                    
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Alamat</label>
                        <textarea name="alamat_pic" class="form-control" autocomplete="off"><?= $data['alamat_pic'] ?></textarea>
                    </div>

                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit" name="simpan">
                    Simpan <i class="bi bi-arrow-right fz-16 ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>