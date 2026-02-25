<?php
$conn = new mysqli("localhost", "root", "", "minierp");

if ($conn->connect_error) {
    die("Connection failed");
}
?>
