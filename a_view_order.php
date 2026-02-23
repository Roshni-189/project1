<?php
// a_view_order.php
session_start();
include("config.php");

// Basic check
if (!isset($_GET['o_id'])) {
    die("Order ID missing.");
}

$oid = intval($_GET['o_id']);

// Fetch order + user
$sql = "SELECT o.*, u.uname
        FROM tbl_order o
        LEFT JOIN tbl_user u ON o.uid = u.uid
        WHERE o.o_id = $oid
        LIMIT 1";
$res = mysqli_query($link, $sql);
if (!$res || mysqli_num_rows($res) == 0) {
    die("Order not found.");
}
$order = mysqli_fetch_assoc($res);

// Prepare product lines
$product_lines = [];
if (!empty($order['pname'])) {
    // normalize newlines
    $raw = str_replace(["\r\n","\r"], "\n", $order['pname']);
    $lines = explode("\n", $raw);
    foreach ($lines as $ln) {
        $ln = trim($ln);
        if ($ln === "") continue;

        if (strpos($ln, '=>') !== false) {
            list($desc, $amount) = explode('=>', $ln, 2);
            $desc = trim($desc);
            $amount = trim($amount);
        } else {
            // fallback: try to capture trailing currency
            if (preg_match('/(.*)(₹\s*[0-9.,]+)\s*$/u', $ln, $m)) {
                $desc = trim($m[1]);
                $amount = trim($m[2]);
            } else {
                $desc = $ln;
                $amount = "";
            }
        }

        $product_lines[] = ['desc' => $desc, 'amount' => $amount];
    }
}

// helper to escape output
function e($v){ return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Order #<?= e($order['o_id']) ?></title>
    <?php include("link.php"); /* keep your CSS/Bootstrap includes */ ?>
    <style>
    body { background:#f4f6f9; }
    .card { background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
    table { width:100%; border-collapse:collapse; margin-top:12px; }
    th, td { border:1px solid #e9ecef; padding:8px; text-align:left; vertical-align:top; }
    th { background:#f8f9fa; }
    </style>
</head>
<body>
    <div class="container mt-4">
        <a href="a_manage_orders.php" class="btn btn-secondary mb-3">← Back to Orders</a>

        <div class="card">
            <h4>Order Details - #<?= e($order['o_id']) ?></h4>
            <p><strong>Customer:</strong> <?= e($order['uname'] ?: '-') ?></p>
            <p><strong>Shipping:</strong> <?= nl2br(e($order['shipping_order'] ?: '-')) ?></p>
            <p><strong>Alt Mobile:</strong> <?= e($order['alt_mobile'] ?: '-') ?></p>
            <p><strong>Order Date:</strong> <?= e(date("d-m-Y H:i", strtotime($order['order_date']))) ?></p>
            <p><strong>Delivery Date:</strong> <?= e(date("d-m-Y H:i", strtotime($order['delivery_date']))) ?></p>
            <p><strong>Status:</strong> <?= e($order['status']) ?></p>

            <h5 class="mt-3">Products</h5>
            <?php if(count($product_lines) > 0): ?>
            <table>
                <thead>
                    <tr><th>#</th><th>Product / Details</th><th style="text-align:right;">Amount</th></tr>
                </thead>
                <tbody>
                    <?php $i=1; foreach($product_lines as $pl): ?>
                        <tr>
                            <td><?= $i ?></td>
                            <td><?= nl2br(e($pl['desc'])) ?></td>
                            <td style="text-align:right;"><?= $pl['amount'] !== "" ? e($pl['amount']) : '-' ?></td>
                        </tr>
                    <?php $i++; endforeach; ?>
                    <tr>
                        <td colspan="2" style="text-align:right;"><strong>Grand Total</strong></td>
                        <td style="text-align:right;"><strong>₹<?= number_format($order['final_price'], 2) ?></strong></td>
                    </tr>
                </tbody>
            </table>
            <?php else: ?>
                <p>No product details available.</p>
            <?php endif; ?>

            <h5 class="mt-3">Payment</h5>
            <p><strong>Method:</strong> <?= e($order['payment_card'] ?: '-') ?></p>

            <div class="mt-3">
                <a href="a_manage_orders.php" class="btn btn-secondary">Close</a>
            </div>
        </div>
    </div>
</body>
</html>
