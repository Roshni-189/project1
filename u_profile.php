<?php
session_start();
include("config.php");

// Check if user is logged in
if (!isset($_SESSION["sid"])) {
    header("Location: login.php"); 
    exit();
}

$sid = $_SESSION["sid"];

// Fetch user data
$sql = "SELECT * FROM tbl_user WHERE uid = '$sid'";
$result = mysqli_query($link, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $data = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('User data not found!'); window.location.href='user_dashboard.php';</script>";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <?php include("link.php")?>

    <!-- Bootstrap CSS -->
    <!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"> -->

    <style>
        .profile-card {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 6px 15px rgba(0, 0, 0, 0.2);
            background: #fff;
        }
        .profile-card h2 {
            color: #333;
            font-weight: bold;
        }
        .profile-info p {
            font-size: 16px;
            margin: 8px 0;
        }
        .btn-custom {
            border-radius: 25px;
            padding: 10px 20px;
        }
    </style>
</head>

<body>
    <?php include("u_header.php")?>
    <div class="container">
        <div class="profile-card">
            <h2 class="text-center mb-4">Welcome, <?php echo $_SESSION["user"]; ?></h2>
            <div class="profile-info">
                <p><strong>User ID:</strong> <?php echo $data["uid"]; ?></p>
                <p><strong>Name:</strong> <?php echo $data["uname"]; ?></p>
                <p><strong>Email:</strong> <?php echo $data["email"]; ?></p>
                <p><strong>Mobile:</strong> <?php echo $data["phone_no"]; ?></p>
                <p><strong>Address:</strong> <?php echo $data["u_address"]; ?></p>
                <p><strong>Last Login:</strong> <?php echo $data["last_login"]; ?></p>
            </div>

            <div class="text-center mt-4">
                <a href="user_dashboard.php" class="btn btn-primary "> Back to Dashboard</a>
                <a href="u_edit_profile.php" class="btn btn-warning "> Edit Profile</a>
                <a href="logout.php" class="btn btn-danger "> Logout</a>
            </div>
        </div>
    </div>
    <?php include("script.php")?>
</body>

</html>
