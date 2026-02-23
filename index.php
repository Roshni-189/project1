<?php
session_start(); 
include("config.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Index Page</title>
    <?php include("link.php")?>
</head>

<body>
    <?php include("header.php")?>
    <section class="slider_section">
        <div id="main_slider" class="carousel slide banner-main" data-ride="carousel">

            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img class="first-slide" src="images/banner_2.jpg" alt="First slide"
                        style="height: 500px; width: 100%;">
                    <div class="container">
                        <div class="carousel-caption relative">
                            <h1>Our <br> <strong class="black_bold">Latest </strong><br>
                                <strong class="yellow_bold">Product </strong>
                            </h1>
                            <p>It is a long established fact that a r <br>
                                eader will be distracted by the readable content of a page </p>
                            <a href="#">see more Products</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="second-slide" src="" alt="Second slide" style="height: 500px; width: 100%;">
                    <div class="container">
                        <div class="carousel-caption relative">
                            <h1>Our <br> <strong class="black_bold">Latest </strong><br>
                                <strong class="yellow_bold">Product </strong>
                            </h1>
                            <p>It is a long established fact that a r <br>
                                eader will be distracted by the readable content of a page </p>
                            <a href="#">see more Products</a>
                        </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <img class="third-slide" src="" alt="Third slide" style="height: 500px; width: 100%;">
                    <div class="container">
                        <div class="carousel-caption relative">
                            <h1>Our <br> <strong class="black_bold">Latest </strong><br>
                                <strong class="yellow_bold">Product </strong>
                            </h1>
                            <p>It is a long established fact that a r <br>
                                eader will be distracted by the readable content of a page </p>
                            <a href="#">see more Products</a>
                        </div>
                    </div>
                </div>

            </div>
            <a class="carousel-control-next" href="#main_slider" role="button" data-slide="prev">
                <i class='fa fa-angle-left'></i>
            </a>
            <a class="carousel-control-prev" href="#main_slider" role="button" data-slide="next">
                <i class='fa fa-angle-right'></i>
            </a>

        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <!-- <h1 class="text-center mt-0">This is index Page</h1> -->
                <h2 class="text-center mt-0">Welcome to Our Website!</h2>
            </div>
        </div>
        <?php include("choose.php")?>
        <?php include("service.php")?>

        <?php
            $sql = "SELECT * FROM tblproducts LIMIT 6";
            $result = $link->query($sql);
            ?>
        <div class="container my-5">
            <h2 class="text-center mb-4">Our Products</h2>
            <div class="row">
                <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
        ?>
                <div class="col-md-4">
                    <div class="card shadow-lg mb-4">
                        <img src="images/<?php echo $row['image']; ?>" class="card-img-top"
                            alt="<?php echo $row['pname']; ?>"
                            style="height:200px; object-fit:contain; background:#fff;"> <!-- 👈 contain use -->
                        <div class="card-body text-center">
                            <h5 class="card-title"><?php echo $row['pname']; ?></h5>
                            <p class="card-text"><?php echo $row['description']; ?></p>
                            <p class="text-muted"><del>₹<?php echo $row['price']; ?></del></p>
                            <p class="text-success"><strong>₹<?php echo $row['saleprice']; ?></strong></p>
                            <a href="#" class="btn btn-warning">Buy Now</a>
                        </div>
                    </div>
                </div>
                <?php
            }
        } else {
            echo "<p class='text-center'>No Products Available</p>";
        }
        $link->close();
        ?>
            </div>
        </div>
    </section>
    <?php include("footer.php")?>
    <?php include("script.php")?>
</body>

</html>