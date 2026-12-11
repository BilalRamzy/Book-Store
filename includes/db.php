<?php
$conn = new mysqli("localhost", "bookuser", "bookpass", "bookstore");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
