<?php
session_start();
include("config.php");

// Only these are admins
$adminEmails = ["roshni@gmail.com", "nupur@gmail.com", "yashvi@gmail.com"];

if (isset($_POST['login'])) {
    $email = trim(mysqli_real_escape_string($link, $_POST['email']));
    $pass  = trim(mysqli_real_escape_string($link, $_POST['password']));

    if ($email == "" || $pass == "") {
        echo "<script>alert('Please enter email and password');</script>";
    } else {
        // simple query: check user with email and password
        $q = "SELECT uid, uname, email, pass, role FROM tbl_user WHERE email='$email' LIMIT 1";
        $r = mysqli_query($link, $q);

        if (!$r || mysqli_num_rows($r) == 0) {
            echo "<script>alert('Invalid Email or Password OR You are not Registered!');</script>";
        } else {
            $row = mysqli_fetch_assoc($r);

            // Compare password (plain-text). If you migrate to hashed later, change here.
            if ($pass !== $row['pass']) {
                echo "<script>alert('Invalid Email or Password!');</script>";
            } else {
                // if email is in admin list, allow admin
                if (in_array(strtolower($row['email']), array_map('strtolower', $adminEmails))) {
                    $_SESSION['sid']  = $row['uid'];
                    $_SESSION['role'] = "admin";
                    $_SESSION['user'] = $row['uname'];
                    header("Location: admin_dashboard.php");
                    exit();
                } else {
                    // NOT in admin list -> user only (even if DB role='admin', we do not trust it)
                    $_SESSION['sid']  = $row['uid'];
                    $_SESSION['role'] = "user";
                    $_SESSION['user'] = $row['uname'];

                    if (isset($row['role']) && $row['role'] === 'admin') {
                        // someone set role=admin in DB but email not allowed: warn user
                        echo "<script>alert('You are not authorized as admin. Logged in as user. Contact administrator.'); window.location='user_dashboard.php';</script>";
                        exit();
                    } else {
                        header("Location: user_dashboard.php");
                        exit();
                    }
                }
            }
        }
    }
}

if (isset($_GET['guest'])) {
    $_SESSION['role'] = "guest";
    $_SESSION['user'] = "Guest";
    header("Location: guest_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <?php include("link.php")?>
    <style>
    .portfolio {
        background: url("images/banner.png") center;
        background-size: cover;
        width: 100%;
        height: 100%;
    }
    </style>
    </style>
</head>

<body>
    <?php include("header.php")?>
    <section class="page-section portfolio" id="portfolio">
        <div class="container">
            <div class="container mb-3">
                <div class="row justify-content-center">
                    <div class="col-lg-8 col-xl-7">

                        <form action="" method="post" class="card shadow p-4 login-card">
                            <h1 class="text-center mb-4">Login Page</h1>
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter email address"
                                required>
                            <label class="mt-3">Password</label>
                            <input type="password" name="password" class="form-control"
                                placeholder="Enter your password" required>
                            <div class="text-end mt-2"><a href="u_forget_password.php">Forget password?</a></div>
                            <div class="d-grid mb-3 text-center">
                                <button type="submit" name="login" class="btn btn-primary login-btn">LOG IN</button>
                            </div>
                            <div class="text-center mt-3">
                                Don't have an account? <a href="register.php">Register</a><br>
                                <a href="guest_dashboard.php">Continue As Guest</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php include("footer.php")?>
</body>

</html>