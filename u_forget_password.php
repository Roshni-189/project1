<?php
session_start();
include("config.php");

// If form submitted
if (isset($_POST['reset'])) {
    $email = $_POST['email'];
    $newpass = $_POST['newpass'];
    $cpass = $_POST['cpass'];

    // Check email exists
    $check_sql = "SELECT * FROM tbl_user WHERE email='$email'";
    $result = mysqli_query($link, $check_sql);

    if (mysqli_num_rows($result) > 0) {
        if ($newpass === $cpass) {
            // Update password
            $update_sql = "UPDATE tbl_user SET pass='$newpass' WHERE email='$email'";
            if (mysqli_query($link, $update_sql)) {
                echo "<script>alert('Password Reset Successfully. Please Login Again.'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Error while updating password');</script>";
            }
        } else {
            echo "<script>alert('Passwords do not match');</script>";
        }
    } else {
        echo "<script>alert('Email not found!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forget Password</title>
    <?php include("link.php")?>

    <style>
    body {
        background: #f8f9fa;
    }

    .card-box {
        max-width: 450px;
        margin: 70px auto;
        padding: 30px;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }
    </style>
</head>

<body>

    <div class="container">
        <div class="card-box">
            <h3 class="text-center mb-4"> Forget Password</h3>
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Enter Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Enter registered email" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <input type="password" class="form-control" name="newpass" placeholder="Enter new password"
                        required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control" name="cpass" placeholder="Confirm password" required>
                </div>

                <div class="d-grid">
                    <button type="submit" name="reset" class="btn btn-primary">Reset Password</button>
                </div>

                <div class="text-center mt-3">
                    <a href="user_login.php">Back to Login</a>
                </div>
            </form>
        </div>
    </div>
    <?php include("script.php")?>
    <!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script> -->
</body>

</html>