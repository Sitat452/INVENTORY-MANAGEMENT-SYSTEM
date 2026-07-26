<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

$username = $_SESSION['user'];

// ===================== DATA COUNTS =====================
$productsCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM products"))['total'];
$staffCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM users"))['total'];

// stock in total (if you have stockin table later, adjust)
$stockInCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(quantity) as total FROM products"))['total'] ?? 0;

// sales placeholder (adjust when sales table exists)
$salesToday = 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | StockWise</title>

<link rel="stylesheet" href="admin dashboard.css">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container">

    <!-- ================= SIDEBAR ================= -->
    <aside class="sidebar">

        <div class="logo">
            📦 StockWise
            <p>Inventory System</p>
        </div>

        <ul class="menu">
            <li class="active"><a href="admin dashboard.php">🏠 Dashboard</a></li>
            <li><a href="products.php">📦 Products</a></li>
            <li><a href="stockin.php">📥 Stock In</a></li>
            <li><a href=" admin sales.php">📈 Sales History</a></li>
            <li><a href="staff.php">👥 Staff</a></li>
            <li><a href="reports.php">📊 Reports</a></li>
        </ul>

        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>

    </aside>

    <!-- ================= MAIN ================= -->
    <main class="main-content">

        <header class="topbar">
            <h2>Welcome, <?php echo $username; ?> 👋</h2>
            <p>Here is your live business overview</p>
        </header>

        <!-- ================= CARDS ================= -->
        <section class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <h1><?php echo $productsCount; ?></h1>
            </div>

            <div class="card">
                <h3>Stock In (Qty)</h3>
                <h1><?php echo $stockInCount; ?></h1>
            </div>

            <div class="card">
                <h3>Sales Today</h3>
                <h1><?php echo $salesToday; ?></h1>
            </div>

            <div class="card">
                <h3>Total Staff</h3>
                <h1><?php echo $staffCount; ?></h1>
            </div>

        </section>

        <!-- ================= CHART ================= -->
        <section class="chart-box">
            <h2>System Overview</h2>
            <canvas id="overviewChart"></canvas>
        </section>

        <!-- ================= RECENT PRODUCTS ================= -->
        <section class="table-box">
            <h2>Recent Products</h2>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Qty</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $res = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 5");

                while($row = mysqli_fetch_assoc($res)){
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['product_name']; ?></td>
                        <td><?php echo $row['category']; ?></td>
                        <td><?php echo $row['quantity']; ?></td>
                    </tr>
                <?php } ?>
                </tbody>

            </table>
        </section>

    </main>
</div>

<script src="admin dashboard.js"></script>

</body>
</html>