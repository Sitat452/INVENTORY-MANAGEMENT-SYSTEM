<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

// Summary Cards
$totalSales = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM sales")
);

$totalRevenue = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT SUM(total_amount) AS revenue FROM sales")
);

$totalProducts = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT SUM(quantity_sold) AS qty FROM sales")
);

// Fetch Sales
$sales = mysqli_query(
    $conn,
    "SELECT * FROM sales ORDER BY sale_date DESC"
);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sales History | StockWise</title>
<link rel="stylesheet" href=" admin sales.css">
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            📦 <span>StockWise</span>
        </div>

        <ul>
            <li><a href="admin dashboard.php">🏠 Dashboard</a></li>
            <li><a href="products.php">📦 Products</a></li>
            <li><a href="stockin.php">📥 Stock In</a></li>
            <li class="active"><a href="sales.php">📈 Sales History</a></li>
            <li><a href="staff.php">👥 Staff</a></li>
            <li><a href="reports.php">📊 Reports</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>
        </ul>

    </aside>

    <!-- Main -->
    <main class="main-content">

        <div class="page-title">
            <h2>Sales History</h2>
            <p>View all sales recorded by staff.</p>
        </div>

        <!-- Cards -->
        <section class="cards">

            <div class="card">
                <h3>Total Sales</h3>
                <h1><?php echo $totalSales['total']; ?></h1>
            </div>

            <div class="card">
                <h3>Products Sold</h3>
                <h1><?php echo $totalProducts['qty'] ?? 0; ?></h1>
            </div>

            <div class="card">
                <h3>Total Revenue</h3>
                <h1>KSh <?php echo number_format($totalRevenue['revenue'] ?? 0,2); ?></h1>
            </div>

        </section>

        <!-- Search -->
        <div class="search-box">

            <input
                type="text"
                id="searchInput"
                placeholder="Search product..."
            >

        </div>

        <!-- Table -->
        <div class="table-container">

            <table id="salesTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                        <th>Sold By</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($sales)){ ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo $row['product_name']; ?></td>

                        <td><?php echo $row['quantity_sold']; ?></td>

                        <td>
                            KSh <?php echo number_format($row['total_amount'],2); ?>
                        </td>

                        <td><?php echo $row['sold_by']; ?></td>

                        <td>
                            <?php echo date(
                                "d M Y H:i",
                                strtotime($row['sale_date'])
                            ); ?>
                        </td>

                    </tr>

                <?php } ?>

                </tbody>

            </table>

        </div>

        <div class="print-section">
            <button id="printBtn">
                🖨 Print Report
            </button>
        </div>

    </main>

</div>

<script src="admin sales.js"></script>

</body>
</html>