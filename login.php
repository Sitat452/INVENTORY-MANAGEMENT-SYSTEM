<?php

session_start(); // ✅ ADDED: start session

include "db.php";

$username = $_POST['username'];
$password = $_POST['password'];

/* =========================
   ADMIN LOGIN CHECK
========================= */

$adminUsername = "admin";
$adminPassword = "felix123";

if($username === $adminUsername && $password === $adminPassword){

    // ✅ ADDED: session for admin
    $_SESSION['user'] = $username;
    $_SESSION['role'] = "admin";

    echo "admin";
    exit();
}

/* =========================
   USER LOGIN CHECK
========================= */

$sql = "SELECT * FROM users WHERE username = '$username'";
$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){

    $row = mysqli_fetch_assoc($result);

    // If you used password_hash during registration
    if(password_verify($password, $row['password'])){

        // ✅ ADDED: session for normal user
        $_SESSION['user'] = $username;
        $_SESSION['role'] = "user";

        echo "user";

    } else {
        echo "Wrong password";
    }

} else {
    echo "User not found";
}

?>