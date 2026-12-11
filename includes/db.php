<?php
$conn = new mysqli("ssql105.infinityfree.com", "if0_43674842", "B01128580921b", "if0_43674842_bookstore");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>