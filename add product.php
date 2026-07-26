<?php

include "db.php";

$product_name = $_POST['product_name'];
$category = $_POST['category'];
$supplier = $_POST['supplier'];
$buying_price = $_POST['buying_price'];
$selling_price = $_POST['selling_price'];
$quantity = $_POST['quantity'];
$min_stock = $_POST['min_stock'];

/* =========================
   IMAGE UPLOAD
========================= */

$imageName = $_FILES['image']['name'];
$tmpName = $_FILES['image']['tmp_name'];

$uploadPath = "uploads/" . $imageName;

move_uploaded_file($tmpName, $uploadPath);

/* =========================
   INSERT INTO DATABASE
========================= */

$sql = "INSERT INTO products 
(product_name, category, supplier, buying_price, selling_price, quantity, min_stock, image)
VALUES 
('$product_name', '$category', '$supplier', '$buying_price', '$selling_price', '$quantity', '$min_stock', '$uploadPath')";

if(mysqli_query($conn, $sql)){
    header("Location: products.php");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}

?>