<?php

require "connect.php";

$id = $_POST['id'];

$update = $connect->query("UPDATE messages SET status = '1' WHERE id = $id");

echo $connect->query("SELECT status FROM messages WHERE status = '0'")->num_rows;
