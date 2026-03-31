<?php
include "db.php";
session_start();

// 🔐 ADMIN PROTECTION
if(!isset($_SESSION['admin']))
{
header("Location: login.php");
exit();
}

// ✅ GET ADMIN DEPARTMENT FROM SESSION
$admin_dept = $_SESSION['department'];

// ✅ FILTER QUERY (ONLY THAT DEPARTMENT)
$query = "SELECT * FROM complaints 
WHERE department='$admin_dept' 
ORDER BY id DESC";

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container-fluid">
<span class="navbar-brand fw-bold">
Admin - <?php echo $admin_dept; ?>
</span>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</nav>

<div class="container mt-5">

<h3 class="text-center mb-4">Department Complaints</h3>

<div class="card shadow p-3">

<table class="table table-bordered table-striped text-center">
<tr>
<th>ID</th>
<th>Email</th>
<th>Department</th>
<th>Complaint</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['email']; ?></td>
<td><?php echo $row['department']; ?></td>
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

<td>
<a href="update_status.php?id=<?php echo $row['id']; ?>" 
class="btn btn-success btn-sm">Resolve</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?')">Delete</a>
</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>