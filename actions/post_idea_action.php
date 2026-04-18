<?php
session_start();
include '../db.php';

$user_id = $_SESSION['user_id'];
$title = $_POST['title'];
$description = $_POST['description'];
$domain = $_POST['domain'];
$skills = $_POST['skills'];

$conn->query("INSERT INTO ideas (user_id, title, description, domain, skills_required)
VALUES ('$user_id','$title','$description','$domain','$skills')");

header("Location: ../dashboard.php");
?>