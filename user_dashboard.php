<?php 
session_start();
include("config.php");

if(!isset($_SESSION["sid"]) || $_SESSION["sid"] == null){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Stationery Shop</title>
    <?php include("link.php")?>
    <style>
    /* ---------------------- Product Grid ---------------------- */
    .product-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 10px;
        text-align: center;
        background: #fff;
        transition: transform 0.2s;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .product-card:hover {
        transform: scale(1.03);
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.15);
    }

    /* Grid image size */
    .product-card img {
        max-height: 400px;
        /* size moti karva mate value vadhaavi */
        object-fit: contain;
        margin-bottom: 10px;
        width: 100%;
        /* image container ni width fill kare */
    }

    .product-card h6 {
        font-size: 14px;
        min-height: 40px;
    }

    .product-card .price {
        color: green;
        font-weight: bold;
        margin: 5px 0;
    }

    .product-card .btn {
        margin-top: auto;
    }

    /* ---------------------- Product Detail View ---------------------- */
    .detail-img {
        max-height: 400px;
        /* image detail view ma moti */
        width: 100%;
        object-fit: contain;
    }
    </style>
</head>

<body class="bg-light">
    <?php include("u_header.php")?>

    <div class="container mt-4">
        <div class="row">
            <!-- Left side: Product grid -->
            <div class="col-md-8">
                <h4>Products</h4>
                <div class="row">
                    <?php
                    // ✅ Get filter values
                    $search   = isset($_GET['search']) ? $link->real_escape_string($_GET['search']) : "";
                    $category = isset($_GET['category']) ? intval($_GET['category']) : 0;

                    // ✅ Build query
                    $sql = "SELECT p.* FROM tblproducts p WHERE 1";
                    if ($search != "") {
                        $sql .= " AND p.pname LIKE '%$search%'";
                    }
                    if ($category > 0) {
                        $sql .= " AND p.c_id = $category";
                    }

                    $result = $link->query($sql);

                    if($result && $result->num_rows > 0){
                        while($row = $result->fetch_assoc()){
                            echo "<div class='col-md-3 mb-4'>";
                            echo "<div class='product-card'>";
                            echo "<a href='?pid=".$row['pid']."&category=$category'>
                                    <img src='images/".$row['image']."' class='img-fluid' alt='".$row['pname']."'>
                                  </a>";
                            echo "<h6>".$row['pname']."</h6>";
                            echo "<p class='price'>₹".$row['price']."</p>";
                            echo "<a href='?pid=".$row['pid']."&category=$category' class='btn btn-sm btn-primary w-100'>View Details</a>";
                            echo "</div>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='text-danger'>No products found.</p>";
                    }
                ?>
                </div>
            </div>

            <!-- Right side: Product details + Feedback -->
            <div class="col-md-4">
                <?php
            if(isset($_GET['pid'])){
                $pid = intval($_GET['pid']);
                $sql2 = "SELECT * FROM tblproducts WHERE pid=$pid";
                $res2 = $link->query($sql2);

                if($res2 && $row2 = $res2->fetch_assoc()){
                    echo "<div class='card p-3'>";
                    echo "<img src='images/".$row2['image']."' class='img-fluid mb-2 detail-img' alt='".$row2['pname']."'>";
                    echo "<h5>".$row2['pname']."</h5>";
                    echo "<p><b>Price:</b> ₹".$row2['price']."</p>";
                    echo "<p><b>Quantity:</b> ".$row2['qty']."</p>";
                    echo "<p>".$row2['description']."</p>";
                    echo "<a href='u_cart.php?add=".$row2['pid']."' class='btn btn-success btn-sm'>Add to Cart</a> ";
                    echo "<a href='u_wishlist_add.php?pid=".$row2['pid']."' class='btn btn-danger btn-sm'> Wishlist</a>";
                    echo "</div>";

                    // Feedback form
                    echo "<div class='card mt-3 p-3'>";
                    echo "<h6>Give Feedback</h6>";
                    echo "<form method='POST' action='u_feedback.php'>";
                    echo "<input type='hidden' name='pid' value='".$row2['pid']."'>";
                    echo "<textarea name='feedback_text' class='form-control mb-2' placeholder='Write your feedback...' required></textarea>";
                    echo "<select name='rating' class='form-select mb-2' required>
                            <option value=''>Select Rating</option>
                            <option value='1'>⭐</option>
                            <option value='2'>⭐⭐</option>
                            <option value='3'>⭐⭐⭐</option>
                            <option value='4'>⭐⭐⭐⭐</option>
                            <option value='5'>⭐⭐⭐⭐⭐</option>
                          </select>";
                    echo "<button type='submit' name='submit_feedback' class='btn btn-primary btn-sm'>Submit Feedback</button>";
                    echo "</form>";
                    echo "</div>";

                    // Show feedbacks
                    echo "<div class='mt-3'>";
                    echo "<h6>Customer Feedbacks</h6>";
                    $sql3 = "SELECT f.*, u.uname 
                            FROM tbl_feedback f 
                            JOIN tbl_user u ON f.uid=u.uid 
                            WHERE f.pid=$pid AND f.report_flag=0 
                            ORDER BY f.created_at DESC";
                    $res3 = $link->query($sql3);

                    if($res3 && $res3->num_rows > 0){
                        while($fb = $res3->fetch_assoc()){
                            echo "<div class='border p-2 mb-2'>";
                            echo "<b>".$fb['uname']."</b> (".$fb['rating']."⭐)<br>";
                            echo "<p>".$fb['feedback']."</p>";
                            echo "<a href='u_report.php?fid=".$fb['fid']."&pid=".$pid."' class='btn btn-warning btn-sm'>Report</a>";
                            echo "</div>";
                        }
                    } else {
                        echo "<p class='text-muted'>No feedbacks yet.</p>";
                    }
                    echo "</div>";
                }
            }
            ?>
            </div>
        </div>
    </div>

    <?php include("u_footer.php")?>
</body>

</html>