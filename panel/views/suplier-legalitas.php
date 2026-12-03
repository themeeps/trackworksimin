<?php
    $kode = mysqli_escape_string($con,$_GET["legalitas"]);
    $data = $database -> detailSuplier($con,$kode);
    
    if(!empty($suplier)) {
        if($suplier == 'true')
        {
            echo '
            <script>
                Swal.fire({
                    text: "Data berhasil disimpan !!",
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
                <a href="suplier.php">
                <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">Data Suplier</h6>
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
            <h6>Data Legalitas</h6>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                <div class="form-group">
                        <?php if($data['npwp'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["npwp"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["npwp"]; ?>"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">NPWP</label>
                        <input class="form-control" type="file" name="npwp" autocomplete="off" id="image-source1" onchange="previewImage1();">
                    </div>

                    <div class="form-group">
                        <?php if($data['nib'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview2" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["nib"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["nib"]; ?>"  id="image-preview2" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">NIB</label>
                        <input class="form-control" type="file" name="nib" autocomplete="off" id="image-source2" onchange="previewImage2();">
                    </div>

                    <div class="form-group">
                        <?php if($data['sk'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview3" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["sk"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["sk"]; ?>"  id="image-preview3" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Photo PKS</label>
                        <input class="form-control" type="file" name="sk_usaha" autocomplete="off" id="image-source3" onchange="previewImage3();">
                    </div>

                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit" name="simpan">
                    Simpan <i class="bi bi-arrow-right fz-16 ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>