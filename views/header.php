<?php

if (!defined('website')) {include("index.php");die();}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title><?php echo  $title; ?></title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="shortcut icon" href="<?php echo $BaseUrl;?>/themes/img/favicon.png">
  
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/plugins/iCheck/all.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/morris.js/morris.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/jvectormap/jquery-jvectormap.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/bootstrap-daterangepicker/daterangepicker.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css">
  <link rel="stylesheet" href="<?php echo $BaseUrl;?>/themes/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
  
  <script src="<?php echo $BaseUrl;?>/themes/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="<?php echo $BaseUrl;?>/themes/bower_components/jquery-ui/jquery-ui.min.js"></script>
  <script type="text/javascript" src="<?php echo $BaseUrl; ?>/themes/dist/js/autoNumeric.js"></script>
  
  <!-- SWEET ALERT -->
  <link rel="stylesheet" type="text/css" href="<?php echo $BaseUrl; ?>/sweetalert/src/sweetalert.css">
  <script type="text/javascript" src="<?php echo $BaseUrl; ?>/sweetalert/src/sweetalert.min.js"></script>

  <!-- Google Font -->
  <link href="<?php echo $BaseUrl;?>/themes/dist/css/font.css" rel="stylesheet">

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>

  <!-- Select2 -->
  <link rel="stylesheet" href="<?php echo $BaseUrl; ?>/themes/bower_components/select2/dist/css/select2.min.css">

  <style>
    @media only screen and (max-width: 1990px) {
      .overflow-auto {
        overflow-x: auto;
      }
    }

    .nopadding {
      padding: 0 !important;
      margin: 0 !important;
    }
    td.details-control {
        background: url('https://cdn.rawgit.com/DataTables/DataTables/6c7ada53ebc228ea9bc28b1b216e793b1825d188/examples/resources/details_open.png') no-repeat center center;
        cursor: pointer;
    }
    tr.shown td.details-control {
        background: url('https://cdn.rawgit.com/DataTables/DataTables/6c7ada53ebc228ea9bc28b1b216e793b1825d188/examples/resources/details_close.png') no-repeat center center;
    }

    /* Overlay */
    #overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.5); /* Semi-transparent background */
        display: flex; /* Flexbox to center content */
        justify-content: center; /* Horizontally center the content */
        align-items: center; /* Vertically center the content */
        z-index: 9999; /* Ensure it overlays above everything else */
        display: none; /* Initially hidden */
        flex-direction: column; /* Allow stacking of spinner and text vertically */
    }

    /* Spinner style */
    .spinner {
        border: 4px solid rgba(255, 255, 255, 0.3);
        border-top: 4px solid white;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        animation: spin 2s linear infinite;
    }

    /* Spinner animation */
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    /* Loader text style */
    #loader {
        color: #fff;
        font-size: 24px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-top: 20px; /* Space between spinner and text */
    }

    #loader i {
        margin-right: 10px; /* Space between icon and text */
    }

   /*FIXED CSS*/
  </style>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">