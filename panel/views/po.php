<!-- Header Area-->
<?php 
    if(isset($_POST["filter"])) {
        $bln_awal = mysqli_real_escape_string($con,$_POST["bln_awal"]);
        $bln_akhir = mysqli_real_escape_string($con,$_POST["bln_akhir"]);
        $thn = mysqli_real_escape_string($con,$_POST["thn"]);

        echo '<script>location.href = "po&filter=true&bln_awal='.$bln_awal.'&bln_akhir='.$bln_akhir.'&thn='.$thn.'&token='.$token.'.php";</script>';
    }
?>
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
                <h6 class="mb-0">Data Point</h6>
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
    <!-- Top Products -->
    <div class="top-products-area">
        <div class="container">
            <div class="row g-3">
                <!-- Single Top Product Card -->
                <div class="col-12 col-sm-12 col-lg-12 mb-2">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <h6 class="mb-0">Filter by</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <form action="" method="post">
                                    <div class="input-group mt-2">
                                        <label class="input-group-text" for="status">Dari / Sampai</label>
                                        <select name="bln_awal" id="bln_awal" class="form-control">
                                            <option value="1">Jan</option>
                                            <option value="2">Feb</option>
                                            <option value="3">Mar</option>
                                            <option value="4">Apr</option>
                                            <option value="5">Mei</option>
                                            <option value="6">Jun</option>
                                            <option value="7">Jul</option>
                                            <option value="8">Agu</option>
                                            <option value="9">Sep</option>
                                            <option value="10">Okt</option>
                                            <option value="11">Nov</option>
                                            <option value="12">Des</option>
                                        </select>
                                        <select name="bln_akhir" id="bln_akhir" class="form-control">
                                            <option value="1">Jan</option>
                                            <option value="2">Feb</option>
                                            <option value="3">Mar</option>
                                            <option value="4">Apr</option>
                                            <option value="5">Mei</option>
                                            <option value="6">Jun</option>
                                            <option value="7">Jul</option>
                                            <option value="8">Agu</option>
                                            <option value="9">Sep</option>
                                            <option value="10">Okt</option>
                                            <option value="11">Nov</option>
                                            <option value="12">Des</option>
                                        </select>
                                    </div>
                                    <div class="form-group mt-2">
                                        <select name="thn" id="thn" class="form-control">
                                            <?php 
                                                $tahun = date('Y');
                                                for ($i = $tahun; $i >= 2022; $i--) {
                                                    echo '<option value="'.$i.'">'.$i.'</option>';
                                                }
                                            ?>
                                        </select>   
                                    </div>
                                    <div class="input-group mt-2">
                                        <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center btn-sm" type="submit" name="filter"><i class="bi bi-filter"></i> Filter</button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12">
                                <h6 class="mb-0">Pilih Tahun</h6>
                            </div>
                        </div>
                        <?php
                            $po = mysqli_query($con, "SELECT DISTINCT thn_po as tahun FROM tbl_po_detail ORDER BY thn_po DESC");
                            while ($row = mysqli_fetch_array($po)) {
                                $tahun = $row['tahun'];
                                echo '<a class="affan-element-item" href="po&detail=true&thn='.$tahun.'&token='.$token.'.php">';
                                echo $tahun;
                                echo '<i class="bi bi-arrow-right"></i>';
                                echo '</a>';
                            }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
<!-- Suplier -->
<!-- PAGINATION SERVER SIDE -->
<script>
    // Fungsi untuk menyimpan status pencarian dan halaman ke sessionStorage
    function saveState() {
        var nama = $('#nama').val(); // Ambil nilai input pencarian
        var currentPage = getUrlParameter('page'); // Ambil halaman saat ini dari URL

        if (nama.trim() === "") {
            sessionStorage.removeItem('pagination_setting_nama'); // Hapus pencarian
        } else {
            sessionStorage.setItem('pagination_setting_nama', nama); // Simpan pencarian
        }

        sessionStorage.setItem('currentPage', currentPage); // Simpan halaman
    }

    $('#nama').on('input', function() {
        if ($(this).val().trim() === "") {
            sessionStorage.removeItem('pagination_setting_nama'); // Hapus pencarian
            getresult('getresult-po.php'); // Muat ulang data tanpa filter
        }
    });


    // Fungsi untuk memuat status pencarian dan halaman dari sessionStorage
    function loadState() {
        var nama = sessionStorage.getItem('pagination_setting_nama');
        var currentPage = sessionStorage.getItem('currentPage');

        // Set nilai pencarian jika ada di sessionStorage
        if (nama !== null && nama.trim() !== "") {
            $('#nama').val(nama);
        } else {
            $('#nama').val(""); // Reset input jika tidak ada pencarian tersimpan
        }

        // Jika halaman tersimpan, muat halaman tersebut dengan pencarian yang sesuai
        if (currentPage !== null && currentPage !== undefined) {
            getresult('getresult-po.php?page=' + currentPage + '&pagination_setting_nama=' + (nama || ""));
        } else {
            // Jika tidak ada halaman tersimpan, muat hasil tanpa halaman tersimpan
            getresult('getresult-po.php?status=' + $('#status').val());
        }
    }


    // Fungsi untuk mengambil parameter dari URL
    function getUrlParameter(sParam) {
        var sPageURL = window.location.search.substring(1);
        var sURLVariables = sPageURL.split('&');
        for (var i = 0; i < sURLVariables.length; i++) {
            var sParameterName = sURLVariables[i].split('=');
            if (sParameterName[0] == sParam) {
                return sParameterName[1];
            }
        }
        return false;
    }

    // Fungsi untuk mendapatkan hasil pencarian dan paginasi dari server
    function getresult(url) {
        $.ajax({
            url: url,
            type: "GET",
            data: {
                rowcount: $("#rowcount").val(),
                "pagination_setting_nama": $("#nama").val()
            },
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

    // Fungsi untuk mengubah paginasi
    function changePagination(option) {
        if (option != "") {
            getresult("getresult-po.php");
        }
    }

    // Panggil loadState saat halaman dimuat
    $(document).ready(function() {
        loadState();

        // Simpan status ketika pengguna melakukan pencarian
        $('#search-btn').click(function() {
            saveState();
        });

        // Simpan status ketika pengguna berpindah halaman melalui paginasi
        $('.pagination a').click(function() {
            saveState();
        });
    });
</script>

  <script>
    $(document).on('click', '.btn-verified', function (e) {
        e.preventDefault();

        // Ambil ID dari tombol
        const id = $(this).data('id');

        // Konfirmasi dengan SweetAlert2
        Swal.fire({
            title: 'Apakah Anda yakin barang yang di PO tersedia ?',
            text: "Status akan diubah menjadi Diproses.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Verifikasi!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                // Kirim permintaan AJAX untuk update status
                $.ajax({
                    url: '<?php echo $BaseUrl; ?>/aksi-ajax/po-verifikasi.php', // Sesuaikan URL Anda
                    method: 'POST',
                    data: { id: id },
                    dataType: 'json',
                    success: function (response) {
                        if (response.status === 'success') {
                            Swal.fire(
                                'Berhasil!',
                                response.message,
                                'success'
                            ).then(() => {
                                location.reload(); // Reload halaman jika perlu
                            });
                        } else {
                            Swal.fire(
                                'Gagal!',
                                response.message,
                                'error'
                            );
                        }
                    },
                    error: function (xhr, status, error) {
                        Swal.fire(
                            'Error!',
                            'Terjadi kesalahan saat mengupdate status.',
                            'error'
                        );
                    }
                });
            }
        });
    });

  </script>