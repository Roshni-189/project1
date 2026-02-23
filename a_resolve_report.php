<?php
session_start();
include("config.php");
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

if(isset($_GET['fid'])){
    $fid = intval($_GET['fid']);
    $sql = "UPDATE tbl_feedback SET report_flag=0 WHERE fid=$fid";
    $link->query($sql);
}
header("Location: a_report.php");
exit();
?>
