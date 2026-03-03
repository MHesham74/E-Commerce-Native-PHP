<?php

require "../connect.php";

$id = $_POST["id"];
$name = $_POST["name"];
$price = $_POST["price"];
$sale = $_POST["sale"];
$count = $_POST["count"];
$category = $_POST["category"];
$old_imgs_str = $_POST["old_img_str"];


$has_new_img = false;
if (isset($_FILES['img']['name'][0]) && $_FILES['img']['error'][0] !== 4) {
    $has_new_img = true;
}


if(!$has_new_img) {
    $update = $connect->query("UPDATE products SET 
    name='$name', price='$price', sale='$sale', count='$count', cate='$category' WHERE id='$id'");
    if ($update) {
        header("location:../../products.php");
        exit();
    }
}else {
    $new_imgs = [];
    foreach ($_FILES['img']['name'] as $key => $img_name) {
        $tmp_name = $_FILES['img']['tmp_name'][$key];
        $ex = strtolower(pathinfo($img_name, PATHINFO_EXTENSION));
        $name_ex = ["jpg", "jpeg", "png", "gif", "webp", "jfif"];
        $error = $_FILES['img']['error'][$key];

        if ($error == 0 && in_array($ex, $name_ex)) {
            $new_name = md5(uniqid()) . "." . $ex;
            if (move_uploaded_file($tmp_name, "../../images/" . $new_name)) {
                $new_imgs[] = $new_name;
            }
        }
    }

    if (!empty($new_imgs)) {
        if (!empty($old_imgs_str)) {
            $old_img_array = explode(",", $old_imgs_str);
            foreach ($old_img_array as $old_img) {
                $old_img = trim($old_img);
                if (file_exists("../../images/" . $old_img)) {
                    unlink("../../images/" . $old_img);
                }
            }
        }

        $imges_string = implode(",", $new_imgs);
        $update = $connect->query("UPDATE products SET 
            name='$name', price='$price', sale='$sale', count='$count', cate='$category', img='$imges_string' 
            WHERE id='$id'");
            
        if ($update) {
            header("location:../../products.php");
            exit();
        }
    } else {
        header("location:../../products.php?error=unable to upload images");
        exit();
    }
}

   