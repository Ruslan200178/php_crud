<?php
$connection = mysqli_connect("localhost", "root", "", "crud_system");

if (!$connection) {
    die("DB Connection failed: " . mysqli_connect_error());
}
?>
