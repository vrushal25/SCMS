<?php
include "db.php";

$id = $_GET['id'];

mysqli_query($conn,"UPDATE complaints SET status='Resolved' WHERE id='$id'");

header("Location: admin.php");
?>