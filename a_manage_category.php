<?php
include("config.php");

// 🔍 Search
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM tbl_category WHERE c_name LIKE '%$search%' ORDER BY c_id ASC";
} else {
    $sql = "SELECT * FROM tbl_category ORDER BY c_id ASC";
}
$res = mysqli_query($link,$sql);

// 🗑 Delete
if (isset($_GET['del'])) {
    $id = intval($_GET['del']); // safe integer cast
    $delete = mysqli_query($link, "DELETE FROM tbl_category WHERE c_id = $id");

    if ($delete) {
        // Success msg
        header("Location: a_manage_category.php?msg=deleted");
        exit;
    } else {
        echo "<div class='msg' style='color:red;'>Error: " . mysqli_error($link) . "</div>";
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Manage Orders</title>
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
            <h2>Manage Categories</h2>
        </div>

        <div class="container">
            <a href="a_add_category.php" class="btn add btn-light mb-4 mt-4">+ Add Product</a>

            <form method="get" class="search-box">
                <input type="text" class="mb-4" name="search" placeholder="Search products..." value="<?= $search ?>">
                <button type="submit">Search</button>
            </form>
            <table class="table table-bordered table-striped">
                <tr class="">
                    <th>Category ID</th>
                    <th>Category Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $row['c_id'] ?></td>
                    <td><?= $row['c_name'] ?></td>
                    <td><a href="a_edit_category.php?id=<?= $row['c_id'] ?>" class="btn btn-warning btn-sm">✏ Edit</a>
                    </td>
                    <td><a href="a_manage_category.php?del=<?= $row['c_id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete this category?')">🗑 Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>