<?php
include("config.php");
$id=$_GET['id'];
$res=mysqli_query($link,"SELECT * FROM tbl_category WHERE c_id=$id");
$row=mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $cname=$_POST['cname'];
    mysqli_query($link,"UPDATE tbl_category SET c_name='$cname' WHERE c_id=$id");
    header("location:a_manage_category.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Category</title>
  <?php include("link.php")?>
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
</head>
<body class="container mt-4">
  <h2>Edit Category</h2>
  <form method="post" class="mt-3">
    <div class="mb-3">
      <label>Category Name</label>
      <input type="text" name="cname" class="form-control" value="<?= $row['c_name'] ?>" required>
    </div>
    <button type="submit" name="update" class="btn btn-primary">Update</button>
    <a href="a_manage_category.php" class="btn btn-secondary">Back</a>
  </form>
    <?php include("script.php")?>

</body>
</html>
