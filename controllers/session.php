<?php
session_start();

$timeout = 1800;

if(empty($_SESSION['userapp']))
{
	header("location: index.php");
	exit;
}

if(isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout))
{
    session_unset();
    session_destroy();
    header("location: index.php?timeout=true");
    exit;
}

$_SESSION['LAST_ACTIVITY'] = time();
?>
