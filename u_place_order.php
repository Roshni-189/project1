<?php
session_start();
include("config.php");

// Ensure user logged in
if(!isset($_SESSION['sid'])){
    header("Location: login.php");
    exit;
}

// Ensure cart exists and not empty
if(!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || empty($_SESSION['cart'])){
    header("Location: u_cart.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['placeorder'])) {

    // Get and sanitize inputs (basic)
    $uid = intval($_SESSION['sid']);
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $address = isset($_POST['address']) ? trim($_POST['address']) : '';
    $city = isset($_POST['city']) ? trim($_POST['city']) : '';
    $pincode = isset($_POST['pincode']) ? trim($_POST['pincode']) : '';
    $payment = isset($_POST['payment']) ? trim($_POST['payment']) : '';
    $alt_mobile = isset($_POST['alt_mobile']) ? trim($_POST['alt_mobile']) : '';
    $cardno = isset($_POST['cardno']) ? trim($_POST['cardno']) : '';

    // Basic required checks
    if($address === '' || $city === '' || $pincode === '' || $payment === ''){
        die("Please fill all required fields.");
    }

    // Fetch actual user name from DB (optional, for records)
    $userName = '-';
    $uRes = mysqli_query($link, "SELECT uname FROM tbl_user WHERE uid = " . intval($uid) . " LIMIT 1");
    if($uRes && $uRow = mysqli_fetch_assoc($uRes)){
        $userName = $uRow['uname'];
    }

    // Calculate final price and collect product lines
    $grandTotal = 0.0;
    $productLines = []; // lines like: "ProductName x2 (Sale: ₹..., Reg: ₹...) => ₹xx.xx"
    foreach($_SESSION['cart'] as $item){
        $pid = isset($item['pid']) ? intval($item['pid']) : 0;
        $qty = isset($item['qty']) ? intval($item['qty']) : 1;

        // fetch product info
        $prodRes = mysqli_query($link, "SELECT pname, price AS regular_price, saleprice FROM tblproducts WHERE pid = " . $pid . " LIMIT 1");
        if($prodRes && $prow = mysqli_fetch_assoc($prodRes)){
            $pname = $prow['pname'];
            $regular = floatval($prow['regular_price']);
            $sale = floatval($prow['saleprice']);

            // choose price
            $unitPrice = ($sale > 0) ? $sale : $regular;
            $lineTotal = $unitPrice * $qty;
            $grandTotal += $lineTotal;

            // Build line (note: include a space between name and x)
            $line = $pname . " x" . $qty . " (Sale: ₹" . number_format($sale,2) . ", Reg: ₹" . number_format($regular,2) . ") => ₹" . number_format($lineTotal,2);
            $productLines[] = $line;
        } else {
            // fallback
            $fallbackName = isset($item['pname']) ? $item['pname'] : "Product-" . $pid;
            $unitPrice = isset($item['price']) ? floatval($item['price']) : 0;
            $lineTotal = $unitPrice * $qty;
            $grandTotal += $lineTotal;
            $line = $fallbackName . " x" . $qty . " (Price: ₹" . number_format($unitPrice,2) . ") => ₹" . number_format($lineTotal,2);
            $productLines[] = $line;
        }
    }

    // join lines with newline
    $productsString = implode("\n", $productLines);

    // shipping string and delivery date
    $shipping_order = $address . ", " . $city . " - " . $pincode;
    $delivery_date = date("Y-m-d H:i:s", strtotime("+7 days"));

    // status logic
    $today = date("Y-m-d");
    $delivery_day = date("Y-m-d", strtotime($delivery_date));
    if ($today < $delivery_day) {
        $status = "Pending";
    } elseif ($today == $delivery_day) {
        $status = "In Transit";
    } else {
        $status = "Delivered";
    }

    // Escape strings for direct INSERT
    $pname_esc = mysqli_real_escape_string($link, $productsString);
    $shipping_esc = mysqli_real_escape_string($link, $shipping_order);
    $alt_mobile_esc = mysqli_real_escape_string($link, $alt_mobile);
    $status_esc = mysqli_real_escape_string($link, $status);
    $payment_esc = mysqli_real_escape_string($link, $payment);
    $delivery_date_esc = mysqli_real_escape_string($link, $delivery_date);

    // final price numeric (store as integer or decimal depending on DB column)
    $final_price_val = floatval($grandTotal);

    // Build INSERT query (simple PHP style)
    $insert_sql = "INSERT INTO tbl_order (uid, pname, shipping_order, final_price, alt_mobile, status, payment_card, order_date, delivery_date) VALUES (" .
        intval($uid) . ", '" . $pname_esc . "', '" . $shipping_esc . "', " . $final_price_val . ", '" . $alt_mobile_esc . "', '" . $status_esc . "', '" . $payment_esc . "', NOW(), '" . $delivery_date_esc . "')";

    $insRes = mysqli_query($link, $insert_sql);

    if($insRes){
        $order_id = mysqli_insert_id($link);

        // Clear cart only after successful insert
        unset($_SESSION['cart']);

        // redirect
        header("Location: u_order_details.php?o_id=" . intval($order_id));
        exit;
    } else {
        // show DB error (for dev)
        echo "Database error: " . htmlspecialchars(mysqli_error($link));
        exit;
    }

} else {
    // Not a POST request
    header("Location: u_checkout.php");
    exit;
}
?>