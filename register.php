<?php
include "db.php";
session_start();

if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Password match check
    if($password != $confirm){
        $error = "Passwords do not match!";
    } else {

        // Check duplicate email
        $check = "SELECT * FROM users WHERE email='$email'";
        $result = mysqli_query($conn, $check);

        if(mysqli_num_rows($result) > 0){
            $error = "Email already exists!";
        } else {

            $query = "INSERT INTO users(name,email,password) 
                      VALUES('$name','$email','$password')";

            mysqli_query($conn,$query);

            // PRG FIX (important)
            header("Location: register.php?success=1");
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
}

.btn {
  border-radius: 8px;
}
</style>

</head>

<body>

<nav class="navbar navbar-dark bg-primary">
  <div class="container-fluid">
    <span class="navbar-brand fw-bold">SCMS</span>
  </div>
</nav>

<div class="container register-box">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <div class="card shadow-lg p-4">

        <h3 class="text-center mb-4">User Registration</h3>

        <!-- Error -->
        <?php if(isset($error)) { ?>
        <div class="alert alert-danger text-center">
          <?php echo $error; ?>
        </div>
        <?php } ?>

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

          <div class="mb-3">
            <label>Re-enter Password</label>
            <input type="password" name="confirm_password" class="form-control" required>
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

<!-- Success Popup -->
<?php if(isset($_GET['success'])) { ?>
<script>
Swal.fire({
  title: 'Success!',
  text: 'Registration Successful',
  icon: 'success',
  timer: 2000,
  showConfirmButton: false
});

setTimeout(() => {
  window.location.href = "login.php";
}, 2000);
</script>
<?php } ?>

</body>
</html>