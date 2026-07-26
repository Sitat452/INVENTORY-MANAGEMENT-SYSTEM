<?php

include "db.php";

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$password = $_POST['password'];
$confirm = $_POST['confirm'];
$role = $_POST['role'];

if($password !== $confirm){
    die("Passwords do not match");
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO users (fullname, username, email, phone, password, role)
        VALUES ('$fullname', '$username', '$email', '$phone', '$hashedPassword', '$role')";

if(mysqli_query($conn, $sql)){
    echo "Staff added successfully";
} else {
    echo "Error: " . mysqli_error($conn);
}

?>