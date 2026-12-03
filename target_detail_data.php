<?php
    require_once "config.php";

    $draw = $_POST['draw'];
    $row = $_POST['start'];
    $rowperpage = $_POST['length'];
    $columnIndex = $_POST['order'][0]['column'];
    $columnName = $_POST['columns'][$columnIndex]['data'];
    $columnSortOrder = $_POST['order'][0]['dir'];
    $searchValue = $_POST['search']['value'];

    $thn = mysqli_real_escape_string($con, $_GET['thn']);
    $bln = mysqli_real_escape_string($con, $_GET['bln']);
    $kode = mysqli_real_escape_string($con, $_GET['detail']);

    $fltr_user = "";
    if($_SESSION['role'] == 'SA') {
        $fltr_user .= "";
    } else {
        $fltr_user .= " AND user_created = '$_SESSION[userapp]'";
    }

    $searchQuery = " ";
    if($searchValue != '') {
        $searchQuery = " and nm_cabang like '%".$searchValue."%'";
    }

    $sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM (SELECT c.`kode_region`,c.`nama_region`, a.`bulan`, a.`tahun`, SUM(a.qty) AS total_target FROM tbl_target a, tbl_cabang b, tbl_region c WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND a.bulan = '$bln' AND a.tahun = '$thn' GROUP BY c.`nama_region` ASC) As v");
    $records = mysqli_fetch_array($sel);
    $totalRecords = $records['full_count'];

    $sel = mysqli_query($con, "SELECT COUNT(*) AS full_count FROM (SELECT c.`kode_region`,c.`nama_region`, a.`bulan`, a.`tahun`, SUM(a.qty) AS total_target FROM tbl_target a, tbl_cabang b, tbl_region c WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND a.bulan = '$bln' AND a.tahun = '$thn' ".$searchQuery." GROUP BY c.`nama_region` ASC) As v");
    $records = mysqli_fetch_array($sel);
    $totalRecordwithFilter = $records['full_count'];

    $empQuery = "SELECT c.`kode_region`,c.`nama_region`, a.`bulan`, a.`tahun`, SUM(a.qty) AS total_target FROM tbl_target a, tbl_cabang b, tbl_region c WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND a.bulan = '$bln' AND a.tahun = '$thn' ".$searchQuery." GROUP BY c.`nama_region` ASC LIMIT ".$row.",".$rowperpage."";
    $empRecords = mysqli_query($con, $empQuery);
    $data = array();

    $data_child = array();
    $no = $row+1;
    while($row = mysqli_fetch_array($empRecords)) {

        $empQuery2 = mysqli_query($con,"SELECT a.`nm_cabang`, a.`bulan`, a.`tahun`, SUM(a.qty) AS total_target FROM tbl_target a, tbl_cabang b, tbl_region c WHERE a.`nm_cabang` = b.`nama_cabang` AND b.`kode_region` = c.`kode_region` AND b.`kode_region` = '".$row['kode_region']."' AND a.bulan = '$bln' AND a.tahun = '$thn' GROUP BY a.`nm_cabang` ASC");

        if(mysqli_num_rows($empQuery2) > 0){
            while($row2 = mysqli_fetch_array($empQuery2)){

                $data_child = array(
                    "nama_cabang"=>$row2['nm_cabang'],
                    "qty"=>$row2['total_target'],
                );

                $datach[] = $data_child;
            }
        }

        $data[] = array(
            "no"  => $no++,
            "nama_region"  => $row['nama_region'],
            "bulan"  => date("F", mktime(0, 0, 0, $row['bulan'], 10)),
            "tot_target"  => $row['total_target'],
            "tahun"  => $row['tahun'],
            "childed"  => $datach,
            "token"  => $token

        );

        unset($datach);
    }

    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );

    echo json_encode($response);
?>