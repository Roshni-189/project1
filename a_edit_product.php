<?php
include("config.php");
$id = $_GET['id'];
$res = mysqli_query($link,"SELECT * FROM tblproducts WHERE pid=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['update'])){
    $name = $_POST['pname'];
    $brand = $_POST['brand'];
    $cat = $_POST['category'];
    $sub = $_POST['subcategory'];
    $color = $_POST['color'];
    $qty = $_POST['qty'];
    $regular = $_POST['rprice'];
    $sale = $_POST['sprice'];
    $desc = $_POST['desc'];

    $imgName = $row['image'];
    if(!empty($_FILES['image']['name'])){
        $imgName = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$imgName);
    }

    $sql = "UPDATE tblproducts SET 
            pname='$name', b_id='$brand', c_id='$cat', sub_id='$sub',
            color='$color', qty='$qty',
            price='$regular', saleprice='$sale',
            description='$desc', image='$imgName'
            WHERE pid=$id";

    if(mysqli_query($link,$sql)){
        header("location:a_manage_product.php");
        exit;
    } else {
        echo "Error: ".mysqli_error($link);
    }
}

// Fetch brand, category, subcategory
$brands = mysqli_query($link, "SELECT * FROM tbl_brand ORDER BY b_name ASC");
$categories = mysqli_query($link, "SELECT * FROM tbl_category ORDER BY c_name ASC");
$subcategories = mysqli_query($link, "SELECT * FROM tbl_subcategory ORDER BY sub_name ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Product</title>
    <?php include("link.php")?>
</head>

<body>
    <div class="container py-4">
        <h2>Edit Product</h2>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="pname" class="form-control" value="<?= $row['pname'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Brand</label>
                <select name="brand" class="form-control" required>
                    <option value="">Select Brand</option>
                    <?php while($b = mysqli_fetch_assoc($brands)): ?>
                    <option value="<?= $b['b_id'] ?>" <?= ($b['b_id'] == $row['b_id']) ? "selected" : "" ?>>
                        <?= $b['b_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php while($c = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?= $c['c_id'] ?>" <?= ($c['c_id'] == $row['c_id']) ? "selected" : "" ?>>
                        <?= $c['c_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Subcategory</label>
                <select name="subcategory" class="form-control">
                    <option value="">Select Subcategory</option>
                    <?php while($s = mysqli_fetch_assoc($subcategories)): ?>
                    <option value="<?= $s['sub_id'] ?>" <?= ($s['sub_id'] == $row['sub_id']) ? "selected" : "" ?>>
                        <?= $s['sub_name'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="mb-3">
                <label>Color</label>
                <input type="text" name="color" class="form-control" value="<?= $row['color'] ?>">
            </div>
            <div class="mb-3">
                <label>Quantity</label>
                <input type="number" name="qty" class="form-control" value="<?= $row['qty'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Regular Price</label>
                <input type="number" name="rprice" class="form-control" value="<?= $row['price'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Sale Price</label>
                <input type="number" name="sprice" class="form-control" value="<?= $row['saleprice'] ?>" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="desc" class="form-control"><?= $row['description'] ?></textarea>
            </div>
            <div class="mb-3">
                <label>Image</label>
                <input type="file" name="image" class="form-control">
                <img src="images/<?= $row['image'] ?>" width="100" class="mt-2">
            </div>
            <button type="submit" name="update" class="btn btn-warning">Update</button>
            <a href="a_manage_product.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
    <?php include("script.php")?>
</body>

</html>