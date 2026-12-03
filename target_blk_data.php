<?php

    require_once "config.php";

    $draw = $_POST['draw'];
    $row = $_POST['start'];
    $rowperpage = $_POST['length'];
    $columnIndex = $_POST['order'][0]['column'];
    $columnName = $_POST['columns'][$columnIndex]['data'];
    $columnSortOrder = $_POST['order'][0]['dir'];
    $searchValue = $_POST['search']['value'];

    $searchQuery = " ";
    if($searchValue != '') {
        $searchQuery = " and tahun like '%".$searchValue."%' OR bulan like '%".$searchValue."%'";
    }

    $fltr_user = "";
    if($_SESSION['role'] == 'SA') {
        $fltr_user .= "";
    } else {
        $fltr_user .= " AND user_created = '$_SESSION[userapp]'";
    }

    $sel = mysqli_query($con, "SELECT COUNT(*) AS full_count
                    FROM (
                        SELECT bulan, tahun, id_target_blk
                        FROM tbl_target_blk
                        WHERE 1=1
                        GROUP BY bulan, tahun
                    ) AS v");
    $records = mysqli_fetch_array($sel);
    $totalRecords = $records['full_count'];

    $sel = mysqli_query($con, "SELECT COUNT(*) AS full_count
                    FROM (
                        SELECT bulan, tahun, id_target_blk
                        FROM tbl_target_blk
                        WHERE 1=1 ".$searchQuery."
                        GROUP BY bulan, tahun
                    ) AS v");
    $records = mysqli_fetch_array($sel);
    $totalRecordwithFilter = $records['full_count'];

    $empQuery = "SELECT bulan, tahun, id_target_blk FROM tbl_target_blk WHERE 1=1 ".$searchQuery." GROUP BY bulan, tahun ORDER BY tahun DESC LIMIT ".$row.",".$rowperpage."";
    $empRecords = mysqli_query($con, $empQuery);
    $data = array();

    $no = $row+1;
    while($row = mysqli_fetch_array($empRecords)) {
        $data[] = array(
            "no"  => $no++,
            "bulan" => date("F", mktime(0, 0, 0, $row['bulan'], 10)),
            "bulan_num" => $row['bulan'],
            "tahun" => $row['tahun'],
            "id" => $row['id_target_blk'],
            "token"  => $token

        );
    }

    $response = array(
        "draw" => intval($draw),
        "iTotalRecords" => $totalRecords,
        "iTotalDisplayRecords" => $totalRecordwithFilter,
        "aaData" => $data
    );

    echo json_encode($response);

?>