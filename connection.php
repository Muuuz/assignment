<?php
$conn = new mysqli("localhost", "root", "", "muproject");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>