<?php 
session_start();
include("config.php");

// --- Check if admin is logged in ---
if(!isset($_SESSION["sid"]) || $_SESSION["sid"] == null){
    header("Location: login.php");
    exit();
}

// --- Check if role is admin ---
if (!isset($_SESSION['role']) || $_SESSION['role'] != "admin") {
    header("Location: login.php");
    exit();
}

$productCount = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM tblproducts"))['total'];
$orderCount   = mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM tbl_order"))['total'];
$feedbackCount= mysqli_fetch_assoc(mysqli_query($link, "SELECT COUNT(*) as total FROM tbl_feedback"))['total'];

/* --- NEW: Fetch recent orders (last 6) with user details --- */
$recent_sql = "SELECT o.o_id, o.uid, o.pname, o.final_price, o.shipping_order, o.alt_mobile, o.status, o.payment_card, o.order_date, u.uname, u.email
               FROM tbl_order o
               LEFT JOIN tbl_user u ON o.uid = u.uid
               ORDER BY o.order_date DESC
               LIMIT 3";
$recent_res = mysqli_query($link, $recent_sql);
if(!$recent_res){
    // optional: log or show debug during development
    // die("Recent Orders Query Error: ".mysqli_error($link));
    $recent_res = false;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <?php include("link.php")?>
    <style>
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

    .main {
        margin-left: 250px;
        padding: 20px;
    }

    .card-box {
        padding: 20px;
        border-radius: 8px;
        color: white;
        margin-bottom: 20px;
    }

    .sidebar a:hover {
        background: #495057;
    }

    .bg-blue {
        background: #007bff;
    }

    .bg-green {
        background: #28a745;
    }

    .bg-yellow {
        background: #ffc107;
        color: black;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4>
            <img src="images/banner.png" alt="" width:30; height:30;>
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
        <a href="login.php">Logout</a>
    </div>
    <div class="main">
        <h3>Welcome Admin Dashboard</h3>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card-box bg-blue">
                    <h5>Total Products</h5>
                    <h2><?php echo $productCount; ?></h2>
                    <a href="a_manage_product.php" class="btn btn-light btn-sm">Manage</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box bg-green">
                    <h5>Total Orders</h5>
                    <h2><?php echo $orderCount; ?></h2>
                    <a href="a_manage_orders.php" class="btn btn-light btn-sm">View Orders</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-box bg-yellow">
                    <h5>Total Feedback</h5>
                    <h2><?php echo $feedbackCount; ?></h2>
                    <a href="a_view_feedback.php" class="btn btn-light btn-sm">View Feedback</a>
                </div>
            </div>
        </div>
        <h4 class="mt-4">Recent Activity</h4>
        <!-- NEW: Recent Orders List -->
        <div class="recent-activity">
            <?php if($recent_res && mysqli_num_rows($recent_res) > 0): ?>
            <table class="recent-table table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>Order ID</th>
                        <th>User</th>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Shipping</th>
                        <th>Contact</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = mysqli_fetch_assoc($recent_res)): ?>
                    <tr>
                        <td>
                            <?php 
                                // format date nicely
                                $dt = $r['order_date'];
                                $readable = $dt ? date("d M Y, h:i A", strtotime($dt)) : 'N/A';
                                echo htmlspecialchars($readable);
                            ?>
                            <div class="small-muted"><?php echo htmlspecialchars($r['order_date']); // raw datetime ?>
                            </div>
                        </td>
                        <td><?php echo (int)$r['o_id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($r['uname'] ?: 'Guest'); ?>
                            <div class="small-muted"><?php echo htmlspecialchars($r['email'] ?: ''); ?></div>
                        </td>
                        <td><?php echo htmlspecialchars($r['pname']); ?></td>
                        <td>₹<?php echo number_format((int)$r['final_price']); ?></td>
                        <td><?php echo htmlspecialchars(substr($r['shipping_order'],0,50)); if(strlen($r['shipping_order'])>50) echo '...'; ?>
                        </td>
                        <td><?php echo htmlspecialchars($r['alt_mobile']); ?></td>
                        <td><?php echo htmlspecialchars($r['status']); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>

            <div style="margin-top:8px;">
                <a href="a_manage_orders.php" class="btn btn-sm btn-primary">View All Orders</a>
            </div>

            <?php else: ?>
            <p>No recent orders found.</p>
            <?php endif; ?>
        </div>
    </div>
    <?php include("script.php")?>
</body>

</html>