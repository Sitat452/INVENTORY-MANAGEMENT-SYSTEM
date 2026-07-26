<?php
include "db.php";

if(isset($_POST['product'])){

    $product_id = $_POST['product'];
    $quantity = $_POST['quantity'];
    $date = $_POST['date'];
    $remarks = $_POST['remarks'];

    // Get current stock
    $sql = "SELECT quantity FROM products WHERE id='$product_id'";
    $result = mysqli_query($conn,$sql);

    $row = mysqli_fetch_assoc($result);

    $previous = $row['quantity'];

    $new_stock = $previous + $quantity;

    // Update product quantity
    mysqli_query($conn,"UPDATE products
                        SET quantity='$new_stock'
                        WHERE id='$product_id'");

    // Save stock history
    mysqli_query($conn,"INSERT INTO stockin
    (product_id,previous_stock,quantity_added,new_stock,stock_date,remarks)

    VALUES

    ('$product_id','$previous','$quantity','$new_stock','$date','$remarks')");

    header("Location: stockin.php");
    exit();
}
?>