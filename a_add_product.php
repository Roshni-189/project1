<?php
include("config.php");

if(isset($_POST['submit'])){
    $name = $_POST['pname'];
    $brand = $_POST['brand'];
    $cat = $_POST['category'];
    $sub = $_POST['subcategory'];
    $color = $_POST['color'];
    $qty = $_POST['qty'];
    $regular = $_POST['rprice'];
    $sale = $_POST['sprice'];
    $desc = $_POST['desc'];

    // Image upload
    $imgName = "";
    if(!empty($_FILES['image']['name'])){
        $imgName = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/".$imgName);
    }

    $sql = "INSERT INTO tblproducts(pname,b_id,c_id,sub_id,color,qty,price,saleprice,description,image)
            VALUES('$name','$brand','$cat','$sub','$color','$qty','$regular','$sale','$desc','$imgName')";
    if(mysqli_query($link, $sql)){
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
    <title>Add Product</title>
    <?php include("link.php")?>
    <style>
    select.form-control,
    select.form-select {
        width: 100%;
        height: calc(2.5rem + 2px);
        padding: 0.375rem 0.75rem;
    }
    </style>
</head>

<body>
    <div class="container py-4">
        <h2>Add Product</h2>
        <form method="post" enctype="multipart/form-data">

            <!-- Product Name -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Product Name</label>
                <div class="col-sm-10">
                    <input type="text" name="pname" class="form-control" required>
                </div>
            </div>

            <!-- Brand -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Brand</label>
                <div class="col-sm-10">
                    <select name="brand" class="form-select" required>
                        <option value="">Select Brand</option>
                        <?php while($b = mysqli_fetch_assoc($brands)): ?>
                        <option value="<?= $b['b_id'] ?>"><?= $b['b_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Category -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Category</label>
                <div class="col-sm-10">
                    <select name="category" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php while($c = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= $c['c_id'] ?>"><?= $c['c_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Subcategory -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Subcategory</label>
                <div class="col-sm-10">
                    <select name="subcategory" class="form-select">
                        <option value="">Select Subcategory</option>
                        <?php while($s = mysqli_fetch_assoc($subcategories)): ?>
                        <option value="<?= $s['sub_id'] ?>"><?= $s['sub_name'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <!-- Color -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Color</label>
                <div class="col-sm-10">
                    <input type="text" name="color" class="form-control">
                </div>
            </div>

            <!-- Quantity -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Quantity</label>
                <div class="col-sm-10">
                    <input type="number" name="qty" class="form-control" required>
                </div>
            </div>

            <!-- Regular Price -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Regular Price</label>
                <div class="col-sm-10">
                    <input type="number" name="rprice" class="form-control" required>
                </div>
            </div>

            <!-- Sale Price -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Sale Price</label>
                <div class="col-sm-10">
                    <input type="number" name="sprice" class="form-control" required>
                </div>
            </div>

            <!-- Description -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Description</label>
                <div class="col-sm-10">
                    <textarea name="desc" class="form-control"></textarea>
                </div>
            </div>

            <!-- Image -->
            <div class="row mb-3">
                <label class="col-sm-2 col-form-label">Image</label>
                <div class="col-sm-10">
                    <input type="file" name="image" class="form-control">
                </div>
            </div>

            <!-- Buttons -->
            <div class="row mb-3">
                <div class="col-sm-10 offset-sm-2">
                    <button type="submit" name="submit" class="btn btn-primary">Save</button>
                    <a href="a_manage_product.php" class="btn btn-secondary">Back</a>
                </div>
            </div>

        </form>
    </div>
    <?php include("script.php")?>
</body>

</html>