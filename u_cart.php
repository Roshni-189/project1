<?php
// u_cart.php (simple & readable version)
session_start();
include("config.php");

// Ensure cart always exists and is an array
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// ----------------- Add product to cart -----------------
if (isset($_GET['add'])) {
    $pid = intval($_GET['add']);

    // fetch product from DB (one row)
    $sql = "SELECT pid, pname, price, image FROM tblproducts WHERE pid = $pid LIMIT 1";
    $res = mysqli_query($link, $sql);
    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);

        // prepare item array
        $item = [
            'pid'   => intval($row['pid']),
            'pname' => $row['pname'],
            'price' => floatval($row['price']),
            'qty'   => 1,
            'image' => $row['image']
        ];

        // check if product already in cart (by pid)
        $exists = false;
        for ($i = 0; $i < count($_SESSION['cart']); $i++) {
            if (isset($_SESSION['cart'][$i]['pid']) && intval($_SESSION['cart'][$i]['pid']) === $item['pid']) {
                // increment quantity
                $_SESSION['cart'][$i]['qty'] = intval($_SESSION['cart'][$i]['qty']) + 1;
                $exists = true;
                break;
            }
        }

        // if not exists, push into cart
        if (!$exists) {
            $_SESSION['cart'][] = $item;
        }
    }

    // redirect back to cart (GET)
    header("Location: u_cart.php");
    exit;
}

// ----------------- Remove product from cart -----------------
if (isset($_GET['remove'])) {
    $pid = intval($_GET['remove']);
    // find and unset item by pid
    $newCart = [];
    foreach ($_SESSION['cart'] as $cartItem) {
        if (!isset($cartItem['pid']) || intval($cartItem['pid']) !== $pid) {
            $newCart[] = $cartItem; // keep
        }
    }
    // reassign reindexed cart
    $_SESSION['cart'] = $newCart;

    header("Location: u_cart.php");
    exit;
}

// ----------------- Update quantities -----------------
if (isset($_POST['update'])) {
    // expected POST: qty[pid] => newQty
    if (!empty($_POST['qty']) && is_array($_POST['qty'])) {
        // build a map of new quantities
        $qtyMap = [];
        foreach ($_POST['qty'] as $pidKey => $val) {
            $pidKey = intval($pidKey);
            $qtyMap[$pidKey] = max(1, intval($val)); // minimum 1
        }

        // update session cart based on map
        for ($i = 0; $i < count($_SESSION['cart']); $i++) {
            $itemPid = isset($_SESSION['cart'][$i]['pid']) ? intval($_SESSION['cart'][$i]['pid']) : 0;
            if ($itemPid && isset($qtyMap[$itemPid])) {
                $_SESSION['cart'][$i]['qty'] = $qtyMap[$itemPid];
            }
        }
    }

    header("Location: u_cart.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>My Cart</title>
    <?php include("link.php"); ?>
    <style>
        .logo-img { height:60px; object-fit:contain; }
        .card { background:#fff; padding:15px; border-radius:6px; }
    </style>
</head>
<body class="bg-light">
    <?php include("u_header.php"); ?>

    <div class="container mt-4">
        <h2 class="mb-3">🛒 My Cart</h2>

        <?php if (empty($_SESSION['cart'])): ?>
            <div class="alert alert-info">Cart is empty! <a href="user_dashboard.php">Shop Now</a></div>
        <?php else: ?>
            <form method="post" action="u_cart.php">
                <table class="table table-bordered bg-white">
                    <thead class="table-dark">
                        <tr>
                            <th>Image</th>
                            <th>Product</th>
                            <th>Price</th>
                            <th width="120">Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $grandTotal = 0.0;
                        foreach ($_SESSION['cart'] as $item):
                            $price = isset($item['price']) ? floatval($item['price']) : 0;
                            $qty = isset($item['qty']) ? intval($item['qty']) : 1;
                            $lineTotal = $price * $qty;
                            $grandTotal += $lineTotal;
                        ?>
                        <tr>
                            <td>
                                <?php if (!empty($item['image'])): ?>
                                    <img src="images/<?= htmlspecialchars($item['image']) ?>" width="100" alt="">
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($item['pname']) ?></td>
                            <td>₹<?= number_format($price, 2) ?></td>
                            <td>
                                <input type="number" name="qty[<?= intval($item['pid']) ?>]" value="<?= intval($qty) ?>" min="1" class="form-control">
                            </td>
                            <td>₹<?= number_format($lineTotal, 2) ?></td>
                            <td>
                                <a href="u_cart.php?remove=<?= intval($item['pid']) ?>" class="btn btn-sm btn-danger">Remove</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                        <tr>
                            <td colspan="4" class="text-center" style="color:red"><b>Grand Total:</b></td>
                            <td colspan="2" style="color:red"><b>₹<?= number_format($grandTotal, 2) ?></b></td>
                        </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between">
                    <button type="submit" name="update" class="btn btn-primary">Update Cart</button>
                    <a href="u_checkout.php" class="btn btn-success">Proceed to Checkout</a>
                    <a href="user_dashboard.php" class="btn btn-secondary">Return to Home</a>
                </div>
            </form>
        <?php endif; ?>
    </div>

    <?php include("u_footer.php"); ?>
    <?php include("script.php"); ?>
</body>
</html>
