<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['bname'];
    $sql = "INSERT INTO tbl_brand(b_name) VALUES('$name')";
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
    <title>Add Brand</title>
    <?php include("link.php")?>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
</head>
<body class="container mt-4">
    <h2>Add Brand</h2>
    <form method="post">
        <div class="mb-3">
            <label>Brand Name</label>
            <input type="text" name="bname" class="form-control" required>
        </div>
        <button type="submit" name="submit" class="btn btn-success">Save</button>
        <a href="a_manage_brand.php" class="btn btn-secondary">Back</a>
    </form>
</body>
</html>
