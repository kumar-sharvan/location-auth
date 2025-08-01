<?php
$conn = new mysqli("localhost", "root", "", "location_login");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
