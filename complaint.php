<?php
include "db.php";
session_start();

if(!isset($_SESSION['name']))
{
header("Location: login.php");
exit();
}

if(isset($_POST['submit']))
{
$complaint = $_POST['complaint'];
$email = $_SESSION['email'];
$department = $_POST['department'];

$query = "INSERT INTO complaints(complaint_text,status,email,department) 
VALUES('$complaint','Pending','$email','$department')";
mysqli_query($conn,$query);

$success = true;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Submit Complaint</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

<nav class="navbar navbar-dark bg-primary">
<div class="container-fluid">
<span class="navbar-brand">Welcome, <?php echo $_SESSION['name']; ?></span>
<a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
</div>
</nav>

<div class="container mt-5">
<div class="card p-4 shadow">

<h3 class="text-center mb-4">Submit Complaint</h3>

<form method="post">

<!-- ✅ ONLY ONE DROPDOWN -->
<div class="mb-3">
  <label>Department</label>
  <select name="department" class="form-control" required>
    <option value="">Select</option>
    <option value="Hospital">Hospital</option>
    <option value="Water">Water</option>
    <option value="Electricity">Electricity</option>
    <option value="Road">Road</option>
  </select>
</div>

<div class="mb-3">
<label>Complaint</label>
<textarea name="complaint" class="form-control" required></textarea>
</div>

<button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>

</form>

</div>
</div>

<?php if(isset($success)) { ?>
<script>
Swal.fire({
title: 'Done!',
text: 'Complaint Submitted Successfully',
icon: 'success',
timer: 2000,
showConfirmButton: false
});
setTimeout(()=>{
window.location.href="dashboard.php";
},2000);
</script>
<?php } ?>

</body>
</html>