<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include("link.php")?>
    <style>
    .about_box img {
        width: 100%;
        height: 400px;
    }
    </style>
</head>

<body>
    <?php include("header.php")?>
    <div class="about">
        <div class="container">
            <div class="row">
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="about_box">
                        <img src="images/banner.png" class="img-fluid big-img" />
                    </div>
                </div>
                <div class="col-xl-6 col-lg-6 col-md-12 col-sm-12">
                    <div class="about_box">
                        <h3>Welcome To Our Shop</h3>
                        <p>Welcome to Our Shop, your one-stop destination for all stationery needs.
                            We believe that good stationery is more than just pens and papers—it inspires
                            creativity, builds productivity, and adds joy to everyday work. Our online
                            stationery shop was created with a simple vision: to make quality stationery
                            products easily accessible and affordable for students, professionals,
                            and businesses.</p>
                        <p>We offer a wide range of products including notebooks, pens, pencils, art supplies,
                            and office essentials, all at affordable prices without compromising on quality.
                            With our user-friendly website, you can shop for your favorite items anytime,
                            anywhere, and enjoy the convenience of fast and reliable doorstep delivery.
                            To ensure complete peace of mind, we also provide secure payment options such as
                            UPI, debit/credit cards, and cash on delivery.</p>
                    </div>
                </div>
            </div>
        </div>
        <?php include("choose.php")?>
        <?php include("service.php")?>
        <?php include("footer.php")?>
        <?php include("script.php")?>
</body>

</html>