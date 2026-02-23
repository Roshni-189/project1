<?php
include("config.php");
$id = $_GET['id'];
$res = mysqli_query($link,"SELECT * FROM tbl_brand WHERE b_id=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $name = $_POST['bname'];
    $sql = "UPDATE tbl_brand SET b_name='$name' WHERE b_id=$id";
    if(mysqli_query($link,$sql)){
        header("Location: a_manage_brand.php");
        exit;
    } else {
        echo "Error: ".mysqli_error($link);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Brand</title>
    <?php include("link.php")?>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
</head>
<body class="container mt-4">
    <h2>Edit Brand</h2>
    <form method="post">
        <div class="mb-3">
            <label>Brand Name</label>
            <input type="text" name="bname" class="form-control" value="<?= $row['b_name'] ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update</button>
        <a href="a_manage_brand.php" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>
