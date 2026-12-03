<?php
    $kode = mysqli_escape_string($con,$_GET["edit"]);
    $data = $database -> detailPO($con,$kode);
    
    if(!empty($po)) {
        if($po == 'true')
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
                <a href="po.php">
                <i class="bi bi-arrow-left-short"></i>
                </a>
            </div>

            <!-- Page Title-->
            <div class="page-heading">
                <h6 class="mb-0">Verifikasi PO</h6>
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
            <h6>Verifikasi PO</h6>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div class="card-body">
                <form action="" method="post" enctype="multipart/form-data">
                    <div>
                        <label class="form-label" for="exampleInputText">Lokasi Suplier</label>
                        <div class="position-relative mt-2">
                            <div id="map"></div>
                        </div>
                    </div>
                    <div>
                        <div class="row g-2 mb-2 mt-2">
                            <div class="col-5">
                                <input type="text" name="lat" class="form-control" id="lat" value="<?php echo $data['lat_verifikasi']; ?>" readonly>
                            </div>
                            <div class="col-5">
                                <input type="text" name="lng" class="form-control" id="lng" value="<?php echo $data['lng_verifikasi']; ?>" readonly>
                            </div>
                            <div class="col-2">
                                <button type="button" class="btn btn-success btn-sm" onclick="getLocation()"><i data-feather="refresh-cw"></i></button>
                            </div>

                            <script
                                data-require="jquery"
                                data-semver="2.1.4"
                                src="https://code.jquery.com/jquery-2.1.4.js"
                            ></script>
                            <script
                                src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
                                integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
                                crossorigin=""
                            ></script>

                            <script>
                                // Inisialisasi peta
                                var map = L.map("map");

                                // Menambahkan tile layer OpenStreetMap
                                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                                    attribution: "",
                                }).addTo(map);

                                // Variable untuk menyimpan marker
                                var marker;

                                // Fungsi untuk memperbarui nilai latitude dan longitude di form
                                function updateLatLng(lat, lng) {
                                    document.getElementById("lat").value = lat;
                                    document.getElementById("lng").value = lng;
                                }

                                // Mendapatkan lokasi saat ini dari browser
                                if ("geolocation" in navigator) {
                                    navigator.geolocation.getCurrentPosition(function (position) {
                                        var lat = position.coords.latitude;
                                        var lon = position.coords.longitude;

                                        // Set peta ke lokasi saat ini
                                        map.setView([lat, lon], 13);

                                        // Tambahkan marker untuk lokasi saat ini
                                        marker = L.marker([lat, lon]).addTo(map);
                                        updateLatLng(lat, lon);
                                        marker.bindPopup("Menunggu alamat...").openPopup();

                                        // Ambil alamat lengkap dan nama jalan (street address) dari Nominatim
                                        var url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lon}&format=json`;
                                        fetch(url)
                                            .then((response) => response.json())
                                            .then((data) => {
                                                var address = data.display_name;
                                                var streetAddress = data.address.road; // Ambil nama jalan (street address)
                                                var placeName =
                                                    data.address.city || data.address.village; // Nama tempat (misalnya kota atau desa)
                                                var specificName =
                                                    data.address.neighbourhood ||
                                                    data.address.suburb ||
                                                    data.address.hamlet ||
                                                    data.address.house_number ||
                                                    data.address.shop ||
                                                    data.address.hotel ||
                                                    data.address.restaurant; // Nama spesifik seperti nama hotel, toko, dll.

                                                // Perbarui popup dengan alamat lengkap dan nama jalan
                                                var popupContent = `<b>Alamat Lengkap:</b><br>${address}<br><br><b>Nama Jalan:</b><br>${streetAddress}<br><br><b>Nama Tempat:</b><br>${placeName}<br><br><b>Spesifik :</b><br>${specificName}`;
                                                marker.setPopupContent(popupContent).openPopup();
                                            })
                                            .catch((error) => {
                                                console.error("Error fetching address:", error);
                                            });
                                    });
                                } else {
                                    alert("Geolocation tidak didukung oleh browser Anda.");
                                }
                            </script>
                        </div>
                    </div>     
                    <div class="form-group">
                        <?php if($data['photo_verifikasi'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/verifikasi/<?php echo $data["photo_verifikasi"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/verifikasi/<?php echo $data["photo_verifikasi"]; ?>"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>       
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Upload Photo</label>
                        <input class="form-control" type="file" name="photo_verifikasi" autocomplete="off" id="image-source1" onchange="previewImage1();">
                    </div>        
                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Keterangan</label>
                        <textarea name="keterangan" class="form-control" required><?php echo $data['ket_verifikasi']; ?></textarea>
                    </div>

                    <button class="btn btn-primary w-100 d-flex align-items-center justify-content-center" type="submit" name="simpan">
                    Simpan <i class="bi bi-arrow-right fz-16 ms-1"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo $BaseUrl; ?>/assets/js/jquery.min.js" type="text/javascript"></script>

<script type="text/javascript">
    $(function(){
        $('#provinsi').change(function(){
        $('#kota').after('<span class="loading"></span>');
        $('#kota').load('act_kota.php?provinsi=' + $(this).val(),function(responseTxt,statusTxt,xhr)
        {
            if(statusTxt=="success")
                $('.loading').remove();
            });
            return false;
        });
    });
</script>

<script type="text/javascript">
    $(function(){
        $('#kota').change(function(){
        $('#kecamatan').after('<span class="loading"></span>');
        $('#kecamatan').load('act_kec.php?kota=' + $(this).val(),function(responseTxt,statusTxt,xhr)
        {
            if(statusTxt=="success")
                $('.loading').remove();
            });
            return false;
        });
    });
</script>

<script type="text/javascript">
    $(function(){
        $('#kecamatan').change(function(){
        $('#desa').after('<span class="loading"></span>');
        $('#desa').load('act_kel.php?kecamatan=' + $(this).val(),function(responseTxt,statusTxt,xhr)
        {
            if(statusTxt=="success")
                $('.loading').remove();
            });
            return false;
        });
    });
</script>