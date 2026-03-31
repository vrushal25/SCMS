<?php
include "db.php";
session_start();

if(!isset($_SESSION['email']))
{
header("Location: login.php");
exit();
}

$email = $_SESSION['email'];

$query = "SELECT * FROM complaints WHERE email='$email' ORDER BY id DESC";
$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Complaints</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">My Complaints</span>
    <div>
      <a href="dashboard.php" class="btn btn-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
<h3 class="text-center mb-4">My Complaints</h3>

<div class="card shadow p-3">

<table class="table table-bordered text-center">
<tr>
<th>ID</th>
<th>Complaint</th>
<th>Status</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['complaint_text']; ?></td>

<td>
<?php
if($row['status']=="Pending"){
echo "<span class='badge bg-warning text-dark'>Pending</span>";
}else{
echo "<span class='badge bg-success'>Resolved</span>";
}
?>
</td>
</tr>

<?php } ?>

</table>

</div>
</div>

</body>
</html>