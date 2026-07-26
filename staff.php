<?php
session_start();
include "db.php";

// OPTIONAL (we will enable later for protection)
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

    <title>Staff Management | StockWise</title>

    <link rel="stylesheet" href="staff.css">

</head>

<body>

<div class="container">

    <!-- ================= SIDEBAR ================= -->

    <aside class="sidebar">

        <div class="logo">
            📦 <span>StockWise</span>
        </div>

        <ul>

            <li><a href=" admin dashboard.php">🏠 Dashboard</a></li>

            <li><a href="products.php">📦 Products</a></li>

            <li><a href="stockin.php">📥 Stock In</a></li>

            <li><a href=" admin sales.php">📈 Sales History</a></li>

            <li class="active"><a href="staff.php">👥 Staff</a></li>

            <li><a href="reports.php">📊 Reports</a></li>

            <li><a href="logout.php">🚪 Logout</a></li>

        </ul>

    </aside>

    <!-- ================= MAIN CONTENT ================= -->

    <main class="main-content">

        <div class="page-title">

            <h2>Staff Management</h2>
            <p>Add, edit and manage staff accounts.</p>

        </div>

        <!-- ================= STAFF FORM ================= -->

        <div class="form-container">

            <h3>Add New Staff</h3>

            <form id="staffForm">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="fullname" name="fullname" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" id="phone" name="phone" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" id="confirm" name="confirm" required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" required>
                            <option value="Staff">Staff</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>

                </div>

                <button type="submit">Save Staff</button>

            </form>

        </div>

        <!-- ================= STAFF TABLE ================= -->

        <div class="table-container">

            <h3>Registered Staff</h3>

            <table id="staffTable">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Full Name</th>
                        <th>Username</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <!-- ================= DYNAMIC DATA ================= -->
                    <?php
                    $sql = "SELECT * FROM users ORDER BY id DESC";
                    $result = mysqli_query($conn, $sql);

                    if(mysqli_num_rows($result) > 0){

                        while($row = mysqli_fetch_assoc($result)){
                    ?>

                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['fullname']; ?></td>
                        <td><?php echo $row['username']; ?></td>
                        <td><?php echo $row['phone']; ?></td>
                        <td><?php echo $row['role']; ?></td>
                        <td>
                            <button class="edit">Edit</button>
                            <a class="delete" href="delete staff.php?id=<?php echo $row['id']; ?>" 
   onclick="return confirm('Are you sure you want to delete this staff?')">
   <button type="button" class="delete">Delete</button>
</a>
                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='6'>No staff found</td></tr>";
                    }
                    ?>

                </tbody>

            </table>

        </div>

    </main>

</div>

<script src="staff.js"></script>

</body>

</html>