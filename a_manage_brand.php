<?php
include("config.php");

// 🔍 Search
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM tbl_brand WHERE b_name LIKE '%$search%' ORDER BY b_id DESC";
} else {
    $sql = "SELECT * FROM tbl_brand ORDER BY b_id DESC";
}
$res = mysqli_query($link,$sql);

if(isset($_GET['del'])){
    $id = intval($_GET['del']);
    mysqli_query($link,"DELETE FROM tbl_brand WHERE b_id=$id");
    header("Location: a_manage_brand.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Manage Brands</title>
    <?php include("link.php")?>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"> -->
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
        /* border: solid #ccc; */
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
            <h2>Manage Brands</h2>
        </div>

        <div class="container">
            <a href="a_add_brand.php" class="btn add btn-light mb-4 mt-4"> Add Product</a>

            <form method="get" class="mb-3">
                <input type="text" name="search" placeholder="Search brand..." value="<?= $search ?>">
                <button type="submit" class="btn btn-primary btn-sm">Search</button>
            </form>

            <table class="table table-bordered table-striped">
                <tr class="">
                    <th>Brand ID</th>
                    <th>Brand Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $row['b_id'] ?></td>
                    <td><?= $row['b_name'] ?></td>
                    <td><a href="a_edit_brand.php?id=<?= $row['b_id'] ?>" class="btn btn-warning btn-sm"> Edit</a></td>
                    <td><a href="a_manage_brand.php?del=<?= $row['b_id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure?')">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <?php include("link.php")?>
</body>

</html>