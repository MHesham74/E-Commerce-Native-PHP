<?php
require "connect.php";
if (isset($_GET['query'])) {
    $query = $_GET['query'];
    $sql = "SELECT * FROM products WHERE name LIKE '%$query%'";
    $result = $connect->query($sql);
    echo json_encode($result->fetch_all(MYSQLI_ASSOC));
}
