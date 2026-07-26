<?php
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Products | StockWise</title>

    <link rel="stylesheet" href="products.css">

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

            <li><a href=" admin sales.php">📈 Sales History</a></li>

            <li><a href="staff.php">👥 Staff</a></li>

            <li><a href="reports.php">📊 Reports</a></li>

            <li><a href="logout.php">🚪 Logout</a></li>

        </ul>

    </aside>

    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">

        <!-- Top Bar -->

        <header class="topbar">

            <div>

                <h2>Product Management</h2>

                <p>Manage all products in your shop.</p>

            </div>

            <div class="admin-info">
                👤 Admin
            </div>

        </header>

        <!-- Top Actions -->

        <section class="top-actions">

            <a href="add product.html" class="add-btn">
                + Add Product
            </a>

            <div class="search-box">

                <input type="text" id="searchInput" placeholder="Search product...">

                <button>Search</button>

            </div>

        </section>

        <!-- Products Table -->

        <section class="table-container">

            <table id="productTable">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>Buying Price</th>
                        <th>Selling Price</th>
                        <th>Quantity</th>
                        <th>Status</th>
                        <th>Actions</th>

                    </tr>

                </thead>

                <tbody>

                    <?php

                    $sql = "SELECT * FROM products ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){

                        while($row = mysqli_fetch_assoc($result)){

                            // STATUS CHECK
                            if($row['quantity'] <= $row['min_stock']){
                                $status = "<span class='low'>Low Stock</span>";
                            } else {
                                $status = "<span class='available'>Available</span>";
                            }

                    ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['category']; ?></td>

                        <td><?php echo $row['buying_price']; ?></td>

                        <td><?php echo $row['selling_price']; ?></td>

                        <td><?php echo $row['quantity']; ?></td>

                        <td><?php echo $status; ?></td>

                        <td>

                            <button class="edit">Edit</button>

                            <a href="delete product.php?id=<?php echo $row['id']; ?>"
                               onclick="return confirm('Are you sure you want to delete this product?')">

                                <button class="delete" type="button">Delete</button>

                            </a>

                        </td>

                    </tr>

                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='8'>No products found</td></tr>";
                    }

                    ?>

                </tbody>

            </table>

        </section>

    </main>

</div>

<script src="products.js"></script>

</body>

</html>