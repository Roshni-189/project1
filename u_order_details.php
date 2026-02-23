<?php
session_start();
include("config.php");

// Check order id
if (!isset($_GET['o_id'])) {
    die("Order ID Missing!");
}

$oid = intval($_GET['o_id']);

// Fetch order details with user
$sql = "SELECT o.*, u.uname 
        FROM tbl_order o 
        LEFT JOIN tbl_user u ON o.uid=u.uid 
        WHERE o.o_id=$oid
        LIMIT 1";
$res = mysqli_query($link, $sql);

if (!$res || mysqli_num_rows($res) == 0) {
    die("Order Not Found!");
}

$order = mysqli_fetch_assoc($res);

// Prepare product lines for display
// We expect pname contains newline separated lines (each line: "Pname xQty (Sale: ₹..., Reg: ₹...) => ₹xx.xx")
$product_lines = [];
if (!empty($order['pname'])) {
    // Normalize newlines and split
    $raw = str_replace(["\r\n","\r"], "\n", $order['pname']);
    $lines = explode("\n", $raw);
    foreach ($lines as $ln) {
        $ln = trim($ln);
        if ($ln === "") continue;

        // Try to split into description and amount if "=>" exists
        if (strpos($ln, '=>') !== false) {
            list($desc, $amount) = explode('=>', $ln, 2);
            $desc = trim($desc);
            $amount = trim($amount);
        } else {
            // fallback: whole line as desc, no separate amount
            $desc = $ln;
            $amount = '';
        }

        $product_lines[] = [
            'desc' => $desc,
            'amount' => $amount
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Order Details</title>
    <?php include("link.php")?>
    <style>
    body {
        background: #f4f6f9;
    }

    .order-card {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        transition: 0.3s ease-in-out;
    }

    .order-card:hover {
        transform: scale(1.01);
    }

    .order-card h4 {
        color: #2c3e50;
        font-weight: 600;
    }

    .order-detail p {
        font-size: 15px;
        margin: 6px 0;
    }

    .thank-msg {
        color: #28a745;
        font-weight: 500;
        font-size: 16px;
    }

    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 12px;
    }

    .product-table th,
    .product-table td {
        border: 1px solid #e9ecef;
        padding: 8px 10px;
        text-align: left;
    }

    .product-table th {
        background: #f8f9fa;
    }
    </style>
</head>

<body>
    <?php include("u_header.php")?>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="order-card">
                    <h4 class="text-center mb-3"> Order Details</h4>
                    <hr>

                    <div class="order-detail">
                        <p><b>Order ID:</b> <?= htmlspecialchars($order['o_id']) ?></p>
                        <p><b>Customer Name:</b> <?= htmlspecialchars($order['uname'] ?: '-') ?></p>
                        <p><b>Shipping Address:</b> <?= nl2br(htmlspecialchars($order['shipping_order'] ?: '-')) ?></p>
                        <p><b>Final Price:</b> <span
                                class="text-success fw-bold">₹<?= number_format($order['final_price'], 2) ?></span></p>
                        <p><b>Alternative Mobile:</b> <?= htmlspecialchars($order['alt_mobile'] ?: '-') ?></p>
                        <p><b>Order Date:</b>
                            <?= htmlspecialchars(date("d-m-Y H:i", strtotime($order['order_date']))) ?></p>
                        <p><b>Delivery Date:</b>
                            <?= htmlspecialchars(date("d-m-Y H:i", strtotime($order['delivery_date']))) ?></p>
                        <p><b>Status:</b>
                            <span class="badge 
                                <?php 
                                    $st = $order['status'];
                                    if($st=='Pending') echo 'bg-warning text-dark'; 
                                    elseif($st=='Completed' || $st=='Delivered') echo 'bg-success'; 
                                    elseif($st=='In Transit') echo 'bg-info text-dark';
                                    else echo 'bg-secondary'; 
                                ?>">
                                <?= htmlspecialchars($st) ?>
                            </span>
                        </p>

                        <!-- Products Table -->
                        <h5 class="mt-3">Products</h5>
                        <?php if(count($product_lines) > 0): ?>
                        <table class="product-table">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Product / Details</th>
                                    <th style="text-align:right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    $i = 1;
                                    foreach($product_lines as $pl): 
                                        $amt = trim($pl['amount']);
                                ?>
                                <tr>
                                    <td><?= $i ?></td>
                                    <td><?= nl2br(htmlspecialchars($pl['desc'])) ?></td>
                                    <td style="text-align:right;"><?= $amt !== '' ? htmlspecialchars($amt) : '-' ?></td>
                                </tr>
                                <?php 
                                    $i++;
                                    endforeach; 
                                ?>
                                <tr>
                                    <td colspan="2" style="text-align:right; font-weight:bold;">Grand Total</td>
                                    <td style="text-align:right; font-weight:bold;">
                                        ₹<?= number_format($order['final_price'], 2) ?></td>
                                </tr>
                            </tbody>
                        </table>
                        <?php else: ?>
                        <p class="text-muted">No product lines available.</p>
                        <?php endif; ?>

                        <h5 class="mt-4"> Payment Details</h5>
                        <p><b>Payment Method:</b> <?= htmlspecialchars($order['payment_card'] ?: '-') ?></p>

                        <p class="thank-msg mt-3 text-center"> Thank you for your order!</p>

                        <div class="text-center mt-4">
                            <a href="pdf_maker.php?o_id=<?= htmlspecialchars($order['o_id']) ?>" class="btn btn-danger">
                                <i class="fa fa-download"></i> Download PDF
                            </a>
                            <a href="user_dashboard.php" class="btn btn-primary px-4"> Return to Home</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <?php include("u_footer.php")?>
    <?php include("script.php")?>
</body>

</html>