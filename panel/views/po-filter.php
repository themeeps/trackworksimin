<!-- Header Area -->
<?php
    $bln_awal = mysqli_real_escape_string($con,$_GET["bln_awal"]);
    $bln_akhir = mysqli_real_escape_string($con,$_GET["bln_akhir"]);
    $thn = mysqli_real_escape_string($con,$_GET["thn"]);
?>

<style>

    /* Mengatur padding pada th dan td */
    .table th, .table td {
        padding: 1px 5px; /* Menyesuaikan padding lebih kecil */
    }

    /* Jika ingin mengatur border dan penampilan tabel */
    .table {
        border-collapse: collapse; /* Menyusun border agar tidak terpisah */
        width: 100%; /* Lebar tabel full */
        font-size: 12px;
    }

    .table th, .table td {
        text-align: left; /* Menyelaraskan teks ke kiri */
    }

    /* Menambahkan gaya pada header tabel */
    .table th {
        background-color: #f8f9fa; /* Warna latar belakang header */
        font-weight: bold; /* Menebalkan teks pada header */
    }
</style>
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


<div class="page-content-wrapper py-3" style="margin-bottom: 0px !important;">
    <div class="container">
        <div class="card invoice-card shadow">
            <div class="card-body">
                <!-- Flex container for alignment -->
                <div class="d-flex justify-content-between align-items-center">
                    <!-- Download Invoice Button -->
                    <div class="download-invoice">
                        <a href="../inventory/print/print-unit-po.php?kode=<?php echo md5($data['kode']); ?>" class="btn btn-sm btn-light" target="_blank">
                            <i class="bi bi-printer"></i> Print
                        </a>
                    </div>

                    <!-- Invoice Info (Year and Month) -->
                    <div class="invoice-info text-end">
                        <h5 class="mb-1 fz-14"><?php echo $_GET['thn']; ?></h5>
                        <p class="mb-0 fz-12"><?php echo getNamaBulan($_GET['bln_awal']).' - '.getNamaBulan($_GET['bln_akhir']); ?></p>
                    </div>
                </div>

                <!-- Invoice Number and Date -->
                 <hr>
                <div class="invoice-number-date">
                    <table class="table table-borderless">
                        <thead>
                            <tr>
                                <th>Ukuran</th>
                                <th>Qty</th>
                                <th>Point</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php

                                if(!empty($_SESSION['userAdmin'])){
                                    $fltradm = "AND a.user_created IN (".$_SESSION['userAdmin'].")";
                                    $fltradm2 = "AND b.user_created IN (".$_SESSION['userAdmin'].")";
                                }

                                if($_SESSION['cusId'] == '0'){
                                    if(!empty($_SESSION['custCode'])){
                                        $total_size = mysqli_query($con,"SELECT a.total_point, b.total, a.total_point+b.total AS point FROM(
                                        SELECT 
                                        a.id_customer,
                                        b.nama_cabang, 
                                        a.nama_customer,
                                        IFNULL(a.thn_po,0) AS thn_po,
                                        IFNULL(SUM(c.total_point),0) AS total_point
                                        FROM tbl_po_detail a 
                                        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                                        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                                        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
                                        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                                        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
                                        ) AS a LEFT JOIN (
                                        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
                                        WHERE a.id_customer IN (".$_SESSION['custCode'].") $fltradm AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."'
                                        ) AS b ON 1=1");
                                    } else {
                                        $total_size = mysqli_query($con,"SELECT a.total_point, b.total, a.total_point+b.total AS point FROM(
                                        SELECT 
                                        a.id_customer,
                                        b.nama_cabang, 
                                        a.nama_customer,
                                        IFNULL(a.thn_po,0) AS thn_po,
                                        IFNULL(SUM(c.total_point),0) AS total_point
                                        FROM tbl_po_detail a 
                                        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                                        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                                        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
                                        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                                        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' $fltradm AND a.daerah = '$_SESSION[cabangId]'
                                        ) AS a LEFT JOIN (
                                        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
                                        WHERE a.id_customer IN (NULL) $fltradm AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."'
                                        ) AS b ON 1=1");
                                    }
                                }else{
                                    if(!empty($_SESSION['custCode'])){
                                        $total_size = mysqli_query($con,"SELECT a.total_point, b.total, a.total_point+b.total AS point FROM(
                                        SELECT 
                                        a.id_customer,
                                        b.nama_cabang, 
                                        a.nama_customer,
                                        IFNULL(a.thn_po,0) AS thn_po,
                                        IFNULL(SUM(c.total_point),0) AS total_point
                                        FROM tbl_po_detail a 
                                        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                                        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                                        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
                                        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                                        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' $fltradm
                                        ) AS a LEFT JOIN (
                                        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
                                        WHERE a.id_customer IN (".$_SESSION['custCode'].") $fltradm AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."'
                                        ) AS b ON 1=1");
                                    } else {
                                        $total_size = mysqli_query($con,"SELECT a.total_point, b.total, a.total_point+b.total AS point FROM(
                                        SELECT 
                                        a.id_customer,
                                        b.nama_cabang, 
                                        a.nama_customer,
                                        IFNULL(a.thn_po,0) AS thn_po,
                                        IFNULL(SUM(c.total_point),0) AS total_point
                                        FROM tbl_po_detail a 
                                        LEFT JOIN tbl_cabang b ON a.daerah = b.kode_cabang
                                        LEFT JOIN tbl_po_realisasi c ON a.id_po_detail = c.id_po_detail
                                        LEFT JOIN tbl_barang d ON c.id_barang = d.id_barang
                                        LEFT JOIN tbl_ukuran e ON d.id_ukuran = e.id_ukuran
                                        WHERE a.id_customer = '".$_SESSION['cusId']."' AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' $fltradm
                                        ) AS a LEFT JOIN (
                                        SELECT IFNULL(SUM(b.total_point),0) AS total FROM tbl_po_detail a LEFT JOIN tbl_po_realisasi b ON a.id_po_detail = b.id_po_detail 
                                        WHERE a.id_customer IN (NULL) $fltradm AND a.thn_po = '".$thn."' AND a.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."'
                                        ) AS b ON 1=1");
                                    }
                                }

                                $row2 = mysqli_fetch_array($total_size);
                                if($_SESSION['cusId'] == '0'){
                                    $total_size2 = mysqli_query($con,"SELECT ukuran, IFNULL(SUM(total),0) AS qty, IFNULL(SUM(total_point),0) AS point FROM (SELECT a.id_barang, a.motif, a.warna, a.ukuran, a.status_point, a.nmr_sj, a.tgl_realisasi, a.total, a.total_point FROM tbl_po_realisasi a, tbl_po_detail b WHERE a.id_po_detail = b.id_po_detail AND b.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' AND b.thn_po = '$thn' AND b.id_customer = '$_SESSION[cusId]' $fltradm2 AND b.daerah = '$_SESSION[cabangId]' ORDER BY a.nmr_sj ASC) AS a GROUP BY ukuran ASC");
                                } else {
                                    $total_size2 = mysqli_query($con,"SELECT ukuran, IFNULL(SUM(total),0) AS qty, IFNULL(SUM(total_point),0) AS point FROM (SELECT a.id_barang, a.motif, a.warna, a.ukuran, a.status_point, a.nmr_sj, a.tgl_realisasi, a.total, a.total_point FROM tbl_po_realisasi a, tbl_po_detail b WHERE a.id_po_detail = b.id_po_detail AND b.bln_poid BETWEEN '".$bln_awal."' AND '".$bln_akhir."' AND b.thn_po = '$thn' AND b.id_customer = '$_SESSION[cusId]' $fltradm2 ORDER BY a.nmr_sj ASC) AS a GROUP BY ukuran ASC");
                                }
                                
                                $total_qty = 0;
                                $total_point = 0;
                                $avg = 0;
                                while($row = mysqli_fetch_array($total_size2)){
                                    echo '<tr><td>'.$row['ukuran'].'</td><td>'.rupiah($row['qty']).'</td><td>'.rupiah($row['point']).'</td></tr>';
                                    $total_qty += $row['qty'];
                                    $total_point += $row['point'];
                                }

                                $avg = $total_qty / $bln;
                            ?>
                            <tr><td><b>Total</b></td><td><b><?php echo rupiah($total_qty); ?></b></td><td><b><?php echo rupiah($total_point); ?></b></td></tr>
                            <tr><td colspan="3"><hr class="m-0"></td>
                            <tr><td colspan="2"><b>Total Point (Inc Toko)</b></td><td><b><?php echo rupiah($row2['point']); ?></b></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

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
                                <input type="hidden" id="thn" value="<?php echo isset($_GET['thn']) ? $_GET['thn'] : ''; ?>">
                                <input type="hidden" id="bln_awal" value="<?php echo isset($_GET['bln_awal']) ? $_GET['bln_awal'] : ''; ?>">
                                <input type="hidden" id="bln_akhir" value="<?php echo isset($_GET['bln_akhir']) ? $_GET['bln_akhir'] : ''; ?>">
                                <input 
                                class="form-control form-control-clicked" 
                                type="search" 
                                placeholder="Cari Motif atau Surat Jalan" 
                                id="nama" 
                                aria-describedby="searchbox" 
                                autocomplete="off"
                                oninput="changePagination(this.value); this.value = this.value.toUpperCase();">
                            </div>
                            <div class="input-group mt-2">
                                <select name="status" id="status" class="form-select">
                                    <option value="all">All</option>
                                    <option value="checked">Get points</option>
                                    <option value="unchecked">Not get points</option>
                                </select>
                            </div>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Products -->
    <div class="top-products-area mb-5">
        <div class="container">
            <div class="row g-3">
                <div id="pagination-result">
                    <input type="hidden" value="all-links" name="pagination-setting" onChange="changePagination(this.value);" class="pagination-setting" id="pagination-setting">
                    <input type="hidden" name="rowcount" id="rowcount" />
                </div>
                
            </div>
        </div>
    </div>
    <br><br><br><br>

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
            getresult('getresult.php'); // Muat ulang data tanpa filter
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
            getresult('getresult.php?page=' + currentPage + '&pagination_setting_nama=' + (nama || ""));
        } else {
            // Jika tidak ada halaman tersimpan, muat hasil tanpa halaman tersimpan
            getresult('getresult.php?status=' + $('#status').val());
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
                "pagination_setting_nama": $("#nama").val(),
                "thn": $("#thn").val(),
                "bln_awal": $("#bln_awal").val(),
                "bln_akhir": $("#bln_akhir").val(),
                "status": $("#status").val() // Ambil nilai status yang dipilih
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

    // Fungsi untuk mengubah paginasi dan status
    function changePagination(option) {
        if (option != "") {
            getresult("getresult.php");
        }
    }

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

        // Ketika status dipilih, panggil getresult untuk memfilter berdasarkan status
        $('#status').change(function() {
            getresult("getresult.php"); // Panggil getresult dengan status yang dipilih
        });
    });


</script>