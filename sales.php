<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

$username = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Sales | StockWise</title>

<link rel="stylesheet" href="staff sales.css">
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->

    <aside class="sidebar">

        <div class="logo">
            📦 <span>StockWise</span>
        </div>

        <ul class="menu">

            <li>
                <a href="dashboard.php">🏠 Dashboard</a>
            </li>

            <li>
                <a href="staff products.php">📦 Products</a>
            </li>

            <li class="active">
                <a href="sales.php">💰 Sales</a>
            </li>

            <li>
                <a href="profile.php">👤 Profile</a>
            </li>

        </ul>

        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>

    <!-- MAIN -->

    <main class="main-content">

        <div class="page-title">
            <h2>Record Sale</h2>
            <p>Sell products and update stock automatically.</p>
        </div>

        <!-- SALE FORM -->

        <div class="form-container">

            <form action="save sales.php" method="POST">

                <div class="form-group">

                    <label>Select Product</label>

                    <select name="product_id" required>

                        <option value="">Select Product</option>

                        <?php

                        $products = mysqli_query($conn,
                        "SELECT * FROM products ORDER BY product_name");

                        while($product = mysqli_fetch_assoc($products)){
                        ?>

                        <option value="<?php echo $product['id']; ?>">
                            <?php echo $product['product_name']; ?>
                            (Stock:
                            <?php echo $product['quantity']; ?>)
                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Quantity Sold</label>

                    <input
                    type="number"
                    name="quantity_sold"
                    min="1"
                    required>

                </div>

                <input
                type="hidden"
                name="sold_by"
                value="<?php echo $username; ?>">

                <button type="submit">
                    Record Sale
                </button>

            </form>

        </div>

        <!-- SALES HISTORY -->

        <div class="table-container">

            <h3>Recent Sales</h3>

            <table>

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Staff</th>
                        <th>Date</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $sales = mysqli_query($conn,
                "SELECT * FROM sales ORDER BY id DESC");

                while($sale = mysqli_fetch_assoc($sales)){
                ?>

                <tr>

                    <td><?php echo $sale['id']; ?></td>

                    <td><?php echo $sale['product_name']; ?></td>

                    <td><?php echo $sale['quantity_sold']; ?></td>

                    <td>
                        <?php echo number_format($sale['total_amount'],2); ?>
                    </td>

                    <td><?php echo $sale['sold_by']; ?></td>

                    <td><?php echo $sale['sale_date']; ?></td>

                </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

<script src="staff sales.js"></script>

</body>
</html>