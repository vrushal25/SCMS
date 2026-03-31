<?php
include "db.php";
session_start();

if(!isset($_SESSION['email'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$email = $_SESSION['email'];

// Fetch complaint (only own)
$query = "SELECT * FROM complaints WHERE id='$id' AND email='$email'";
$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);

if(!$data){
    header("Location: my_complaints.php");
    exit();
}

// Update
if(isset($_POST['update'])){
    $complaint = $_POST['complaint'];

    $update = "UPDATE complaints 
               SET complaint_text='$complaint' 
               WHERE id='$id' AND email='$email'";

    mysqli_query($conn, $update);

    header("Location: my_complaints.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Edit Complaint</h3>

<form method="post">
  <textarea name="complaint" class="form-control mb-3" required><?php echo $data['complaint_text']; ?></textarea>

  <button type="submit" name="update" class="btn btn-success">Update</button>
  <a href="my_complaints.php" class="btn btn-secondary">Back</a>
</form>

</body>
</html>