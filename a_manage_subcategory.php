<?php
include 'config.php';

// ----------------- Add Subcategory -----------------
if (isset($_POST['add'])) {
    $subcategory_name = isset($_POST['sub_name']) ? $_POST['sub_name'] : '';
    $category_id = isset($_POST['c_id']) ? $_POST['c_id'] : '';

    if (!empty($subcategory_name) && !empty($category_id)) {
        $sql = "INSERT INTO tbl_subcategory (sub_name, c_id) 
                VALUES ('$subcategory_name', '$category_id')";
        $link->query($sql);
    }
}

// ----------------- Delete Subcategory -----------------
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM tbl_subcategory WHERE sub_id=$id";
    $link->query($sql);
}

// ----------------- Update Subcategory -----------------
if (isset($_POST['update'])) {
    $id = $_POST['sub_id'];
    $subcategory_name = isset($_POST['sub_name']) ? $_POST['sub_name'] : '';
    $category_id = isset($_POST['c_id']) ? $_POST['c_id'] : '';

    if (!empty($subcategory_name) && !empty($category_id)) {
        $sql = "UPDATE tbl_subcategory 
                SET sub_name='$subcategory_name', c_id='$category_id' 
                WHERE sub_id=$id";
        $link->query($sql);
    }
}

// ----------------- Search Subcategory -----------------
$search = "";
if (isset($_POST['search'])) {
    $search = $_POST['search_text'];
}

$sql = "SELECT s.sub_id, s.sub_name, s.c_id, c.c_name 
        FROM tbl_subcategory s
        JOIN tbl_category c ON s.c_id = c.c_id
        WHERE s.sub_name LIKE '%$search%' OR c.c_name LIKE '%$search%'";
$result = $link->query($sql);

if (!$result) {
    die("Query Failed: " . $link->error);
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Subcategory</title>
    <?php include("link.php")?>
    <style>
    .header-bar {
        background: #d9e5f1ff;
        padding: 15px;
        text-align: center;
    }

    body {
        background: #f8f9fa;
    }

    .sidebar {
        width: 250px;
        background: #343a40;
        color: white;
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        padding: 15px;
    }

    .main {
        margin-left: 250px;
        padding: 20px;
    }

    .sidebar h4 {
        text-align: center;
        margin-bottom: 20px;
        color: white;
    }

    .sidebar a {
        display: block;
        padding: 10px;
        color: white;
        text-decoration: none;
    }

    .sidebar a:hover {
        background: #495057;
    }

    table {
        width: auto;
        margin: auto;
        border-collapse: collapse;
        background: #fff;
    }

    th,
    td {
        padding: 15px;
        text-align: center;
    }

    th {
        background: #2c3e50;
        color: #fff;
    }

    button {
        padding: 5px 10px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
    }

    .view {
        background: #3498db;
        color: white;
    }

    .del {
        background: #e74c3c;
        color: white;
    }

    .msg {
        text-align: center;
        color: green;
        margin: 10px;
    }
    </style>
</head>

<body>
    <div class="sidebar">
        <h4>
            <img src="images/banner.png" alt="">
            Online Stationery Shop
        </h4>
        <a href="admin_dashboard.php">Dashboard</a>
        <a href="a_manage_product.php">Manage Products</a>
        <a href="a_manage_brand.php">Manage Brands</a>
        <a href="a_manage_category.php">Manage Categories</a>
        <a href="a_manage_subcategory.php">Manage Subcategories</a>
        <a href="a_manage_orders.php">Manage Orders</a>
        <a href="a_manage_discounts.php">Manage Discounts</a>
        <a href="a_manage_subscribers.php">View Subscribers</a>
        <a href="a_view_customers.php">View Customers</a>
        <a href="a_view_feedback.php">View Feedback</a>
        <a href="a_report.php">Reports</a>
        <a href="logout.php">Logout</a>
    </div>
    <div class="main">
        <div class="header-bar">
            <h2>Manage Subcategory</h2>
        </div>

        <form method="POST">
            <input type="text" name="sub_name" placeholder="Enter Subcategory" required>
            <select name="c_id" required>
                <option value="">-- Select Category --</option>
                <?php
                $cat = $link->query("SELECT * FROM tbl_category");
                while ($c = $cat->fetch_assoc()) {
                    echo "<option value='{$c['c_id']}'>{$c['c_name']}</option>";
                }
                ?>
            </select>
            <button type="submit" name="add" class="btn">Add Subcategory</button>
        </form>

        <!-- Search Form -->
        <form method="POST">
            <input type="text" name="search_text" placeholder="Search subcategory..." value="<?php echo $search; ?>">
            <button type="submit" name="search" class="btn">Search</button>
        </form>

        <!-- Display Table -->
        <table class="table table-bordered table-striped">
            <tr>
                <th>ID</th>
                <th>Subcategory Name</th>
                <th>Category Name</th>
                <th>Edit</th>
                <th>Delete</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $row['sub_id']; ?></td>
                <td><?php echo $row['sub_name']; ?></td>
                <td><?php echo $row['c_name']; ?></td>
                <td>
                    <form method="POST" style="display:inline;">
                        <input type="hidden" name="sub_id" value="<?php echo $row['sub_id']; ?>">
                        <input type="text" name="sub_name" value="<?php echo $row['sub_name']; ?>">
                        <select name="c_id">
                            <?php
                            $cat = $link->query("SELECT * FROM tbl_category");
                            while ($c = $cat->fetch_assoc()) {
                                $selected = ($c['c_id'] == $row['c_id']) ? "selected" : "";
                                echo "<option value='{$c['c_id']}' $selected>{$c['c_name']}</option>";
                            }
                            ?>
                        </select>
                        <button type="submit" name="update" class="btn">Update</button>
                    </form>
                </td>
                <td>
                    <a href="a_manage_subcategory.php?delete=<?php echo $row['sub_id']; ?>" class="btn">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </div>
</body>

</html>