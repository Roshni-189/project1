<?php
include("config.php");

if(isset($_POST['submit'])){
    $cname=$_POST['cname'];
    mysqli_query($link,"INSERT INTO tbl_category(c_name) VALUES('$cname')");
    header("location:a_manage_category.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Category</title>
  <?php include("link.php")?>
  <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"> -->
</head>
<body class="container mt-4">
  <h2>Add Category</h2>
  <form method="post" class="mt-3">
    <div class="mb-3">
      <label>Category Name</label>
      <input type="text" name="cname" class="form-control" required>
    </div>
    <button type="submit" name="submit" class="btn btn-success">Save</button>
    <a href="a_manage_category.php" class="btn btn-secondary">Back</a>
  </form>
    <?php include("script.php")?>

</body>
</html>
