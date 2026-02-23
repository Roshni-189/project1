<?php
session_start();
include("config.php");

// Ensure cart exists
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// If cart empty then redirect back
if (empty($_SESSION['cart'])) {
    header("Location: u_cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Checkout</title>
    <?php include("link.php")?>
    <style>
    body {
        background: #fdeaea;
    }

    .checkout-box {
        background: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    </style>
</head>

<body>
    <?php include("u_header.php")?>
    <div class="container mt-4">
        <h2 class="text-center mb-4">Checkout</h2>
        <div class="row justify-content-center">
            <div class="col-md-8 checkout-box">
                <!-- Cart Summary -->
                <h5>Cart Summary</h5>
                <hr>
                <?php
                    $grandTotal = 0;
                    foreach ($_SESSION['cart'] as $item):
                        $price = isset($item['price']) ? floatval($item['price']) : 0;
                        $qty = isset($item['qty']) ? intval($item['qty']) : 1;
                        $total = $price * $qty;
                        $grandTotal += $total;
                ?>
                <div class="card mb-2 p-2">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <?php if(!empty($item['image'])): ?>
                            <img src="images/<?= htmlspecialchars($item['image']) ?>" width="70" alt="">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <b><?= htmlspecialchars($item['pname']) ?></b><br>
                            Price: ₹<?= number_format($price, 2) ?><br>
                            Quantity: <?= intval($qty) ?><br>
                            Total: ₹<?= number_format($total, 2) ?>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
                <h4 class="mt-3">Total Price: ₹<?= number_format($grandTotal, 2) ?></h4>

                <h4 class="mt-4">Shipping Details</h4>
                <form method="post" action="u_place_order.php">
                    <div class="mb-2">
                        <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="address" class="form-control" placeholder="Address" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="city" class="form-control" placeholder="City" required>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="pincode" class="form-control" placeholder="Pincode" required>
                    </div>

                    <h4 class="mt-3">Payment Details</h4>
                    <div class="mb-2">
                        <select name="payment" class="form-select mb-3" required>
                            <option value="COD">Cash on Delivery</option>
                            <option value="Card">Debit/Credit Card</option>
                            <option value="UPI">UPI</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <input type="text" name="alt_mobile" class="form-control" placeholder="Alternative Mobile">
                    </div>


                    <div class="d-flex justify-content-between">
                        <button type="submit" name="placeorder" class="btn btn-success">Place Order</button>
                        <a href="u_cart.php" class="btn btn-secondary">Back to Cart</a>
                        <a href="user_dashboard.php" class="btn btn-primary">Return to Home</a>
                    </div>

                </form>
            </div>
        </div>
    </div>
    <?php include("u_footer.php")?>
    <?php include("script.php")?>
</body>

</html>