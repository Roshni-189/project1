<?php
session_start();
include("config.php");

$uid = $_SESSION['sid'] ?? null;
if(!$uid){
    header("Location: login.php");
    exit;
}

if(isset($_GET['pid'])){
    $pid = intval($_GET['pid']);
    
    // check already exists
    $check = mysqli_query($link, "SELECT * FROM wishlist WHERE uid='$uid' AND pid='$pid'");
    if(mysqli_num_rows($check) == 0){
        $ins = mysqli_query($link, "INSERT INTO wishlist(uid, pid) VALUES('$uid', '$pid')");
    }
}

header("Location: wishlist.php");
exit;
?>
