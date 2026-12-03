<?php

    include "config.php";

    if (isset($_POST["id_customer"])) {
        $id_customer = $_POST["id_customer"];

        $query = mysqli_query($con, "DELETE FROM tbl_customer WHERE id_customer = '$id_customer'");

        if ($query) {
            echo "OK";
        } else {
            echo "gagal";
        }
    }

?>