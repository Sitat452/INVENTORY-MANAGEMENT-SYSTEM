<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Products | Staff Panel</title>

<link rel="stylesheet" href="staff products.css">

</head>

<body>

<div class="container">

    <aside class="sidebar">

        <div class="logo">
            <h2>📦 StockWise</h2>
           
        </div>

        <ul class="menu">

            <li>
                <a href="dashboard.php">🏠 Dashboard</a>
            </li>

            <li class="active">
                <a href="staff products.php">📦 Products</a>
            </li>

            <li>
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

    <main class="main-content">

        <div class="topbar">

            <h2>Available Products</h2>

            <p>View current stock available in the shop.</p>

        </div>

        <div class="search-box">

            <input
            type="text"
            id="searchInput"
            placeholder="Search product...">

        </div>

        <div class="table-container">

            <table id="productTable">

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Product</th>

                        <th>Category</th>

                        <th>Selling Price</th>

                        <th>Quantity</th>

                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php

                $sql = "SELECT * FROM products ORDER BY product_name ASC";

                $result = mysqli_query($conn,$sql);

                while($row = mysqli_fetch_assoc($result)){

                    $status = ($row['quantity'] <= $row['min_stock'])
                    ? "<span class='low'>Low Stock</span>"
                    : "<span class='available'>Available</span>";

                    echo "
                    <tr>

                        <td>{$row['id']}</td>

                        <td>{$row['product_name']}</td>

                        <td>{$row['category']}</td>

                        <td>{$row['selling_price']}</td>

                        <td>{$row['quantity']}</td>

                        <td>$status</td>

                    </tr>";
                }

                ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

<script src="staff products.js"></script>

</body>

</html>