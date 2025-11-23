<?php

$connection= mysqli_connect("localhost","root","", "crud_system");

if (!$connection) {
    die ("DB connection failed:" . mysqli_connect_error());
}
?>