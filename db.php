<?php
$conn = new mysqli("localhost", "root", "", "ideasync");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>