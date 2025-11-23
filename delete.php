<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($connection, "DELETE FROM users WHERE id=$id");

header("Location: index.php");
exit;
?>
