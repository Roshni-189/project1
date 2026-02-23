<?php
include("config.php");

$id = $_GET['id'];
$msg = "";

// Get current discount details
$res = mysqli_query($link,"SELECT * FROM tbl_discount WHERE did=$id");
$row = mysqli_fetch_assoc($res);

if(isset($_POST['btnupdate'])){
    $dname = $_POST['dname'];
    $dvalue = $_POST['dvalue'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    $sql = "UPDATE tbldiscounts SET 
            dname='$dname', 
            dvalue='$dvalue', 
            start_date='$start_date', 
            end_date='$end_date' 
            WHERE did=$id";

    if(mysqli_query($link,$sql)){
        $msg = "Discount updated successfully!";
        // Refresh data
        $res = mysqli_query($link,"SELECT * FROM tbl_discount WHERE did=$id");
        $row = mysqli_fetch_assoc($res);
    } else {
        $msg = "Error: " . mysqli_error($link);
    }
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Discount</title>
    <?php include("link.php")?>
</head>

<body>
    <div class="container mt-5">
        <h2>Edit Discount</h2>
        <p style="color:green;"><?= $msg ?></p>
        <form method="post">
            <div class="mb-3">
                <label>Discount Name</label>
                <input type="text" name="dname" class="form-control" value="<?= $row['dname'] ?>" required>
            </div>
            <!-- <div class="mb-3">
                <label>Discount Type</label>
                <select name="dtype" class="form-control" required>
                    <option value="Flat" <?= $row['dtype']=="Flat"?"selected":"" ?>>Flat</option>
                    <option value="Percentage" <?= $row['dtype']=="Percentage"?"selected":"" ?>>Percentage</option>
                </select>
            </div> -->
            <div class="mb-3">
                <label>Discount Value</label>
                <input type="number" step="0.01" name="dvalue" class="form-control" value="<?= $row['dvalue'] ?>"
                    required>
            </div>
            <div class="mb-3">
                <label>Start Date</label>
                <input type="date" name="start_date" class="form-control" value="<?= $row['start_date'] ?>" required>
            </div>
            <div class="mb-3">
                <label>End Date</label>
                <input type="date" name="end_date" class="form-control" value="<?= $row['end_date'] ?>" required>
            </div>
            <button type="submit" name="btnupdate" class="btn btn-primary">Update</button>
            <a href="a_manage_discounts.php" class="btn btn-secondary">Back</a>
        </form>
    </div>
</body>

</html>