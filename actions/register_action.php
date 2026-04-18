<?php
include '../db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$skills = $_POST['skills'];

$sql = "INSERT INTO users (name, email, password, skills)
VALUES ('$name', '$email', '$password', '$skills')";

$conn->query($sql);

header("Location: ../login.php");
?>