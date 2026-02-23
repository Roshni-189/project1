<?php 
include("config.php");

// 🔍 Search functionality
$search = "";
if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM tbl_discount WHERE dname LIKE '%$search%' ORDER BY did ASC";
} else {
    $sql = "SELECT * FROM tbl_discount ORDER BY did ASC";
}
$res = mysqli_query($link,$sql);

// 🗑️ Delete discount
if(isset($_GET['id'])){
    $id = $_GET['id']; 
    mysqli_query($link,"DELETE FROM tbl_discount WHERE did=$id");
    header("location:a_manage_discounts.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Manage Discounts</title>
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

    .btn {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .edit {
        background: #3498db;
        color: white;
    }

    .del {
        background: #e74c3c;
        color: white;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4><img src="images/banner.png" alt=""> Online Stationery Shop</h4>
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
            <h2>Manage Discounts</h2>
        </div>

        <div class="container">
            <a href="a_add_discount.php" class="btn btn-light mb-4 mt-4">+ Add Discount</a>

            <form method="get" class="search-box">
                <input type="text" class="mb-4" name="search" placeholder="Search discounts..." value="<?= $search ?>">
                <button type="submit">Search</button>
            </form>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>Name</th>
                    <th>Value</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Actions</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $row['dname'] ?></td>
                    <td><?= $row['dvalue'] ?></td>
                    <td><?= $row['start_date'] ?></td>
                    <td><?= $row['end_date'] ?></td>
                    <td>
                        <a href="a_edit_discount.php?id=<?= $row['did'] ?>" class="btn edit">Edit</a>
                        <a href="a_manage_discounts.php?id=<?= $row['did'] ?>" class="btn del"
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