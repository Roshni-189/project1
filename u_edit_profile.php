<?php
session_start();
include("config.php");

// Check user login
if (!isset($_SESSION["sid"])) {
    header("Location: login.php");
    exit();
}

$sid = $_SESSION["sid"];

// Get current user data
$sql = "SELECT * FROM tbl_user WHERE uid = '$sid'";
$result = mysqli_query($link, $sql);
$data = mysqli_fetch_assoc($result);

// Update profile
if (isset($_POST['update'])) {
    $uname = $_POST['uname'];
    $email = $_POST['email'];
    $phone = $_POST['phone_no'];
    $address = $_POST['u_address'];

    $update_sql = "UPDATE tbl_user 
                   SET uname='$uname', email='$email', phone_no='$phone', u_address='$address' 
                   WHERE uid='$sid'";

    if (mysqli_query($link, $update_sql)) {
        echo "<script>alert('Profile Updated Successfully');window.location='u_profile.php';</script>";
    } else {
        echo "Error: " . mysqli_error($link);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profile</title>
    <?php include("link.php")?>

    <style>
        body {
            background: #f8f9fa;
        }
        .edit-card {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            background: #fff;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<?php include("u_header.php")?>
<div class="container">
    <div class="edit-card">
        <h2 class="text-center mb-4">Edit Profile</h2>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="uname" 
                       value="<?php echo $data['uname']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" 
                       value="<?php echo $data['email']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile No</label>
                <input type="text" class="form-control" name="phone_no" 
                       value="<?php echo $data['phone_no']; ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Address</label>
                <textarea class="form-control" name="u_address" rows="3" required><?php echo $data['u_address']; ?></textarea>
            </div>

            <div class="d-flex justify-content-between">
                <button type="submit" name="update" class="btn btn-primary">Update</button>
                <a href="u_profile.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php include("u_footer.php")?>
<?php include("script.php")?>
</body>
</html>
