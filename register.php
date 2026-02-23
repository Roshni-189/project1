<?php
// register.php - simple version
include("config.php");

// Admin emails (only these are admins)
$adminEmails = ["roshni@gmail.com", "nupur@gmail.com", "yashvi@gmail.com"];

if (isset($_POST['btnregister'])) {

    // basic sanitize
    $uname = trim(mysqli_real_escape_string($link, $_POST['txtsname']));
    $email = trim(mysqli_real_escape_string($link, $_POST['txtemail']));
    $phone = trim(mysqli_real_escape_string($link, $_POST['txtphone']));
    $city  = trim(mysqli_real_escape_string($link, $_POST['city']));
    $pass  = trim(mysqli_real_escape_string($link, $_POST['txtpassword']));
    $cpass = trim(mysqli_real_escape_string($link, $_POST['txtcpassword']));

    // basic validations
    if ($uname=="" || $email=="" || $phone=="" || $city=="" || $pass=="" || $cpass=="") {
        echo "<script>alert('Please fill all fields');</script>";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format');</script>";
    } else if ($pass !== $cpass) {
        echo "<script>alert('Password and Confirm Password do not match');</script>";
    } else if (strlen($pass) < 6) {
        echo "<script>alert('Password must be at least 6 characters');</script>";
    } else {
        // Block admin emails from registering
        if (in_array(strtolower($email), array_map('strtolower', $adminEmails))) {
            echo "<script>alert('Please Try Another Email Id'); window.location='register.php';</script>";
            exit();
        }

        // check duplicate email
        $q = "SELECT uid FROM tbl_user WHERE email='$email' LIMIT 1";
        $r = mysqli_query($link, $q);
        if ($r && mysqli_num_rows($r) > 0) {
            echo "<script>alert('Email already registered');</script>";
        } else {
            // insert as normal user (force role = 'user')
            // NOTE: storing plain-text password (because your DB currently uses plain text).
            // For better security later, use password_hash() and update DB.
            $role = 'user';
            $ins = "INSERT INTO tbl_user (uname, email, pass, phone_no, u_address, last_login, role) 
                    VALUES ('$uname', '$email', '$pass', '$phone', '$city', NOW(), '$role')";
            if (mysqli_query($link, $ins)) {
                echo "<script>alert('Registration successful'); window.location='login.php';</script>";
                exit();
            } else {
                echo "<script>alert('Registration error: " . addslashes(mysqli_error($link)) . "');</script>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include("link.php"); ?>
    <title>User Register</title>
</head>

<body id="page-top">
    <?php include("header.php"); ?>
    <br><br>

    <section class="page-section portfolio" id="portfolio">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 col-xl-7">

                    <form method="post" id="registerForm" class="card p-4">
                        <h2 class="mb-3">Register</h2>

                        <div class="form-floating mb-2">
                            <input class="form-control" id="txtsname" name="txtsname" type="text"
                                placeholder="Full Name" required>
                            <label for="txtsname">Full Name</label>
                        </div>

                        <div class="form-floating mb-2">
                            <input class="form-control" id="txtemail" name="txtemail" type="email"
                                placeholder="name@example.com" required>
                            <label for="txtemail">Email address</label>
                        </div>

                        <div class="form-floating mb-2">
                            <input class="form-control" id="txtphone" name="txtphone" type="text" placeholder="Mobile"
                                required>
                            <label for="txtphone">Mobile Number</label>
                        </div>

                        <div class="form-floating mb-2">
                            <input class="form-control" id="city" name="city" type="text" placeholder="Address/City"
                                required>
                            <label for="city">Address / City</label>
                        </div>

                        <div class="form-floating mb-2">
                            <input class="form-control" id="txtpassword" name="txtpassword" type="password"
                                placeholder="Password" required>
                            <label for="txtpassword">Password</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input class="form-control" id="txtcpassword" name="txtcpassword" type="password"
                                placeholder="Confirm Password" required>
                            <label for="txtcpassword">Confirm Password</label>
                        </div>

                        <!-- role input removed from UI to avoid misuse -->
                        <button class="btn btn-primary" type="submit" name="btnregister">Register</button><br>
                        <a href="login.php" class="btn btn-secondary">Already User ? Login Here</a>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <?php include("footer.php"); ?>
</body>

</html>