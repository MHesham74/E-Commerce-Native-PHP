<?php
session_start();
require "connect.php";

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $result = $connect->query("SELECT * FROM products WHERE id = $id");
    $product = $result->fetch_assoc();

    if ($product) {
        if (isset($_SESSION['cart'][$id])) {
            if ($_SESSION['cart'][$id]['qty'] < $product['count']) {
                $_SESSION['cart'][$id]['qty']++;
            }
        } else {
            $_SESSION['cart'][$id] = [
                'name'  => $product['name'],
                'price' => $product['price'],
                'sale'  => $product['sale'],
                'img'   => $product['img'],
                'cate'  => $product['cate'],
                'db_count' => $product['count'],
                'qty'   => 1
            ];
        }
    }

    header("Location: ../cart.php");
    exit();
} else {
    header("Location: ../index.php");
    exit();
}
