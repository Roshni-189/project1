<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !empty($_POST['email'])) {
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $date = date("Y-m-d H:i:s");

    // check already exists
    $check = mysqli_query($link, "SELECT * FROM tbl_subscriber WHERE email='$email'");

    if (mysqli_num_rows($check) == 0) {
        if (mysqli_query($link, "INSERT INTO tbl_subscriber (email, subscribe_date) VALUES ('$email', '$date')")) {
            $id = mysqli_insert_id($link);
            echo "<div style='color:green;font-weight:bold;'>✅ Thank You For Subscribing! (Your ID: $id)</div>";
        } else {
            echo "<div style='color:red;font-weight:bold;'>❌ Something went wrong, try again.</div>";
        }
    } else {
        echo "<div style='color:orange;font-weight:bold;'>⚠️ You are already subscribed!</div>";
    }
} else {
    echo "<div style='color:red;font-weight:bold;'>⚠️ Please enter an email.</div>";
}
?>