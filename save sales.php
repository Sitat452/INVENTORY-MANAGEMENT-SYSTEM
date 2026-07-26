<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.html");
    exit();
}

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $product_id = $_POST['product_id'];
    $quantity_sold = $_POST['quantity_sold'];
    $sold_by = $_POST['sold_by'];

    // 1. Get product details
    $product_query = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id'");
    $product = mysqli_fetch_assoc($product_query);

    if(!$product){
        echo "Product not found";
        exit();
    }

    $product_name = $product['product_name'];
    $current_stock = $product['quantity'];
    $selling_price = $product['selling_price']; // make sure this column exists

    // 2. Check stock
    if($quantity_sold > $current_stock){
        echo "<script>
            alert('Not enough stock available!');
            window.location.href='sales.php';
        </script>";
        exit();
    }

    // 3. Calculate total
    $total_amount = $selling_price * $quantity_sold;

    // 4. Insert sale
    $insert_sale = mysqli_query($conn,
        "INSERT INTO sales 
        (product_id, product_name, quantity_sold, selling_price, total_amount, sold_by)
        VALUES
        ('$product_id', '$product_name', '$quantity_sold', '$selling_price', '$total_amount', '$sold_by')"
    );

    // 5. Update stock
    $new_stock = $current_stock - $quantity_sold;

    mysqli_query($conn,
        "UPDATE products SET quantity='$new_stock' WHERE id='$product_id'"
    );

    // 6. Redirect back
    if($insert_sale){
        header("Location: sales.php?success=1");
        exit();
    } else {
        echo "Error saving sale";
    }

}
?>