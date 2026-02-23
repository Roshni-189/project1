<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("link.php")?>

    <style>
    .service-box {
        border: 1px solid #eee;
        padding: 20px;
        margin-bottom: 30px;
        /* percentage na badle pixel use karo */
        text-align: center;
        height: 100%;
        transition: 0.3s;
        background: #fff;
    }

    /* .service-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        } */
    .service-box img {
        width: 200px;
        height: 200px;
        object-fit: contain;
        margin-bottom: 15px;
        display: block;
        margin-left: auto;
        margin-right: auto;
    }

    .service-box h3 {
        font-size: 18px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .service-box p {
        font-size: 14px;
        color: #555;
    }
    </style>
</head>

<body>
    <!-- service -->
    <div class="service">
        <div class="container">
            <div class="row">
                <div class="col-md-8 offset-md-2">
                    <div class="title" style="text-align:center; margin-bottom:30px;">
                        <h2>Service <strong class="black">Process</strong></h2>
                        <span>Easy and effective way to get your product secure</span>
                    </div>
                </div>
            </div>
            <div class="row">

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser.jpg" alt="Easy Ordering" />
                        <h3>Easy Ordering</h3>
                        <p>Customers can browse and order stationery items online with just a few clicks.
                            User-friendly website interface with category-wise filtering
                            (notebooks, pens, office supplies, art materials).</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser1.jpg" alt="Wide Product Range" />
                        <h3>Wide Product Range</h3>
                        <p>We provide a wide collection of school, college, and office stationery —
                            pens, notebooks, files, calculators, markers, art & craft supplies,
                            and much more.</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser2.jpg" alt="Secure Packaging" />
                        <h3>Secure Packaging</h3>
                        <p>All stationery items are safely packed with protective material to avoid any
                            damage during delivery. Books, pens, and fragile items like geometry tools
                            are specially wrapped.</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser3.jpg" alt="Fast Delivery" />
                        <h3>Fast & Reliable Delivery</h3>
                        <p>We ensure quick doorstep delivery across the city. For bulk school/college/office
                            orders, we offer scheduled delivery service.</p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser4.jpg" alt="Payment Options" />
                        <h3>Multiple Payment Options</h3>
                        <p>We provide hassle-free checkout with UPI, Net Banking, Debit/Credit Cards,
                            and Cash on Delivery (COD) option for convenience. </p>
                    </div>
                </div>

                <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">
                    <div class="service-box">
                        <img src="icon/ser5.png" alt="Customer Support" />
                        <h3>Customer Support</h3>
                        <p>24/7 customer support for order tracking, returns, and queries.
                            Hassle-free returns/exchange for damaged or incorrect products.</p>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- end service -->
</body>

</html>