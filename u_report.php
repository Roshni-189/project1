<?php
session_start();
include("config.php");

// ✅ User should be logged in
if(!isset($_SESSION["sid"]) || $_SESSION["sid"] == null){
    header("Location: login.php");
    exit();
}

// ✅ Get feedback id and product id
if(isset($_GET['fid']) && isset($_GET['pid'])){
    $fid = intval($_GET['fid']);
    $pid = intval($_GET['pid']);

    // ✅ Update report_flag
    $sql = "UPDATE tbl_feedback SET report_flag=1 WHERE fid=$fid";
    if($link->query($sql)){
        // Success → back to product page
        header("Location: user_dashboard.php?pid=$pid&msg=Feedback reported successfully");
        exit();
    } else {
        echo "Error: " . $link->error;
    }
} else {
    header("Location: user_dashboard.php");
    exit();
}
?>
