<?php
include "db.php";

$id = $_GET['id'];

$sql = "SELECT quantity FROM products WHERE id='$id'";

$result = mysqli_query($conn,$sql);

$row = mysqli_fetch_assoc($result);

echo $row['quantity'];
?>