<?php
    include "../config.php";

    if(isset($_POST['simpan'])) {

        $lastIdx  = mysqli_real_escape_string($con, $_POST['lastId']);
        $user     = mysqli_real_escape_string($con, $_SESSION['userapp']);

        $id_arr       = isset($_POST['id_po_detail'])  ? $_POST['id_po_detail']  : array();
        $nama_arr     = isset($_POST['nama_paket'])    ? $_POST['nama_paket']    : array();
        $tpaket_arr   = isset($_POST['total_paket'])   ? $_POST['total_paket']   : array();
        $tbulanan_arr = isset($_POST['total_bulanan']) ? $_POST['total_bulanan'] : array();
        $kepada_arr   = isset($_POST['kepada'])        ? $_POST['kepada']        : array();
        $ket_arr      = isset($_POST['mengetahui'])    ? $_POST['mengetahui']    : array();
        $periode_arr  = isset($_POST['periode'])       ? $_POST['periode']       : array();
        $satuan_arr   = isset($_POST['satuan'])        ? $_POST['satuan']        : array();
        $brand_arr    = isset($_POST['brand'])         ? $_POST['brand']         : array();
        $anak_arr     = isset($_POST['anak_customer']) ? $_POST['anak_customer'] : array();

        $insertedIds = array();
        $anakMap = array();   // id_paket => array id anak
        $gagal = 0;

        foreach ($id_arr as $key => $val) {

            $id            = mysqli_real_escape_string($con, $id_arr[$key]);
            $nama_paket    = mysqli_real_escape_string($con, $nama_arr[$key]);
            $total_paket   = mysqli_real_escape_string($con, $tpaket_arr[$key]);
            $total_bulanan = mysqli_real_escape_string($con, $tbulanan_arr[$key]);
            $kepada        = mysqli_real_escape_string($con, $kepada_arr[$key]);
            $mengetahui    = mysqli_real_escape_string($con, $ket_arr[$key]);
            $periode       = mysqli_real_escape_string($con, $periode_arr[$key]);
            $satuan        = mysqli_real_escape_string($con, $satuan_arr[$key]);
            $brand         = isset($brand_arr[$key]) ? $brand_arr[$key] : '';

            if(!empty($brand)) {
                $brands = mysqli_real_escape_string($con, $brand);
            } else {
                $brands = "Arwana, ARNA, UNO, Gloria";
            }

            $add = mysqli_query($con,"INSERT INTO tbl_paket (`id_paket`, `id_po_detail`, `nama_paket`, `total_paket`, `total_bulanan`, `kepada`, `mengetahui`, `periode`, `brand`, `satuan`, `created`, `user_created`) VALUES (NULL, '$id', '$nama_paket', '$total_paket', '$total_bulanan', '$kepada', '$mengetahui', '$periode', '$brands', '$satuan', now(), '$user')");

            if ($add) {
                $newId = mysqli_insert_id($con);
                $insertedIds[] = $newId;

                // ambil anak customer untuk baris ini, buang yang kosong
                $anakRow = isset($anak_arr[$key]) && is_array($anak_arr[$key])
                        ? array_values(array_filter($anak_arr[$key], fn($v) => $v !== ''))
                        : array();

                $anakMap[$newId] = $anakRow;
            } else {
                $gagal++;
            }
        }

        if (count($insertedIds) > 0) {

            $idsStr = implode(',', $insertedIds);
            $anakParam = urlencode(json_encode($anakMap));

            $openScripts = 'window.open("' . $BaseUrl . '/models/export-paket-multiple.php?ids=' . $idsStr . '&anak=' . $anakParam . '", "_blank");';

            $pesan = count($insertedIds) . ' data berhasil ditambahkan';
            if ($gagal > 0) {
                $pesan .= ', ' . $gagal . ' data gagal';
            }

            echo '
            <script>
                alert("' . $pesan . ' !!");
                ' . $openScripts . '
                window.location.href = "' . $BaseUrl . '/listblk&detail=' . $lastIdx . '&token=' . $token . '.php";
            </script>
            ';
        }
    }
?>