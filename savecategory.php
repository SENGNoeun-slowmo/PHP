<?php
$cn = new mysqli("localhost", "root", "", "testphp");
$price = $_POST["txt-price"];
$status = $_POST["txt-status"];
$photo = $_FILES["txt-photo"];
$name = $_POST["txt-name"];
$tmp = $photo['tmp_name'];
$img_name = basename($photo['name']);
move_uploaded_file($tmp, "img/$img_name");

$sql = "INSERT INTO category (name, price, status, photo) VALUES ('$name', '$price', '$status', '$img_name')";
$res = $cn->query($sql);
$msg['id']=$cn->insert_id;
echo json_encode($msg);
