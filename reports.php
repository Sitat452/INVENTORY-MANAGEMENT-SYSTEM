<?php
include "db.php";

/* =========================
   LIVE SUMMARY DATA
========================= */

$totalProducts = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM products"
))['total'];

$totalStaff = mysqli_fetch_assoc(mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM users"
))['total'];

/* If you don't have sales table yet, keep 0 for now */
$totalSales = 0;

/* Stock In table not created yet, so also 0 for now */
$stockIn = 0;

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Reports | StockWise</title>

    <link rel="stylesheet" href="reports.css">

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
            <li><a href="admin sales.php">📈 Sales History</a></li>
            <li><a href="staff.php">👥 Staff</a></li>
            <li class="active"><a href="reports.php">📊 Reports</a></li>
            <li><a href="logout.php">🚪 Logout</a></li>

        </ul>

    </aside>

    <!-- Main Content -->
    <main class="main-content">

        <div class="page-title">

            <h2>Reports</h2>
            <p>Generate and print business reports.</p>

        </div>

        <!-- Summary Cards -->
        <section class="cards">

            <div class="card">
                <h3>Total Products</h3>
                <h2><?php echo $totalProducts; ?></h2>
            </div>

            <div class="card">
                <h3>Total Staff</h3>
                <h2><?php echo $totalStaff; ?></h2>
            </div>

            <div class="card">
                <h3>Total Sales</h3>
                <h2><?php echo $totalSales; ?></h2>
            </div>

            <div class="card">
                <h3>Stock In Records</h3>
                <h2><?php echo $stockIn; ?></h2>
            </div>

        </section>

        <!-- Reports -->
        <section class="reports-list">

            <div class="report-item">
                <div>
                    <h3>Inventory Report</h3>
                    <p>Shows all available products and quantities.</p>
                </div>
                <button onclick="window.print()">Generate Report</button>
            </div>

            <div class="report-item">
                <div>
                    <h3>Sales Report</h3>
                    <p>Shows all sales recorded by staff.</p>
                </div>
                <button onclick="window.print()">Generate Report</button>
            </div>

            <div class="report-item">
                <div>
                    <h3>Staff Report</h3>
                    <p>Shows all registered staff members.</p>
                </div>
                <button onclick="window.print()">Generate Report</button>
            </div>

            <div class="report-item">
                <div>
                    <h3>Stock In Report</h3>
                    <p>Shows all stock received.</p>
                </div>
                <button onclick="window.print()">Generate Report</button>
            </div>

        </section>

        <div class="print-section">

            <button id="printBtn">🖨 Print Reports</button>

        </div>

    </main>

</div>

<script src="reports.js"></script>

</body>
</html>