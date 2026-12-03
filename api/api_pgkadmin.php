<?php
require_once "../config.php";

if(function_exists($_GET['func'])) {
    $_GET['func']();
}

function get_subrealisasi()
{
    global $con;
    
    $query = $con->query("SELECT nmr_seri, warna FROM tb_subrealisasi GROUP BY nmr_seri, warna ORDER BY nmr_seri ASC");
    
    while($row = mysqli_fetch_object($query))
    {
        $data[] = $row;
    }
    
    $response = array(
        'status' => 1,
        'message' => 'Success',
        'data' => $data
    );
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

function get_subrealisasi_id()
{
    global $con;
    
    if (!empty($_GET["id"])) {
        $id = $_GET["id"];
    }
    
    $query = "SELECT nmr_seri, warna FROM tb_subrealisasi WHERE nmr_seri = '$id' GROUP BY nmr_seri, warna";
    $result = $con->query($query);
    
    while($row = mysqli_fetch_object($result))
    {
        $data[] = $row;
    }
    
    if($data)
    {
        $response = array(
            'status' => 1,
            'message' => 'Success',
            'data' => $data
        );
    }
    else
    {
        $response = array(
            'status' => 0,
            'message' => 'No Data Found'
        );
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

function get_subrealisasi_warna()
{
    global $con;
    
    if (!empty($_GET["warna"])) {
        $warna = $_GET["warna"];
    }
    
    $query = "SELECT nmr_seri, warna FROM tb_subrealisasi WHERE warna LIKE '%$warna%' GROUP BY nmr_seri, warna ORDER BY nmr_seri ASC";
    $result = $con->query($query);
    
    while($row = mysqli_fetch_object($result))
    {
        $data[] = $row;
    }
    
    if($data)
    {
        $response = array(
            'status' => 1,
            'message' => 'Success',
            'data' => $data
        );
    }
    else
    {
        $response = array(
            'status' => 0,
            'message' => 'No Data Found'
        );
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

function add_subrealisasi()
{
    global $con;
    
    $nmr_seri = isset($_POST['nmr_seri']) ? $_POST['nmr_seri'] : '';
    $warna = isset($_POST['warna']) ? $_POST['warna'] : '';
    
    if(empty($nmr_seri) || empty($warna))
    {
        $response = array(
            'status' => 0,
            'message' => 'Parameter nmr_seri dan warna harus diisi'
        );
    }
    else
    {
        $query = "INSERT INTO tb_subrealisasi (nmr_seri, warna) VALUES ('$nmr_seri', '$warna')";
        
        if($con->query($query))
        {
            $response = array(
                'status' => 1,
                'message' => 'Data berhasil ditambahkan',
                'data' => array(
                    'nmr_seri' => $nmr_seri,
                    'warna' => $warna
                )
            );
        }
        else
        {
            $response = array(
                'status' => 0,
                'message' => 'Gagal menambahkan data: ' . $con->error
            );
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

function update_subrealisasi()
{
    global $con;
    
    $old_nmr_seri = isset($_POST['old_nmr_seri']) ? $_POST['old_nmr_seri'] : '';
    $nmr_seri = isset($_POST['nmr_seri']) ? $_POST['nmr_seri'] : '';
    $warna = isset($_POST['warna']) ? $_POST['warna'] : '';
    
    if(empty($old_nmr_seri) || empty($nmr_seri) || empty($warna))
    {
        $response = array(
            'status' => 0,
            'message' => 'Parameter old_nmr_seri, nmr_seri, dan warna harus diisi'
        );
    }
    else
    {
        $query = "UPDATE tb_subrealisasi SET nmr_seri = '$nmr_seri', warna = '$warna' WHERE nmr_seri = '$old_nmr_seri'";
        
        if($con->query($query))
        {
            $response = array(
                'status' => 1,
                'message' => 'Data berhasil diupdate'
            );
        }
        else
        {
            $response = array(
                'status' => 0,
                'message' => 'Gagal mengupdate data: ' . $con->error
            );
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}

function delete_subrealisasi()
{
    global $con;
    
    if (!empty($_GET["id"])) {
        $id = $_GET["id"];
    }
    
    if(empty($id))
    {
        $response = array(
            'status' => 0,
            'message' => 'Parameter id harus diisi'
        );
    }
    else
    {
        $query = "DELETE FROM tb_subrealisasi WHERE nmr_seri = '$id'";
        
        if($con->query($query))
        {
            $response = array(
                'status' => 1,
                'message' => 'Data berhasil dihapus'
            );
        }
        else
        {
            $response = array(
                'status' => 0,
                'message' => 'Gagal menghapus data: ' . $con->error
            );
        }
    }
    
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>