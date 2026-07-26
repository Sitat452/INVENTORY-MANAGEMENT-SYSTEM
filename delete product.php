<?php

include "db.php";

$id = $_GET['id'];

$sql = "DELETE FROM products WHERE id=$id";

if(mysqli_query($conn, $sql)){
    header("Location: products.php");
    exit();
} else {
    echo "Error deleting product";
}

?>