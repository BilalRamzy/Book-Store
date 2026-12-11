<?php
$conn = new mysqli("sql105.infinityfree.com", "if0_43674842", "...", "if0_43674842_bookstore");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
