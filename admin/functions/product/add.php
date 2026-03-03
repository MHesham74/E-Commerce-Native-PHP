<?php
require "../connect.php";

$name = $_POST["name"];
$price = $_POST["price"];
$sale = $_POST["sale"];
$count = $_POST["count"];
$category = $_POST["category"];
// $img = $_FILES["img"]["name"];
$uploaded_images = [];

foreach ($_FILES['img']['name'] as $key => $img_name) {
    $tmp_name = $_FILES['img']['tmp_name'][$key];
    $ex = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
    $name_ex = ["jpg", "jpeg", "png", "gif", "webp", "jfif"];
    $error = $_FILES['img']['error'][$key];
    // $size = $_FILES['img']['size'][$key];
    if ($error == 0) {
        if (in_array($ex, $name_ex)) {
            $new_name = md5(uniqid()) . "." . $ex;
            if (move_uploaded_file($tmp_name, "../../images/" . $new_name)) {
                $uploaded_images[] = $new_name;
            }
        }
    }
}

if (!empty($uploaded_images)) {
    $imges_string = implode(",", $uploaded_images);
    $insert = $connect->query("INSERT INTO products 
    (name, price, sale, count, cate, img) 
    VALUES 
    ('$name', '$price', '$sale', '$count', '$category', '$imges_string')");
    if ($insert) {
        header("location:../../products.php");
        exit();
    }
}

// if ($_FILES['img']['error'] == 0) {
//     $ex = pathinfo($img, PATHINFO_EXTENSION);
//     $name_ex = ["jpg", "jpeg", "png", "gif", "webp", "jfif"];

//     if (in_array($ex, $name_ex)) {
//         if ($_FILES['img']['size'] <= "50000") {
//             $new_name = md5(uniqid()) . "." . $ex;
//             move_uploaded_file($_FILES['img']['tmp_name'], "../../images/" . $new_name);
//             $insert = $connect->query("INSERT INTO products (name, price, sale, count, cate, img) VALUES ('$name', '$price', '$sale', '$count', '$category', '$new_name')");
//             if ($insert) {
//                 header("location:../../products.php");
//             }
//         }
//     }
// }
