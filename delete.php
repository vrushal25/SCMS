<?php
include "db.php";
session_start();

$id = $_GET['id'];
$email = $_SESSION['email'];

$sql = "DELETE FROM complaints WHERE id='$id' AND email='$email'";
mysqli_query($conn,$sql);

header("Location: my_complaints.php");
exit();
?>