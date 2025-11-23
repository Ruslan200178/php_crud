<?php
include "db2.php";

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM users WHERE id=$id");

header("Location: index2.php");
exit;
?>