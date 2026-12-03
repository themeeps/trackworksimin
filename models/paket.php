<?php
    include "../config.php";

    if(isset($_POST['simpan'])) {

        $id = mysqli_real_escape_string($con, $_POST['id_po_detail']);
        $lastIdx = mysqli_real_escape_string($con, $_POST['lastId']);
        $nama_paket = mysqli_real_escape_string($con, $_POST['nama_paket']);
        $total_paket = mysqli_real_escape_string($con, $_POST['total_paket']);
        $total_bulanan = mysqli_real_escape_string($con, $_POST['total_bulanan']);
        $kepada = mysqli_real_escape_string($con, $_POST['kepada']);
        $mengetahui = mysqli_real_escape_string($con, $_POST['mengetahui']);
        $user = mysqli_real_escape_string($con, $_SESSION['userapp']);
        $periode = mysqli_real_escape_string($con, $_POST['periode']);
        $satuan = mysqli_real_escape_string($con, $_POST['satuan']);
        $brand = $_POST['brand'];

        if(!empty($brand)) {
            $brands = $brand;
        } else {
            $brands = "Arwana, ARNA, UNO";
        }

        $query = mysqli_query($con,"SELECT * FROM tbl_po_detail WHERE id_po_detail = '$id'");
        $data = mysqli_fetch_array($query);

        $add = mysqli_query($con,"INSERT INTO tbl_paket (`id_paket`, `id_po_detail`, `nama_paket`, `total_paket`, `total_bulanan`, `kepada`, `mengetahui`, `periode`, `brand`, `satuan`, `created`, `user_created`) VALUES (NULL, '$id', '$nama_paket', '$total_paket', '$total_bulanan', '$kepada', '$mengetahui', '$periode', '$brands', '$satuan', now(), '$user')");

        $lastId = mysqli_insert_id($con);

        if ($add) {
            echo '
            <script>
                alert("Data berhasil ditambahkan !!");
                window.open("' . $BaseUrl . '/models/export-paket.php?id=' . $lastId . '", "_blank");
                window.location.href = "' . $BaseUrl . '/listblk&detail=' . $lastIdx . '&token=' . $token . '.php";
            </script>
            ';
        } else {
            echo '
            <script>
                alert("Data gagal ditambahkan !!");
                window.location.href = "' . $BaseUrl . '/listblk&detail=' . $lastIdx . '&token=' . $token . '.php";
            </script>
            ';
        }        
    }
?>