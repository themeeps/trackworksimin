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
    <!-- Pagination -->
    <div class="shop-pagination pb-3">
        <div class="container">
            <div class="card">
                <div class="card-body p-2">
                    <div class="chat-search-box">
                        <!-- Search Form -->
                        <form action="#">
                            <div class="input-group">
                                <span class="input-group-text" id="search-btn" onclick="getresult('getresult.php')">
                                <i class="bi bi-search"></i>
                                </span>
                                <input 
                                class="form-control form-control-clicked" 
                                type="search" 
                                placeholder="Cari nama suplier" 
                                id="nama" 
                                aria-describedby="searchbox" 
                                autocomplete="off"
                                oninput="changePagination(this.value);">
                                <input type="hidden" id="status" value="<?php echo isset($_GET['sts']) ? $_GET['sts'] : ''; ?>">
                            </div>
                        </form>

                    </div>
                </div>
                <!-- <div class="card-body p-2">
                    <div class="d-flex align-items-center justify-content-between">
                        <small class="ms-1">Filter berdasarkan status</small>
                        <form action="#">
                            <select class="pe-4 form-select form-select-sm" id="defaultSelectSm" name="defaultSelectSm"
                            aria-label="Default select example">
                            <option value="1" selected>Pending</option>
                            <option value="2">Proses</option>
                            <option value="3">Aktif</option>
                            <option value="4">Non Aktif</option>
                            </select>
                        </form>
                    </div>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="top-products-area">
        <div class="container">
            <div class="row g-3">
                <div id="pagination-result">
                    <input type="hidden" value="all-links" name="pagination-setting" onChange="changePagination(this.value);" class="pagination-setting" id="pagination-setting">
                    <input type="hidden" name="rowcount" id="rowcount" />
                </div>
                
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- Suplier -->
<script>
    // Fungsi untuk menyimpan status pencarian dan halaman ke sessionStorage
    function saveState() {
        var nama = $('#nama').val(); // Ambil nilai input pencarian
        var currentPage = getUrlParameter('page'); // Ambil halaman saat ini dari URL
        var status = $('#status').val(); // Ambil status langsung dari input id="status"
        
        // Simpan pencarian dan halaman di sessionStorage
        sessionStorage.setItem('pagination_setting_nama', nama); 
        sessionStorage.setItem('currentPage', currentPage); 
        sessionStorage.setItem('status', status); // Simpan status ke sessionStorage jika diperlukan
    }

    // Fungsi untuk memuat status pencarian dan halaman dari sessionStorage
    function loadState() {
        var nama = sessionStorage.getItem('pagination_setting_nama');
        var currentPage = sessionStorage.getItem('currentPage');

        // Bersihkan sessionStorage untuk pencarian dan halaman agar selalu kosong setelah refresh
        sessionStorage.removeItem('pagination_setting_nama');
        sessionStorage.removeItem('currentPage');

        // Set nilai pencarian jika ada di sessionStorage
        if (nama !== null) {
            $('#nama').val(nama);
        }

        // Jika halaman tersimpan, muat halaman tersebut dengan pencarian
        if (currentPage !== null && currentPage !== undefined) {
            getresult('getresult.php?page=' + currentPage + '&pagination_setting_nama=' + nama);
        } else {
            // Jika tidak ada halaman tersimpan, muat hasil tanpa halaman tersimpan
      var status = $('#status').val(); // Ambil status langsung dari input id="status"
            getresult('getresult.php?status=' + status);
        }
    }

    // Fungsi untuk mengambil parameter dari URL
    function getUrlParameter(sParam) {
        var sPageURL = window.location.search.substring(1);  // Ambil query string setelah tanda "?"
        var sURLVariables = sPageURL.split('&');  // Pisahkan berdasarkan '&' untuk setiap parameter
        for (var i = 0; i < sURLVariables.length; i++) {
            var sParameterName = sURLVariables[i].split('=');
            if (sParameterName[0] == sParam) {
                return sParameterName[1];
            }
        }
        return false;  // Kembalikan false jika parameter tidak ditemukan
    }

    // Fungsi untuk mengubah paginasi
    function changePagination(value) {
        var status = $('#status').val(); // Ambil status langsung dari input id="status"
        
        console.log('Status yang dipilih:', status); // Debug log untuk memeriksa nilai status

        var url;
        if (value.trim() === "") {
            // Jika input kosong, muat semua data
            url = "getresult.php?status=" + status;
        } else {
            // Jika ada pencarian, tambahkan parameter pencarian dan status
            url = "getresult.php?pagination_setting_nama=" + encodeURIComponent(value) + "&status=" + status;
        }

        // Panggil fungsi getresult untuk memuat data
        getresult(url);
    }

    // Fungsi untuk mendapatkan hasil pencarian dan paginasi dari server
    function getresult(url) {
        $.ajax({
            url: url,
            type: "GET",
            beforeSend: function() {
                $("#overlay").show(); // Tampilkan overlay saat loading
            },
            success: function(data) {
                $("#pagination-result").html(data); // Masukkan data hasil ke elemen
                setTimeout(function() {
                    $("#overlay").hide(); // Sembunyikan overlay setelah selesai
                }, 500);
                $(window).scrollTop(0); // Set halaman kembali ke atas setelah update
            },
            error: function() {
                console.error("Terjadi kesalahan saat mengambil data.");
            }
        });
    }

    // Panggil loadState saat halaman dimuat
    $(document).ready(function() {
        // Periksa apakah halaman di-refresh
        if (performance.navigation.type === 1) { // 1 berarti halaman di-refresh
            sessionStorage.removeItem('pagination_setting_nama');
            sessionStorage.removeItem('currentPage');
        }

        loadState();  // Memuat status pencarian dan halaman dari sessionStorage

        // Simpan status ketika pengguna melakukan pencarian
        $('#search-btn').click(function() {
            saveState();
        });

        // Simpan status ketika pengguna berpindah halaman melalui paginasi
        $(document).on('click', '.pagination a', function(e) {
            e.preventDefault(); // Hindari perilaku default
            saveState();
            var url = $(this).attr('href');
            getresult(url);
        });

        // Fungsi untuk reset pencarian
        $('#reset-btn').click(function() {
            $('#nama').val(''); // Kosongkan input pencarian
            sessionStorage.removeItem('pagination_setting_nama'); // Hapus pencarian dari sessionStorage
            getresult('getresult.php'); // Muat ulang hasil tanpa pencarian
        });
    });
  </script>