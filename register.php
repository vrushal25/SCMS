<?php
include "db.php";
session_start();

if(isset($_POST['submit']))
{
$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$query = "INSERT INTO users(name,email,password) VALUES('$name','$email','$password')";
mysqli_query($conn,$query);

$success = true;
$_SESSION['name'] = $name;
$_SESSION['email'] = $email;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
  background: linear-gradient(to right, #e3f2fd, #f4f6f9);
  font-family: 'Segoe UI', sans-serif;
}

.register-box {
  margin-top: 80px;
}

.card {
  border-radius: 12px;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-5px);
}

.btn {
  border-radius: 8px;
}
</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SCMS</span>
  </div>
</nav>

<!-- Registration Form -->
<div class="container register-box">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-lg p-4">

        <h3 class="text-center mb-4">User Registration</h3>

        <form method="post">

          <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" name="submit" class="btn btn-success w-100">
            Register
          </button>

        </form>

        <div class="text-center mt-3">
          <a href="login.php">Already have an account? Login</a><br>
          <a href="index.php">Home</a>
        </div>

      </div>

    </div>
  </div>
</div>

<!-- SweetAlert Popup -->
<?php if(isset($success)) { ?>
<script>
Swal.fire({
  title: 'Success!',
  text: 'Registration Successful',
  icon: 'success',
  timer: 2000,
  showConfirmButton: false
});

setTimeout(() => {
  window.location.href = "dashboard.php";
}, 2000);

</script>
<?php } ?>

</body>
</html>