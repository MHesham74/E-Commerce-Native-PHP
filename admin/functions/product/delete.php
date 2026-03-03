<?php
require_once "../connect.php";


$id = $_GET['id'];

$select = $connect->query("SELECT img FROM products WHERE id = $id")->fetch_assoc();
$img_str = $select["img"];
$img_array = explode(",", $img_str);
$del  = $connect->query("DELETE FROM products WHERE id = $id");

if ($del) {
    foreach ($img_array as $img) {
        $img = trim($img);
        if (file_exists("../../images/$img")) {
            unlink("../../images/$img");
        }
    }
    header("location:../../products.php?ms=Product Deleted Successfully");
    exit();
}
