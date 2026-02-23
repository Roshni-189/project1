<?php
include("config.php");
$message = "";

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($link, "DELETE FROM tbl_subscriber WHERE subscriber_id=$id");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Manage Subscribers</title>
    <?php include("link.php")?>
    <<style>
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
        .msg {
        margin: 10px 0;
        padding: 10px;
        border-radius: 5px;
        font-weight: bold;
        }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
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
            <h2>Manage Subscriber</h2>
        </div>
        <?php if ($message != ""): ?>
        <div class="msg <?php echo (strpos($message, 'Thank') !== false) ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>
        <?php endif; ?>

        <h2>Subscribers List</h2>
        <table border="1" cellpadding="8" cellspacing="0" class="table table-bordered table-striped">
            <tr>
                <th>Id</th>
                <th>Email</th>
                <th>Subscribe Date</th>
                <th>Action</th>
            </tr>
            <?php
            $res = mysqli_query($link, "SELECT * FROM tbl_subscriber ORDER BY subscribe_date ASC");
            while ($row = mysqli_fetch_assoc($res)) {
                echo "<tr>
                <td>{$row['subscriber_id']}</td>
                <td>{$row['email']}</td>
                <td>{$row['subscribe_date']}</td>
                <td>
                    <a href='a_manage_subscribers.php?delete={$row['subscriber_id']}' 
                       onclick=\"return confirm('Are you sure you want to delete this subscriber?');\">
                       <button class='del'>Delete</button>
                    </a>
                </td>
              </tr>";
    }
    ?>
            </table>
</body>

</html>