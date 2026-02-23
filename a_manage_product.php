<?php
include("config.php");

// 🔍 Search functionality
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT p.*, b.b_name, c.c_name, s.sub_name 
            FROM tblproducts p
            LEFT JOIN tbl_brand b ON p.b_id = b.b_id
            LEFT JOIN tbl_category c ON p.c_id = c.c_id
            LEFT JOIN tbl_subcategory s ON p.sub_id = s.sub_id
            WHERE p.pname LIKE '%$search%' 
            ORDER BY p.pid ASC";
} else {
    $sql = "SELECT p.*, b.b_name, c.c_name, s.sub_name 
            FROM tblproducts p
            LEFT JOIN tbl_brand b ON p.b_id = b.b_id
            LEFT JOIN tbl_category c ON p.c_id = c.c_id
            LEFT JOIN tbl_subcategory s ON p.sub_id = s.sub_id
            ORDER BY p.pid ASC";
}

$res = mysqli_query($link, $sql);

// Delete product
if(isset($_GET['id'])){
    $id = $_GET['id'];
    mysqli_query($link,"DELETE FROM tblproducts WHERE pid=$id");
    header("location:a_manage_product.php");
    exit;
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Products</title>
    <?php include("link.php")?>
    <style>
    .header-bar {
        background: #d9e5f1ff;
        padding: 15px;
        text-align: center;
    }

    body {
        background: #f8f9fa;
    }

    .sidebar {
        width: 250px;
        background: #343a40;
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        padding: 15px;
    }

    .main {
        margin-left: 250px;
        padding: 20px;
    }

    .sidebar h4 {
        text-align: center;
        margin-bottom: 20px;
        color: white;
    }

    .sidebar a {
        display: block;
        padding: 10px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #495057;
    }

    table {
        width: auto;
        margin: auto;
        border-collapse: collapse;
        background: #fff;
    }

    th,
    td {
        padding: 15px;
        text-align: center;
    }

    th {
        background: #2c3e50;
        color: #fff;
    }

    button {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .view {
        background: #3498db;
        color: white;
    }

    .del {
        background: #e74c3c;
        color: white;
    }

    .msg {
        text-align: center;
        color: green;
        margin: 10px;
    }

    /* img {
        max-width: 50px;
    } */

    .sidebar h4 {
        text-align: center;
        margin-bottom: 20px;
        color: white;
    }

    .sidebar-logo {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    .product-img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 5px;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4>
            <img src="images/banner.png" alt="">
            Online Stationery Shop
        </h4>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="a_manage_product.php">Manage Products</a>
        <a href="a_manage_brand.php">Manage Brands</a>
        <a href="a_manage_category.php">Manage Categories</a>
        <a href="a_manage_subcategory.php">Manage Subcategories</a>
        <a href="a_manage_orders.php">Manage Orders</a>
        <a href="a_manage_discounts.php">Manage Discounts</a>
        <a href="a_manage_subscribers.php">View Subscribers</a>
        <a href="a_view_customers.php">View Customers</a>
        <a href="a_view_feedback.php">View Feedback</a>
        <a href="a_report.php">Reports</a>
        <a href="logout.php">Logout</a>
    </div>

    <div class="main">
        <div class="header-bar">
            <h2>Manage Products</h2>
        </div>

        <div class="container">
            <a href="a_add_product.php" class="btn add btn-light mb-4 mt-4">+ Add Product</a>

            <form method="get" class="search-box">
                <input type="text" class="mb-4" name="search" placeholder="Search products..." value="<?= $search ?>">
                <button type="submit">Search</button>
            </form>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>Name</th>
                    <th>Brand</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Color</th>
                    <th>Qty</th>
                    <th>Regular Price</th>
                    <th>Sale Price</th>
                    <th>Description</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>

                <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $row['pname'] ?></td>
                    <td><?= $row['b_name'] ?></td>
                    <td><?= $row['c_name'] ?></td>
                    <td><?= $row['sub_name'] ?></td>
                    <td><?= $row['color'] ?></td>
                    <td><?= $row['qty'] ?></td>
                    <td><?= $row['price'] ?></td>
                    <td><?= $row['saleprice'] ?></td>
                    <td style="max-width: 100px;"><?= $row['description'] ?></td>
                    <td><img src="images/<?= $row['image'] ?>" alt="" class="product-img"></td>
                    <td>
                        <a href="a_edit_product.php?id=<?= $row['pid'] ?>" class="btn edit">Edit</a>
                        <a href="a_manage_product.php?id=<?= $row['pid'] ?>" class="btn del"
                            onclick="return confirm('Are you sure?')">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
    <?php include("script.php")?>
</body>

</html>