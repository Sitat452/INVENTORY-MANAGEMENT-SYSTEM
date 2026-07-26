<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

$username = $_SESSION['user'];

/* =========================
   GET USER INFO
========================= */
$userQuery = mysqli_query($conn,"
SELECT * FROM users WHERE username='$username'
");

$user = mysqli_fetch_assoc($userQuery);

$fullname = $user['fullname'];
$role = $user['role'];

/* =========================
   INVENTORY STATS (GLOBAL)
========================= */
$productQuery = mysqli_query($conn,"
SELECT
COUNT(*) AS total_products,
SUM(CASE WHEN quantity <= min_stock AND quantity > 0 THEN 1 ELSE 0 END) AS low_stock,
SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) AS out_stock
FROM products
");

$row = mysqli_fetch_assoc($productQuery);

$totalProducts = $row['total_products'] ?? 0;
$lowStock = $row['low_stock'] ?? 0;
$outOfStock = $row['out_stock'] ?? 0;

/* =========================
   STAFF SALES TODAY
========================= */
$salesToday = 0;

$salesQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM sales
WHERE sold_by='$username'
AND DATE(sale_date) = CURDATE()
");

if($s = mysqli_fetch_assoc($salesQuery)){
    $salesToday = $s['total'] ?? 0;
}

/* =========================
   TOTAL SALES (ALL TIME)
========================= */
$totalSales = 0;

$totalSalesQuery = mysqli_query($conn,"
SELECT COUNT(*) AS total
FROM sales
WHERE sold_by='$username'
");

if($t = mysqli_fetch_assoc($totalSalesQuery)){
    $totalSales = $t['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Staff Dashboard | StockWise</title>

<link rel="stylesheet" href="dashboard.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            📦 StockWise
        </div>

        <ul>
            <li class="active">
                <a href="dashboard.php">🏠 Dashboard</a>
            </li>

            <li>
                <a href="staff products.php">📦 Products</a>
            </li>

            <li>
                <a href="sales.php">💰 Sales</a>
            </li>

            <li>
                <a href="profile.php">👤 Profile</a>
            </li>

            <li class="logout">
                <a href="logout.php">🚪 Logout</a>
            </li>
        </ul>

    </aside>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>Welcome back, <?php echo $fullname; ?> 👋</p>
            </div>

            <div class="user">
                👤 <?php echo $username; ?>
            </div>

        </div>

        <!-- CARDS -->
        <div class="cards">

            <div class="card blue">
                <h3>Total Products</h3>
                <p><?php echo $totalProducts; ?></p>
            </div>

            <div class="card green">
                <h3>My Sales Today</h3>
                <p><?php echo $salesToday; ?></p>
            </div>

            <div class="card purple">
                <h3>Total My Sales</h3>
                <p><?php echo $totalSales; ?></p>
            </div>

            <div class="card orange">
                <h3>Low Stock</h3>
                <p><?php echo $lowStock; ?></p>
            </div>

            <div class="card red">
                <h3>Out Of Stock</h3>
                <p><?php echo $outOfStock; ?></p>
            </div>

        </div>

        <!-- MIDDLE -->
        <div class="middle">

            <div class="chart-box">
                <h3>Inventory Overview</h3>
               <canvas id="inventoryChart" width="200" height="120"></canvas>
            </div>

            <div class="activity">
                <h3>My Activity</h3>

                <div class="item">🧾 Sales recorded by you</div>
                <div class="item">📦 Products available for selling</div>
                <div class="item">📊 Inventory monitored by admin</div>
                <div class="item">🟢 System running normally</div>
            </div>

        </div>

        <!-- BOTTOM -->
        <div class="bottom">

            <div class="box">
                <h3>My Summary</h3>

                <p>Sales Today: <b><?php echo $salesToday; ?></b></p>
                <p>Total Sales: <b><?php echo $totalSales; ?></b></p>
            </div>

            <div class="box">
                <h3>Instructions</h3>
                <p>
                    Use Products to check stock and Sales to record customer purchases.
                </p>
            </div>

        </div>

    </div>

</div>

<!-- CHART DATA -->
<script>
const totalProducts = <?php echo $totalProducts; ?>;
const lowStock = <?php echo $lowStock; ?>;
const outOfStock = <?php echo $outOfStock; ?>;
</script>

<script src="dashboard.js"></script>

</body>
</html>