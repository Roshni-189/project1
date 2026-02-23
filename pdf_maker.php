<?php
require 'config.php'; 
include_once('TCPDF-main/tcpdf.php');

// Get Order ID safely
$ORDER_ID = isset($_GET['o_id']) ? intval($_GET['o_id']) : 0;

if ($ORDER_ID <= 0) {
    die("Invalid Order ID!");
}

// Fetch Order Details with user name
$order_query = "SELECT o.o_id, o.uid, o.pname, o.shipping_order, o.final_price, o.alt_mobile, o.status, o.payment_card, o.order_date, o.delivery_date, u.uname
                FROM tbl_order o
                LEFT JOIN tbl_user u ON u.uid = o.uid
                WHERE o.o_id = $ORDER_ID";
$order_result = mysqli_query($link, $order_query);

if (!$order_result) {
    die("SQL Error: " . mysqli_error($link));
}

if (mysqli_num_rows($order_result) == 0) {
    die("Order not found in database!");
}

$order_data = mysqli_fetch_assoc($order_result);

// sanitize & prepare values
$pname_raw = !empty($order_data['pname']) ? $order_data['pname'] : '-';
$alt_mobile = !empty($order_data['alt_mobile']) ? htmlspecialchars($order_data['alt_mobile'], ENT_QUOTES, 'UTF-8') : '-';
$shipping_order = !empty($order_data['shipping_order']) ? htmlspecialchars($order_data['shipping_order'], ENT_QUOTES, 'UTF-8') : '-';
$payment_card = !empty($order_data['payment_card']) ? htmlspecialchars($order_data['payment_card'], ENT_QUOTES, 'UTF-8') : '-';
$customer_name = !empty($order_data['uname']) ? htmlspecialchars($order_data['uname'], ENT_QUOTES, 'UTF-8') : '-';
$final_price = number_format($order_data['final_price'], 2);

// Create PDF
$pdf = new TCPDF('P', PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetFont('dejavusans', '', 12);
$pdf->SetHeaderData('', '', PDF_HEADER_TITLE, PDF_HEADER_STRING);
$pdf->setHeaderFont([PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN]);
$pdf->setFooterFont([PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA]);
$pdf->SetDefaultMonospacedFont('helvetica');
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);
$pdf->SetMargins(PDF_MARGIN_LEFT, 5, PDF_MARGIN_RIGHT);
$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);
$pdf->SetAutoPageBreak(TRUE, 10);
$pdf->AddPage();

// Build PDF Content
// We will break product lines into rows using explode on newline (we stored them that way)
$product_lines = explode("\n", $pname_raw);
$prod_html = "";
foreach($product_lines as $pl){
    $pl = trim($pl);
    if($pl === "") continue;
    // escape
    $prod_html .= "<tr><td style=\"padding:6px; border-bottom:1px solid #eee;\">".htmlspecialchars($pl, ENT_QUOTES, 'UTF-8')."</td></tr>";
}

$content = '
<style>
body{ font-size:12px; line-height:18px; font-family:"dejavusans", Helvetica, Arial, sans-serif; color:#000; }
.table { width:100%; border-collapse: collapse; margin-top:10px; }
.title { text-align:center; font-weight:700; font-size:16px; }
.small { font-size:11px; color:#555; }
</style>
<table>
<tr><td class="title">ONLINE STATIONERY SHOP</td></tr>
<tr><td class="small" style="text-align:center;">Contact: +91 97583 74392 | Website: www.onlinestationeryshop.com</td></tr>
</table>

<br>
<table cellpadding="4" cellspacing="0" style="width:100%; border:1px solid #ddd;">
<tr><td><b>Customer Name:</b> '. $customer_name .'</td>
<td align="right"><b>Order No. :</b> '. $order_data['o_id'] .'</td></tr>
<tr><td><b>Shipping Address:</b> '. $shipping_order .'</td>
<td align="right"><b>Order Date:</b> '. date("d-m-Y H:i", strtotime($order_data['order_date'])) .'</td></tr>
<tr><td><b>Alt. Mobile:</b> '. $alt_mobile .'</td>
<td align="right"><b>Delivery Date:</b> '. date("d-m-Y", strtotime($order_data['delivery_date'])) .'</td></tr>
</table>

<br>
<table cellpadding="4" cellspacing="0" style="width:100%; border:1px solid #ddd;">
<tr style="background:#f2f2f2; font-weight:bold;">
<td>PRODUCT / DETAILS</td>
</tr>
' . $prod_html . '
<tr><td style="padding-top:10px;">&nbsp;</td></tr>
<tr><td style="text-align:right; font-weight:bold;">GRAND TOTAL: ₹' . $final_price . '</td></tr>
<tr><td style="text-align:right; font-weight:bold;">PAYMENT MODE: ' . $payment_card . '</td></tr>
</table>

<br><br>
<table style="width:100%;"><tr><td style="text-align:center;"><b>THANK YOU! VISIT AGAIN</b></td></tr></table>
';

$pdf->writeHTML($content);

// Output PDF for download
$datetime = date('dmY_His');
$file_name = "ORDER_".$order_data['o_id']."_".$datetime.".pdf";
$pdf->Output($file_name, 'D');