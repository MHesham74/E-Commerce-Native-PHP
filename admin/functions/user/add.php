<?php

require "../connect.php";

$name = $_POST["name"];
$email = $_POST["email"];
$password = $_POST["password"];
$gender = $_POST["gender"];
$prive = $_POST["prive"];

$hash_pass = password_hash($password, PASSWORD_DEFAULT);

$sql = "SELECT email FROM users WHERE email='$email'";
$num_email = $connect->query($sql)->num_rows;

if ($num_email  == 0) {
    $insert = $connect->query("INSERT INTO users 
    (name,email,password,gender,prive) 
    VALUES 
    ('$name','$email','$hash_pass','$gender','$prive')");

    if ($insert) {
        header("Location:../../users.php");
    }
} else {
    header("location:../../users.php?user=add&&error=this email is already exist");
}
