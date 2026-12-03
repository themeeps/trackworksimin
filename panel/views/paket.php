
<!-- Header Area-->
<div class="header-area" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div class="header-content header-style-four position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button">
                <a href="home.php">
                <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">List Paket</h6>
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

<div class="page-content-wrapper py-3" id="elementsSearchList">
    <div class="container">
        <div class="affan-element-item">
            <?php
                $banner = $database->tampilBanner($con);
                foreach ($banner as $b) {
                    echo '
                        <div class="element-heading-wrapper mb-2">
                            <a href="../uploads/banner/'.$b['photo'].'" data-fancybox="gallery"><img src="../uploads/banner/'.$b['photo'].'" alt="" class="img-thumbnail"></a>
                        </div>
                    ';  
                }
            ?>
        </div>
    </div>
</div>