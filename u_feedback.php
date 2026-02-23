<?php
session_start();
include("config.php");

if(!isset($_SESSION["sid"])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['submit_feedback'])){
    $uid = $_SESSION['sid'];
    $pid = intval($_POST['pid']);
    $feedback = $link->real_escape_string($_POST['feedback_text']);
    $rating = intval($_POST['rating']);

$sql = "INSERT INTO tbl_feedback(uid, pid, feedback, rating, report_flag, created_at) 
        VALUES('$uid', '$pid', '$feedback', '$rating', 0, NOW())";

    if($link->query($sql)){
        echo "<script>alert('Feedback submitted!');window.location='user_dashboard.php?pid=$pid';</script>";
    } else {
        echo "<script>alert('Error: ".$link->error."');window.location='user_dashboard.php?pid=$pid';</script>";
    }
}
?>