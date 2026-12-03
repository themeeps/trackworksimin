<!-- Header Area -->
<?php
    $kode = mysqli_escape_string($con,$_GET["detail"]);
    $data = $database -> detailPO($con,$kode);
?>

<!-- Header Area-->
<div class="header-area" id="headerArea">
    <div class="container">
        <!-- Header Content-->
        <div class="header-content header-style-four position-relative d-flex align-items-center justify-content-between">
            <!-- Back Button-->
            <div class="back-button">
                <a href="po.php">
                <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">Detail Point</h6>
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
    <!-- Pagination -->
    <div class="shop-pagination pb-3">
        <div class="container">
            <div class="card">
                <div class="card-body p-2">
                    <div class="chat-search-box">
                        <!-- Search Form -->
                        <form action="#">
                            <div class="input-group">
                                <span class="input-group-text" id="search-btn" onclick="getresult('getresult-po.php')">
                                <i class="bi bi-search"></i>
                                </span>
                                <input type="hidden" id="status" value="<?php echo isset($_GET['sts']) ? $_GET['sts'] : ''; ?>">
                                <input 
                                class="form-control form-control-clicked" 
                                type="search" 
                                placeholder="Cari " 
                                id="nama" 
                                aria-describedby="searchbox" 
                                autocomplete="off"
                                oninput="changePagination(this.value); this.value = this.value.toUpperCase();">
                                <input type="hidden" id="status" value="<?php echo isset($_GET['sts']) ? $_GET['sts'] : ''; ?>">
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Top Products -->
    <div class="top-products-area">
        <div class="container">
            <div class="row g-3">
                <!-- Single Top Product Card -->
                <div class="col-12 col-sm-12 col-lg-12 mb-2">
                    <div id="elementsSearchList">
                        <div class="container">
                            <div class="row">
                                <div class="col-12">
                                    <h6 class="mb-0">Pilih Bulan</h6>
                                </div>
                            </div>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=1&token=<?php echo $token; ?>.php">
                            Januari
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=2&token=<?php echo $token; ?>.php">
                            Februari
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=3&token=<?php echo $token; ?>.php">
                            Maret
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=4&token=<?php echo $token; ?>.php">
                            April
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=5&token=<?php echo $token; ?>.php">
                            Mei
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=6&token=<?php echo $token; ?>.php">
                            Juni
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=7&token=<?php echo $token; ?>.php">
                            Juli
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=8&token=<?php echo $token; ?>.php">
                            Agustus
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=9&token=<?php echo $token; ?>.php">
                            September
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=10&token=<?php echo $token; ?>.php">
                            Oktober
                            <i class="bi bi-arrow-right"></i>    
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=11&token=<?php echo $token; ?>.php">
                            November
                            <i class="bi bi-arrow-right"></i>
                            </a>
                            <a class="affan-element-item" href="po&transaksi=true&thn=<?php echo $_GET['thn']; ?>&bln=12&token=<?php echo $token; ?>.php">
                            Desember
                            <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>