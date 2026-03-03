<?php
session_start();
require "connect.php";

$email = $_POST['email'];
$password = $_POST['password'];

$selct = $connect->query("SELECT * FROM users WHERE email = '$email'");

$num_rows = $selct->num_rows;
$user = $selct->fetch_assoc();
$pass_hash = $user['password'];
if ($num_rows == 1) {
    if (password_verify($password, $pass_hash)) {
        $_SESSION["login"] = $user;
        header("location:../index.php");
    } else {
        header("location:../login.php?error=your password or email is incorrect");
    }
} else {
    header("location:../login.php?error=your password or email is incorrect");
}
