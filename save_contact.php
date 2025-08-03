<?php
include('db.php');
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$conn->query("INSERT INTO contacts (name, phone, email) VALUES ('$name', '$phone', '$email')");
header('Location: index.php');
?>
