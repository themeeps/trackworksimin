<?php
if (!defined('website')) {include("index.php");die();}

// Ambil parameter pencarian
$keyword1 = isset($_POST['keyword1']) ? mysqli_real_escape_string($con, $_POST['keyword1']) : '';
$keyword2 = isset($_POST['keyword2']) ? mysqli_real_escape_string($con, $_POST['keyword2']) : '';
$keyword3 = isset($_POST['keyword3']) ? mysqli_real_escape_string($con, $_POST['keyword3']) : '';

// Set variabel untuk view
$keyword1 = $keyword1;
$keyword2 = $keyword2;
$keyword3 = $keyword3;

// Ambil view dengan parameter keyword
ob_start();
include "view_asn_history.php";
$hasil = ob_get_clean();

$response = array(
    'hasil' => $hasil
);

header('Content-Type: application/json');
echo json_encode($response);
?>