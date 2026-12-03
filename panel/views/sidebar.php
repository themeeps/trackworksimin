<!-- # Sidenav Left -->
<div
    class="offcanvas offcanvas-start"
    id="affanOffcanvas"
    data-bs-scroll="true"
    tabindex="-1"
    aria-labelledby="affanOffcanvsLabel"
>
    <button
        class="btn-close btn-close-white text-reset"
        type="button"
        data-bs-dismiss="offcanvas"
        aria-label="Close"
    ></button>

    <div class="offcanvas-body p-0">
        <div class="sidenav-wrapper">
            <!-- Sidenav Profile -->
            <div class="sidenav-profile bg-gradient">
                <div class="sidenav-style1"></div>

                <!-- User Thumbnail -->
                <div class="user-profile">
                    <img src="<?php echo $BaseUrl; ?>/panel/assets/img/gudang.png" alt="" />
                </div>

                <!-- User Info -->
                <div class="user-info">
                    <?php if($_SESSION['cusId'] == '0') { ?>
                        <h6 class="user-name mb-0">GUDANG</h6>
                        <span><?php echo strtoupper($_SESSION['cabangId']); ?></span>
                    <?php } else { ?>
                        <h6 class="user-name mb-0"><?php echo $_SESSION['nama']; ?></h6>
                        <span><?php echo strtoupper($_SESSION['cabang']); ?></span>
                    <?php } ?>
                </div>
            </div>

            <!-- Sidenav Nav -->
            <ul class="sidenav-nav ps-0">
                <li>
                    <a href="home.php"
                        ><i class="bi bi-house-door"></i> Home</a
                    >
                </li>
                <!-- <li>
                    <a href="elements.html"
                        ><i class="bi bi-heart"></i> Elements
                        <span class="badge bg-danger rounded-pill ms-2"
                            >220+</span
                        >
                    </a>
                </li>
                <li>
                    <a href="pages.html"
                        ><i class="bi bi-folder2-open"></i> Pages
                        <span class="badge bg-success rounded-pill ms-2"
                            >100+</span
                        >
                    </a>
                </li>
                <li>
                    <a href="#"
                        ><i class="bi bi-cart-check"></i> Shop</a
                    >
                    <ul>
                        <li>
                            <a href="shop-grid.html"> Shop Grid</a>
                        </li>
                        <li>
                            <a href="shop-list.html"> Shop List</a>
                        </li>
                        <li>
                            <a href="shop-details.html">
                                Shop Details</a
                            >
                        </li>
                        <li>
                            <a href="cart.html"> Cart</a>
                        </li>
                        <li>
                            <a href="checkout.html"> Checkout</a>
                        </li>
                    </ul>
                </li>
                <li>
                    <a href="settings.html"
                        ><i class="bi bi-gear"></i> Settings</a
                    >
                </li> -->
                <li>
                    <div class="night-mode-nav">
                        <i class="bi bi-moon"></i> Night Mode
                        <div class="form-check form-switch">
                            <input
                                class="form-check-input form-check-success"
                                id="darkSwitch"
                                type="checkbox"
                            />
                        </div>
                    </div>
                </li>
                <li>
                    <a href="<?php echo $BaseUrl; ?>/panel/logout.php"
                        ><i class="bi bi-box-arrow-right"></i> Logout</a
                    >
                </li>
            </ul>

            <!-- Social Info -->
            <div class="social-info-wrap">
                &nbsp;
            </div>

            <!-- Copyright Info -->
            <div class="copyright-info">
                <p>
                    <span id="copyrightYear"></span>
                    &copy; PT Primagraha Keramindo | v1.0.0</a>
                </p>
            </div>
        </div>
    </div>
</div>