<?php
session_start();
include("config.php");

$uid = $_SESSION["sid"] ?? null;  
if(!$uid){
    echo "<h3>Please login to view your wishlist!</h3>";
    exit;
}

// Remove item
if(isset($_GET['remove'])){
    $wid = intval($_GET['remove']);
    mysqli_query($link, "DELETE FROM wishlist WHERE wid='$wid' AND uid='$uid'");
    header("Location: wishlist.php");
    exit;
}

// Fetch items
$sql = "SELECT w.wid, p.pname, p.saleprice AS price, p.image 
        FROM wishlist w 
        INNER JOIN tblproducts p ON w.pid = p.pid 
        WHERE w.uid='$uid'";
$res = mysqli_query($link, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Wishlist</title>
    <?php include("link.php")?>
</head>
<body>
    <?php include("u_header.php")?>
<div class="container mt-5">
    <h2 class="text-center mb-4">Your Wishlist</h2>
    <table class="table table-bordered text-center align-middle">
        <thead class="table-dark">
            <tr>
                <th>Image</th>
                <th>Product Name</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(mysqli_num_rows($res) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($res)): ?>
                    <tr>
                        <td><img src="images/<?= $row['image'] ?>" width="80"></td>
                        <td><?= $row['pname'] ?></td>
                        <td>₹<?= $row['price'] ?></td>
                        <td>
                            <a href="wishlist.php?remove=<?= $row['wid'] ?>" class="btn btn-danger btn-sm">Remove</a>
                            <a href="user_dashboard.php" class="btn btn-primary px-4"> Return to Home</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="4">Your wishlist is empty!</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include("u_footer.php")?>
<?php include("script.php")?>
</body>
</html>
