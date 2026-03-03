<?php
require "connect.php";

$id = $_GET['id'];

$delete = $connect->query("DELETE FROM messages WHERE id=$id");

if ($delete) {
    header("location:../messages.php?ms=message deleted succesfuly");
}
