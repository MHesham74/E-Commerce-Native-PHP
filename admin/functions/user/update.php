<?php

require "../connect.php";

$id = $_POST["id"];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $gender = $_POST["gender"];
    $prive = $_POST["prive"];

    $update = $connect->query("UPDATE users SET
     name='$name',
     email='$email',
     gender='$gender',
     prive='$prive' 
     WHERE id='$id'");

    if ($update) {
        header("location:../../users.php");
    }
} else {
    header("location:../../users.php?user=edit&&id=$id");
}
