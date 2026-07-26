<?php
session_start();
include "db.php";

// Optional: protect page
// if(!isset($_SESSION['user'])){
//     header("Location: login.html");
//     exit();
// }
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Stock In | StockWise</title>

    <link rel="stylesheet" href="stockin.css">

</head>

<body>

<div class="container">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="logo">

            📦 <span>StockWise</span>

        </div>

        <ul>

            <li><a href="admin dashboard.php">🏠 Dashboard</a></li>

            <li><a href="products.php">📦 Products</a></li>

            <li class="active"><a href="stockin.php">📥 Stock In</a></li>

            <li><a href="admin sales.php">📈 Sales History</a></li>

            <li><a href="staff.php">👥 Staff</a></li>

            <li><a href="reports.php">📊 Reports</a></li>

            <li><a href="logout.php">🚪 Logout</a></li>

        </ul>

    </aside>

    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">

        <header class="page-header">

            <h2>📥 Stock In</h2>

            <p>Add new stock to existing products.</p>

        </header>

        <!-- ================= STOCK FORM ================= -->

        <div class="stock-form">

            <form id="stockForm" action="save stock.php" method="POST">

                <div class="form-group">

                    <label>Select Product</label>

                    <select id="product" name="product" required>

                        <option value="">Select Product</option>

                        <?php

                        $products = mysqli_query($conn,"SELECT * FROM products ORDER BY product_name");

                        while($product = mysqli_fetch_assoc($products)){

                        ?>

                        <option value="<?php echo $product['id']; ?>">

                            <?php echo $product['product_name']; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <div class="form-group">

                    <label>Current Stock</label>

                    <input
                    type="text"
                    id="currentStock"
                    readonly>

                </div>

                <div class="form-group">

                    <label>Quantity Added</label>

                    <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    required>

                </div>

                <div class="form-group">

                    <label>Date</label>

                    <input
                    type="date"
                    id="date"
                    name="date"
                    required>

                </div>

                <div class="form-group">

                    <label>Remarks</label>

                    <textarea
                    id="remarks"
                    name="remarks"
                    rows="4"
                    placeholder="Optional remarks..."></textarea>

                </div>

                <button type="submit">

                    Save Stock

                </button>

            </form>

        </div>

        <!-- ================= HISTORY ================= -->

        <div class="history">

            <h3>Recent Stock In History</h3>

            <table id="historyTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Product</th>

                        <th>Previous</th>

                        <th>Added</th>

                        <th>New Stock</th>

                        <th>Date</th>

                        <th>Action</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $history = mysqli_query($conn,"
                    SELECT stockin.*, products.product_name
                    FROM stockin
                    INNER JOIN products
                    ON stockin.product_id = products.id
                    ORDER BY stockin.id DESC
                ");

                if(mysqli_num_rows($history) > 0){

                    while($row = mysqli_fetch_assoc($history)){

                ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['previous_stock']; ?></td>

                        <td><?php echo $row['quantity_added']; ?></td>

                        <td><?php echo $row['new_stock']; ?></td>

                        <td><?php echo $row['stock_date']; ?></td>

                        <td>

                            <button class="delete">

                                Delete

                            </button>

                        </td>

                    </tr>

                <?php

                    }

                }else{

                    echo "<tr><td colspan='7'>No stock history found.</td></tr>";

                }

                ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

<script src="stockin.js"></script>

</body>

</html>