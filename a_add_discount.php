<?php
include("config.php");

$msg = "";
if(isset($_POST['btnsave'])){
    $dname = $_POST['dname'];
    $dvalue = $_POST['dvalue'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "INSERT INTO tbl_discount (dname, dvalue, start_date, end_date) 
            VALUES ('$dname','$dvalue','$start_date','$end_date')";
    if(mysqli_query($link,$sql)){
        $msg = "Discount added successfully!";
    } else {
        $msg = "Error: " . mysqli_error($link);
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Discount</title>
    <?php include("link.php")?>
</head>

<body>
    <div class="container mt-5">
        <h2>Add Discount</h2>
        <p style="color:green;"><?= $msg ?></p>
        <form method="post">
            <div class="mb-3">
                <label>Discount Name</label>
                <input type="text" name="dname" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Discount Value</label>
                <input type="number" step="0.01" name="dvalue" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-control" required>
            </div>
            <button type="submit" name="btnsave" class="btn btn-primary">Save</button>
            <a href="a_manage_discounts.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>

</html>