<?php
session_start();
include '../conf/conf.php';

$username = $_POST['username'];
$password = $_POST['password'];
$role = $_POST['role'];

// Cek apakah username sudah ada
$cek = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
if (mysqli_num_rows($cek) > 0) {
    $_SESSION['reg_status'] = 'exists';
    header("Location: ../register.php");
    exit;
}

// Hash password
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Insert ke database
$insert = mysqli_query($conn, "INSERT INTO users (username, password, role) VALUES ('$username', '$hashed', '$role')");

if ($insert) {
    $_SESSION['reg_status'] = 'success';
} else {
    $_SESSION['reg_status'] = 'error';
}

header("Location: ../register.php");
exit;