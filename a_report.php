<?php
session_start();
include("config.php");

// ✅ Only admin can access
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: login.php");
    exit();
}

// ✅ Get all reported feedbacks
$sql = "SELECT f.*, u.uname, p.pname 
        FROM tbl_feedback f 
        JOIN tbl_user u ON f.uid=u.uid
        JOIN tblproducts p ON f.pid=p.pid
        WHERE f.report_flag=1
        ORDER BY f.created_at DESC";

$result = $link->query($sql);
?>
<!DOCTYPE html>
<html>

<head>
    <title>User Reports</title>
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
            <h4>User Reports</h4>
        </div>
            <?php
        if($result && $result->num_rows > 0){
            while($row = $result->fetch_assoc()){
                echo "<div class='card p-3 mb-2'>";
                echo "<b>User:</b> ".$row['uname']."<br>";
                echo "<b>Product:</b> ".$row['pname']."<br>";
                echo "<b>Rating:</b> ".$row['rating']."⭐<br>";
                echo "<p>".$row['feedback']."</p>";
                // ✅ Optionally, admin can mark it resolved
                echo "<a href='a_resolve_report.php?fid=".$row['fid']."' class='btn btn-success btn-sm'>Mark Resolved</a>";
                echo "</div>";
            }
        } else {
            echo "<p>No reported feedbacks.</p>";
        }
        ?>
    </div>
</body>

</html>