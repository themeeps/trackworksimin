<?php
    $kode = mysqli_escape_string($con,$_GET["edit"]);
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
            <h6>Ubah Data Suplier</h6>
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
                                <input type="text" name="lat" class="form-control" id="lat" value="<?php echo $data['lat']; ?>" readonly>
                            </div>
                            <div class="col-5">
                                <input type="text" name="lng" class="form-control" id="lng" value="<?php echo $data['lng']; ?>" readonly>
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

                                // Ambil nilai lat dan lng dari input
                                var lat = parseFloat(document.getElementById("lat").value);
                                var lng = parseFloat(document.getElementById("lng").value);

                                // Set peta dan tambahkan marker sesuai nilai input
                                if (!isNaN(lat) && !isNaN(lng)) {
                                    map.setView([lat, lng], 13);
                                    
                                    // Buat marker
                                    var marker = L.marker([lat, lng]).addTo(map);
                                
                                    // Ambil alamat dari Nominatim API
                                    var url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`;
                                    fetch(url)
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data && data.display_name) {
                                                var address = data.display_name;
                                                marker.bindPopup("<b>Lokasi pelaku usaha:</b><br>" + address).openPopup();
                                            } else {
                                                marker.bindPopup("Alamat tidak ditemukan.").openPopup();
                                            }
                                        })
                                        .catch(error => {
                                            console.error("Error fetching address:", error);
                                            marker.bindPopup("Error fetching address.").openPopup();
                                        });
                                } else {
                                    alert("Nilai latitude dan longitude tidak valid.");
                                }

                                // Fungsi untuk memperbarui nilai latitude dan longitude di form
                                function updateLatLng(lat, lng) {
                                    document.getElementById("lat").value = lat;
                                    document.getElementById("lng").value = lng;
                                }

                                // Fungsi untuk mendapatkan lokasi saat ini dari browser
                                function getLocation() {
                                    if ("geolocation" in navigator) {
                                        navigator.geolocation.getCurrentPosition(function (position) {
                                            lat = position.coords.latitude;
                                            lng = position.coords.longitude;

                                            // Set peta ke lokasi saat ini
                                            map.setView([lat, lng], 13);

                                            // Perbarui atau buat marker baru
                                            if (marker) {
                                                marker.setLatLng([lat, lng]);
                                            } else {
                                                marker = L.marker([lat, lng]).addTo(map);
                                            }
                                            updateLatLng(lat, lng);
                                            marker.bindPopup("Menunggu alamat...").openPopup();

                                            // Ambil alamat dari Nominatim API
                                            var url = `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`;
                                            fetch(url)
                                                .then(response => response.json())
                                                .then(data => {
                                                    var address = data.display_name;
                                                    marker.setPopupContent("<b>Lokasi pelaku usaha:</b><br>" + address).openPopup();
                                                })
                                                .catch(error => {
                                                    console.error("Error fetching address:", error);
                                                });
                                        }, function(error) {
                                            alert("Gagal mendapatkan lokasi: " + error.message);
                                        });
                                    } else {
                                        alert("Geolocation tidak didukung oleh browser Anda.");
                                    }
                                }
                            </script>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputText">Nama Suplier</label>
                        <input class="form-control" type="text" name="nama_suplier" value="<?= $data['nama_suplier'] ?>" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">No Telepon</label>
                        <input class="form-control" type="number" name="telp_suplier" value="<?= $data['telp_suplier'] ?>" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Pemilik</label>
                        <input class="form-control" type="text" name="nama_pemilik" value="<?= $data['pemilik'] ?>" autocomplete="off" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="Buah" <?php if($data['jenis_suplier'] == 'Buah') {echo 'selected';} ?>>Buah</option>
                            <option value="Sayur" <?php if($data['jenis_suplier'] == 'Sayur') {echo 'selected';} ?>>Sayur</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Provinsi</label>
                        <select class="form-control select2" name="provinsi" id="provinsi">
                            <?php
                                $tampil = $database -> tampilProvinsi($con);
                                foreach($tampil as $provinsi)
                                {
                                    if($provinsi['id'] == $data['provinsi']) {
                                        echo '<option value="'.$provinsi['id'].'" selected> '.$provinsi['name'].' </option>';
                                    } else {
                                        echo '<option value="'.$provinsi['id'].'"> '.$provinsi['name'].' </option>';   
                                    }
                                }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Kota</label>
                        <select class="form-control select2" name="kota" id="kota" required>
                            <?php if($data['kabupaten'] !== 0) {
                                echo '<option value="'.$data['id_kota'].'">'.$data['nama_kota'].'</option>';
                            }?>
                            <option value="">-- Pilih Kabupaten / Kota --</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Kecamatan</label>
                        <select class="form-control select2" name="kecamatan" id="kecamatan" required>
                            <?php if($data['kecamatan'] !== 0) {
                                echo '<option value="'.$data['id_kecamatan'].'">'.$data['nama_kecamatan'].'</option>';
                            }?>
                            <option value="">-- Pilih Kecamatan --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Desa</label>
                        <select class="form-control select2" name="desa" id="desa" required>
                            <?php if($data['desa'] !== 0) {
                                echo '<option value="'.$data['id_desa'].'">'.$data['nama_desa'].'</option>';
                            }?>
                            <option value="">-- Pilih Desa --</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label" for="exampleInputPassword">Alamat</label>
                        <textarea name="alamat" class="form-control"><?php echo $data['alamat_suplier']; ?></textarea>
                    </div>

                    <div class="form-group">
                        <?php if($data['photo_profil'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["photo_profil"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["photo_profil"]; ?>"  id="image-preview1" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Photo Profil</label>
                        <input class="form-control" type="file" name="photo_profil" autocomplete="off" id="image-source1" onchange="previewImage1();">
                    </div>

                    <div class="form-group">
                        <?php if($data['photo_produksi'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview2" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["photo_produksi"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["photo_produksi"]; ?>"  id="image-preview2" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Photo Produksi</label>
                        <input class="form-control" type="file" name="photo_produksi" autocomplete="off" id="image-source2" onchange="previewImage2();">
                    </div>

                    <div class="form-group">
                        <?php if($data['photo_pks'] == "") { ?>
                            <img src="../inventory/uploads/no-name.jpg"  id="image-preview3" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                        <?php } else { ?>
                            <a href="../inventory/uploads/suplier/<?php echo $data["photo_pks"]; ?>" data-fancybox="gallery">
                            <img src="../inventory/uploads/suplier/<?php echo $data["photo_pks"]; ?>"  id="image-preview3" alt="image preview" class="img-thumbnail" style="border:1px solid #333" width="100" height="150"/>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="exampleInputemail">Photo PKS</label>
                        <input class="form-control" type="file" name="photo_pks" autocomplete="off" id="image-source3" onchange="previewImage3();">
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