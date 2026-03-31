<?php
include "db.php";
session_start();

$id = $_GET['id'];
$email = $_SESSION['email'];

$query = "DELETE FROM complaints WHERE id='$id' AND email='$email'";
mysqli_query($conn, $query);

header("Location: my_complaints.php");
exit();
?>