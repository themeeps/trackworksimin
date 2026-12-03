<?php
if(isset($_POST["simpan"])){

    $passBaru   = md5($_POST["pass1"]);
    $passLama   = md5($_POST["pass2"]);
    
    if($_POST["pass1"] == $_POST["pass2"]){   
        
        $edit       = mysqli_query($con,"UPDATE tbl_pic SET password = '$passBaru' WHERE id_pic = '$_SESSION[userId]'");

        if($edit){
            echo '
        <script>
            Swal.fire({
                text: "Password berhasil diubah !!",
                icon: "success",
                type: "success"
            }).then(function() {
                window.location = "password.php";
            })
        </script>
        ';
        }
    }

    else {
        echo '
        <script>
            Swal.fire({
                text: "Password gagal di ubah !!",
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
                <h6 class="mb-0">Ubah Password</h6>
            </div>

            <!-- User Profile-->
            <div class="user-profile-wrapper">
                <a class="user-profile-trigger-btn" href="#">
                <img src="assets/img/user.png" alt="">
                </a>
            </div>
        </div>
    </div>
</div>

<div class="page-content-wrapper py-3">
    <!-- Element Heading -->
    <div class="container">
        <div class="element-heading">
            <h6>Ubah Password</h6>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label class="form-label" for="exampleInputText">Password Baru</label>
                        <input type="text" placeholder="" name="pass1" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Konfirmasi Password Baru</label>
                        <input type="email" placeholder="" name="pass2" class="form-control" required>
                    </div>

                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit" name="simpan">
                    Simpan <i class="bi bi-arrow-right fz-16 ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
