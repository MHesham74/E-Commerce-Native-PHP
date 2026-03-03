<?php
session_start(); // لازم يبدأ قبل أي حاجة
require "connect.php";

$response = [
    'items' => [],
    'total_price' => 0,
    'total_count' => 0,
];

if (isset($_SESSION['cart']) && !empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $id => $item) {
        $price = $item['price'] - $item['sale'];
        $subtotal = $price * $item['qty'];

        $response['total_price'] += $subtotal;
        $response['total_count'] += $item['qty'];

        $img_array = explode(',', $item['img']);

        $response['items'][] = [
            'id'    => $id,
            'name'  => $item['name'],
            'qty'   => $item['qty'],
            'price' => $price,
            'img'   => trim($img_array[0])
        ];
    }
}

echo json_encode($response);
