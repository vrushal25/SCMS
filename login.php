<?php
include "db.php";
session_start();

if(isset($_POST['login']))
{
$email = $_POST['email'];
$password = $_POST['password'];

// 🔥 CLEAR OLD SESSION
session_unset();


// 👨‍💼 ADMIN LOGIN

if($email == "college@admin.com" && $password == "123")
{
$_SESSION['admin'] = true;
$_SESSION['department'] = "College";

header("Location: admin.php");
exit();
}

if($email == "hospital@admin.com" && $password == "123")
{
$_SESSION['admin'] = true;
$_SESSION['department'] = "Hospital";

header("Location: admin.php");
exit();
}

if($email == "city@admin.com" && $password == "123")
{
$_SESSION['admin'] = true;
$_SESSION['department'] = "City";

header("Location: admin.php");
exit();
}


// 👤 USER LOGIN

$query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = mysqli_query($conn,$query);

if(mysqli_num_rows($result)>0)
{
$row = mysqli_fetch_assoc($result);

$_SESSION['name'] = $row['name'];
$_SESSION['email'] = $row['email'];

$success = true;
}
else
{
$error = "Invalid Email or Password";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Login</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body {
  background: linear-gradient(to right, #e3f2fd, #f4f6f9);
  font-family: 'Segoe UI', sans-serif;
}

.login-box {
  margin-top: 100px;
}

.card {
  border-radius: 12px;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SCMS</span>
  </div>
</nav>

<div class="container login-box">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-lg p-4">

        <h3 class="text-center mb-4">User Login</h3>

        <?php if(isset($error)) { ?>
          <div class="alert alert-danger text-center"><?php echo $error; ?></div>
        <?php } ?>

        <form method="post">

          <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
          </div>

          <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>

          <button type="submit" name="login" class="btn btn-primary w-100">
            Login
          </button>

        </form>

        <div class="text-center mt-3">
          <a href="index.php">Home</a>
        </div>

      </div>

    </div>
  </div>
</div>

<!-- Popup -->
<?php if(isset($success)) { ?>
<script>
Swal.fire({
  title: 'Welcome!',
  text: 'Login Successful',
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