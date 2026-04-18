<?php
include 'db.php';
$result = $conn->query("SELECT * FROM ideas");

while($row = $result->fetch_assoc()){
    echo "<div>";
    echo "<h2>".$row['title']."</h2>";
    echo "<p>".$row['description']."</p>";
    echo "</div>";
}
?>