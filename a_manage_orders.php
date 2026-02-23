<?php
include("config.php");

// Delete order
if (isset($_GET['delete'])) {
    $oid = $_GET['delete'];
    mysqli_query($link, "DELETE FROM tbl_order WHERE o_id='$oid'");
    echo "<script>window.location='a_manage_orders.php';</script>";
}

// Fetch orders with user name
$sql = "SELECT o.*, u.uname 
        FROM tbl_order o 
        JOIN tbl_user u ON o.uid=u.uid 
        ORDER BY o.o_id ASC";
$res = mysqli_query($link,$sql);

if(!$res){
    die("Query Error: ".mysqli_error($link));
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
        <div class="header-bar mb-4">
            <h2>Manage Orders</h2>
        </div>
        <div class="container">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <th>Order ID</th>
                    <th>User Name</th>
                    <th>Product Name</th>
                    <th>Shipping Address</th>
                    <th>Final Price</th>
                    <th>Alternative Mobile</th>
                    <th>Status</th>
                    <th>Payment Card</th>
                    <th>Actions</th>
                </tr>
                <?php while($row=mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?= $row['o_id'] ?></td>
                    <td><?= $row['uname'] ?></td>
                    <td><?= $row['pname'] ?></td>
                    <td><?= $row['shipping_order'] ?></td>
                    <td>₹<?= $row['final_price'] ?></td>
                    <td><?= $row['alt_mobile'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><?= $row['payment_card'] ?></td>
                    <td>
                        <a href="a_manage_orders.php?delete=<?= $row['o_id'] ?>"
                            onclick="return confirm('Delete this order?')">Delete</a>
                        <a href="a_view_order.php?o_id=<?= $row['o_id'] ?>" class="btn">View</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
        <?php include("script.php")?>
</body>

</html>