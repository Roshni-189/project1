<?php
$current_page = basename($_SERVER['PHP_SELF']); // current file name

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
    .logo-img {
        height: 60px;
        width: auto;
        object-fit: contain;
    }

    .search-bar .form-select,
    .search-bar .form-control,
    .search-bar .btn {
        height: 38px;
        font-size: 14px;
        border-radius: 0;
    }

    .search-bar .btn {
        padding: 0 12px;
    }

    /* ✅ Fix for invisible text */
    .search-bar .form-select {
        background-color: #fff;
        color: #000;
    }

    .search-bar .form-select option {
        color: #000;
    }
    </style>

</head>

<body>
    <header class="bg-dark text-white p-2 d-flex justify-content-between align-items-center">
        <div class="logo">
            <img src="images/banner.png" alt="Logo" class="logo-img">
        </div>

        <!-- Location -->
        <div class="text-white mx-3">
            Deliver to <b>395003</b>
        </div>

        <!-- Search -->
        <form method="GET" action="user_dashboard.php" class="d-flex w-50 mx-2 search-bar">
            <select name="category" class="form-select me-2">
                <option value="all">All Categories</option>
                <?php foreach($categories as $cat): ?>
                <option value="<?= $cat['category_name'] ?>"><?= htmlspecialchars($cat['category_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="text" name="search" placeholder="Search Products..." class="form-control me-2">
            <button type="submit" class="btn btn-warning">🔍</button>
        </form>

        <!-- User links -->
        <div>
            <?php if($current_page == "guest_dashboard.php"){ ?>
            <!-- Guest buttons redirect to login -->
            <a href="login.php" class="btn btn-light btn-sm">Profile</a>
            <a href="login.php" class="btn btn-danger btn-sm">Wishlist</a>
            <a href="login.php" class="btn btn-warning btn-sm">Cart</a>
            <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
            <?php } else { ?>
            <!-- Normal active buttons for logged-in user -->
            <a href="u_profile.php" class="btn btn-light btn-sm">Profile</a>
            <a href="u_wishlist_add.php" class="btn btn-danger btn-sm">Wishlist</a>
            <a href="u_cart.php" class="btn btn-warning btn-sm">Cart</a>
            <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            <?php } ?>
        </div>
    </header>

    <!-- Navigation Menu -->
    <!-- <nav class="bg-secondary text-white p-2">
        <a href="user_dashboard.php" class="text-white mx-2">Home</a>
        <a href="category_products.php" class="text-white mx-2">Pencils</a>
        <a href="category_products.php" class="text-white mx-2">Bags</a>
        <a href="erasers.php" class="text-white mx-2">Erasers</a>
        <a href="stickynotes.php" class="text-white mx-2">Sticky Notes</a>
        <a href="books.php" class="text-white mx-2">Books</a>
    </nav> -->
</body>

</html>