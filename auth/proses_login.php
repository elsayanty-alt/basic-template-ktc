<?php
session_start();
include '../conf/conf.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$user = mysqli_fetch_assoc($query);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['login'] = true;
    $_SESSION['user'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['login_success'] = true; // pindahkan trigger swal ke index

    header("Location: ../index");
    exit;
} else {
    $_SESSION['login_status'] = 'error';
    header("Location: ../login");
    exit;
}