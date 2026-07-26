<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

$username = $_SESSION['user'];
$role = $_SESSION['role'];

// Get user details
$user_query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");
$user = mysqli_fetch_assoc($user_query);

// If user not found
if(!$user){
    echo "User not found";
    exit();
}

// STAFF STATS
$sales_query = mysqli_query($conn, "SELECT COUNT(*) as total_sales, SUM(quantity_sold) as items_sold 
FROM sales WHERE sold_by='$username'");

$stats = mysqli_fetch_assoc($sales_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile | StockWise</title>
<link rel="stylesheet" href="profile.css">
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="logo">📦 StockWise</div>

        <ul class="menu">
            <li><a href="dashboard.php">🏠 Dashboard</a></li>
            <li><a href="staff products.php">📦 Products</a></li>
            <li><a href="sales.php">💰 Sales</a></li>
            <li class="active"><a href="profile.php">👤 Profile</a></li>
        </ul>

        <div class="logout">
            <a href="logout.php">🚪 Logout</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">

        <h2>👤 Profile</h2>

        <!-- PROFILE CARD -->
        <div class="card">

            <h3><?php echo $user['fullname']; ?></h3>

            <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
            <p><strong>Role:</strong> <?php echo $user['role']; ?></p>

        </div>

        <!-- STATS -->
        <div class="card">

            <h3>📊 Your Performance</h3>

            <p><strong>Total Sales:</strong> <?php echo $stats['total_sales'] ?? 0; ?></p>

            <p><strong>Items Sold:</strong> <?php echo $stats['items_sold'] ?? 0; ?></p>

        </div>

        <!-- ADMIN SECTION -->
        <?php if($role == "admin"){ ?>

        <div class="card admin">

            <h3>🔐 Admin Control Panel</h3>

            <p>You have full system control.</p>

            <a href="manage_staff.php" class="btn">
                Manage Staff Accounts
            </a>

        </div>

        <?php } else { ?>

        <!-- STAFF RESTRICTION -->
        <div class="card staff-note">

            <p>⚠️ Your account is managed by admin. No profile changes allowed.</p>

        </div>

        <?php } ?>

    </main>

</div>

</body>
</html>