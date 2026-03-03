<?php
require "connect.php";

$name = $_POST["name"];
$subject = $_POST["subject"];
$email = $_POST["email"];
$phone = $_POST["phone"];
$message = $_POST["message"];


$insert = $connect->query("INSERT INTO messages 
(name, subject, email, phone, message, status) 
VALUES 
('$name', '$subject', '$email', '$phone', '$message','0')");

if ($insert) {
    echo "<div class='alert alert-success suc_div' role='alert'>
                your message has been sent successfully
            </div>";
}
